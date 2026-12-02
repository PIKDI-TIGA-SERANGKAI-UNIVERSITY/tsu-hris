<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\MiddlewareController;
use App\Models\SuratTugas;
use App\Models\DataDosenTendik;
use App\Models\MasterUnit;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class SuratTugasController extends MiddlewareController
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->registerPermissions('admin:surat-tugas');
    }

    public function index()
    {
        $karyawans = DataDosenTendik::with('unit')
            ->whereNotNull('nama')
            ->orderBy('nama', 'asc')
            ->get(['id', 'nik', 'nama', 'unit_id', 'posisi']);

        $units = MasterUnit::orderBy('nama_unit', 'asc')->get();
        $title = 'Surat Tugas & Dinas Luar';

        return view('admin::surat-tugas.index', compact('karyawans', 'units', 'title'));
    }

    public function datatable(Request $request)
    {
        $query = SuratTugas::with(['pegawai.unit']);

        if ($request->filled('unit_id')) {
            $query->whereHas('pegawai', function ($q) use ($request) {
                $q->where('unit_id', $request->unit_id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->where(function ($q) use ($request) {
                $q->whereBetween('tanggal_mulai', [$request->start_date, $request->end_date])
                  ->orWhereBetween('tanggal_selesai', [$request->start_date, $request->end_date]);
            });
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('nomor_surat_formatted', function ($row) {
                $isPendingNo = str_starts_with($row->nomor_surat ?? '', 'DIAJUKAN/');
                $mandiriBadge = $row->is_mandiri 
                    ? '<span class="badge badge-info text-white ml-1" style="font-size:7pt;"><i class="fas fa-user-edit mr-1"></i>Mandiri</span>' 
                    : '<span class="badge badge-light border text-muted ml-1" style="font-size:7pt;"><i class="fas fa-university mr-1"></i>SDM/Institusi</span>';
                
                if ($isPendingNo) {
                    return '<div>
                        <span class="badge badge-warning text-dark"><i class="fas fa-clock mr-1"></i>Draft Mandiri</span>' . $mandiriBadge . '<br>
                        <small class="text-muted font-italic">' . e($row->nomor_surat) . '</small>
                    </div>';
                }

                return '<div>
                    <span class="font-weight-bold text-dark">' . e($row->nomor_surat) . '</span>' . $mandiriBadge . '
                </div>';
            })
            ->addColumn('pegawai_info', function ($row) {
                $pegawai = $row->pegawai;
                $nama = $pegawai ? $pegawai->nama : ($row->nama_pegawai ?? '-');
                $nik = $pegawai && $pegawai->nik ? $pegawai->nik : '-';
                $unit = $pegawai && $pegawai->unit ? $pegawai->unit->nama_unit : '-';

                return '<div>
                    <strong class="text-dark">' . e($nama) . '</strong><br>
                    <small class="text-muted"><i class="fas fa-id-badge mr-1"></i>NIK: ' . e($nik) . ' | <i class="fas fa-building mr-1"></i>' . e($unit) . '</small>
                </div>';
            })
            ->addColumn('rentang_tanggal', function ($row) {
                $mulai = Carbon::parse($row->tanggal_mulai)->translatedFormat('d M Y');
                $selesai = Carbon::parse($row->tanggal_selesai)->translatedFormat('d M Y');
                $durasi = Carbon::parse($row->tanggal_mulai)->diffInDays(Carbon::parse($row->tanggal_selesai)) + 1;

                return '<div>
                    <span class="font-weight-bold text-primary">' . $mulai . ' s.d ' . $selesai . '</span><br>
                    <small class="badge badge-light border text-muted"><i class="far fa-clock mr-1"></i>' . $durasi . ' Hari</small>
                </div>';
            })
            ->addColumn('keperluan_formatted', function ($row) {
                $katBadge = '';
                if ($row->kategori_penugasan) {
                    $color = match($row->kategori_penugasan) {
                        'Inisiasi Universitas' => 'badge-primary',
                        'Urusan Fakultas/Unit' => 'badge-info',
                        'Permohonan Pribadi'   => 'badge-secondary',
                        default                => 'badge-light border text-dark',
                    };
                    $katBadge = '<div class="mb-1"><span class="badge ' . $color . '" style="font-size:7.5pt;"><i class="fas fa-tag mr-1"></i>' . e($row->kategori_penugasan) . '</span></div>';
                }
                $lokasi = $row->lokasi_tugas ? '<br><small class="text-muted"><i class="fas fa-map-marker-alt text-danger mr-1"></i>' . e($row->lokasi_tugas) . '</small>' : '';
                return '<div>' . $katBadge . '<span class="text-dark">' . e($row->keperluan) . '</span>' . $lokasi . '</div>';
            })
            ->addColumn('status_badge', function ($row) {
                $badges = [
                    'Disetujui'  => 'badge-success',
                    'Menunggu'   => 'badge-warning',
                    'Ditolak'    => 'badge-danger',
                    'Dibatalkan' => 'badge-danger',
                    'Selesai'    => 'badge-secondary',
                ];
                $cls = $badges[$row->status] ?? 'badge-info';
                $badgeHtml = '<span class="badge ' . $cls . ' px-2 py-1"><i class="fas fa-circle mr-1" style="font-size:6pt;"></i>' . e($row->status) . '</span>';
                if ($row->status === 'Ditolak' && $row->alasan_penolakan) {
                    $badgeHtml .= '<br><small class="text-danger font-italic" title="' . e($row->alasan_penolakan) . '"><i class="fas fa-info-circle mr-1"></i>' . e(\Illuminate\Support\Str::limit($row->alasan_penolakan, 30)) . '</small>';
                }
                return $badgeHtml;
            })
            ->addColumn('berkas_btn', function ($row) {
                if ($row->file_surat_tugas) {
                    return '<a href="' . route('admin.surat-tugas.download-berkas', $row->id) . '" target="_blank" class="btn btn-xs btn-outline-primary" title="Unduh Berkas"><i class="fas fa-file-pdf mr-1"></i> Unduh File</a>';
                }
                return '<span class="text-muted font-italic" style="font-size: 8pt;">Tidak ada file</span>';
            })
            ->addColumn('aksi', function ($row) {
                $btnApprove = '';
                $btnReject = '';
                if ($row->status === 'Menunggu') {
                    $btnApprove = '<button type="button" class="btn btn-xs btn-success mr-1 btn-approve-tugas" data-id="' . $row->id . '" data-nomor="' . e($row->nomor_surat) . '" title="Setujui & Terbitkan No Resmi"><i class="fas fa-check"></i></button>';
                    $btnReject = '<button type="button" class="btn btn-xs btn-outline-danger mr-1 btn-reject-tugas" data-id="' . $row->id . '" data-nomor="' . e($row->nomor_surat) . '" title="Tolak"><i class="fas fa-times"></i></button>';
                }
                $btnEdit = '<button type="button" class="btn btn-xs btn-info mr-1 btn-edit-tugas" data-id="' . $row->id . '" title="Edit Penugasan"><i class="fas fa-edit"></i></button>';
                $btnDelete = '<button type="button" class="btn btn-xs btn-danger btn-delete-tugas" data-id="' . $row->id . '" data-nomor="' . e($row->nomor_surat) . '" title="Hapus"><i class="fas fa-trash"></i></button>';
                return '<div class="text-center text-nowrap">' . $btnApprove . $btnReject . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['nomor_surat_formatted', 'pegawai_info', 'rentang_tanggal', 'keperluan_formatted', 'status_badge', 'berkas_btn', 'aksi'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_surat'          => 'required|string|max:150',
            'data_dosen_tendik_id' => 'required|exists:data_dosen_tendiks,id',
            'kategori_penugasan'   => 'nullable|string|max:100',
            'tanggal_mulai'        => 'required|date',
            'tanggal_selesai'      => 'required|date|after_or_equal:tanggal_mulai',
            'keperluan'            => 'required|string',
            'lokasi_tugas'         => 'nullable|string|max:255',
            'pejabat_pemberi_tugas'=> 'nullable|string|max:255',
            'status'               => 'required|in:Disetujui,Menunggu,Dibatalkan,Selesai',
            'file_surat_tugas'     => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ], [
            'nomor_surat.required'          => 'Nomor Surat Tugas wajib diisi.',
            'data_dosen_tendik_id.required' => 'Pilih pegawai yang ditugaskan.',
            'tanggal_mulai.required'        => 'Tanggal mulai tugas wajib diisi.',
            'tanggal_selesai.required'      => 'Tanggal selesai tugas wajib diisi.',
            'tanggal_selesai.after_or_equal'=> 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'keperluan.required'            => 'Keperluan / agenda dinas luar wajib diisi.',
        ]);

        $pegawai = DataDosenTendik::find($request->data_dosen_tendik_id);

        $filePath = null;
        if ($request->hasFile('file_surat_tugas')) {
            $file = $request->file('file_surat_tugas');
            $fileName = 'ST_' . time() . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $file->getClientOriginalName());
            $filePath = $file->storeAs('private/surat_tugas', $fileName);
        }

        SuratTugas::create([
            'nomor_surat'           => $request->nomor_surat,
            'data_dosen_tendik_id'  => $request->data_dosen_tendik_id,
            'nama_pegawai'          => $pegawai ? $pegawai->nama : null,
            'kategori_penugasan'    => $request->kategori_penugasan ?: 'Inisiasi Universitas',
            'is_mandiri'            => false,
            'tanggal_mulai'         => $request->tanggal_mulai,
            'tanggal_selesai'       => $request->tanggal_selesai,
            'keperluan'             => $request->keperluan,
            'lokasi_tugas'          => $request->lokasi_tugas,
            'pejabat_pemberi_tugas' => $request->pejabat_pemberi_tugas,
            'status'                => $request->status,
            'file_surat_tugas'      => $filePath,
            'catatan'               => $request->catatan,
            'created_by'            => Auth::user() ? Auth::user()->name : 'Admin',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Surat Tugas dinas luar berhasil diterbitkan dan otomatis tersinkron ke log presensi pegawai.',
        ]);
    }

    public function edit($id)
    {
        $suratTugas = SuratTugas::findOrFail($id);
        return response()->json([
            'success' => true,
            'data'    => $suratTugas,
        ]);
    }

    public function update(Request $request, $id)
    {
        $suratTugas = SuratTugas::findOrFail($id);

        $request->validate([
            'nomor_surat'          => 'required|string|max:150',
            'data_dosen_tendik_id' => 'required|exists:data_dosen_tendiks,id',
            'tanggal_mulai'        => 'required|date',
            'tanggal_selesai'      => 'required|date|after_or_equal:tanggal_mulai',
            'keperluan'            => 'required|string',
            'lokasi_tugas'         => 'nullable|string|max:255',
            'pejabat_pemberi_tugas'=> 'nullable|string|max:255',
            'status'               => 'required|in:Disetujui,Menunggu,Ditolak,Dibatalkan,Selesai',
            'file_surat_tugas'     => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $pegawai = DataDosenTendik::find($request->data_dosen_tendik_id);

        $data = [
            'nomor_surat'           => $request->nomor_surat,
            'data_dosen_tendik_id'  => $request->data_dosen_tendik_id,
            'nama_pegawai'          => $pegawai ? $pegawai->nama : null,
            'kategori_penugasan'    => $request->kategori_penugasan ?: $suratTugas->kategori_penugasan,
            'tanggal_mulai'         => $request->tanggal_mulai,
            'tanggal_selesai'       => $request->tanggal_selesai,
            'keperluan'             => $request->keperluan,
            'lokasi_tugas'          => $request->lokasi_tugas,
            'pejabat_pemberi_tugas' => $request->pejabat_pemberi_tugas,
            'status'                => $request->status,
            'catatan'               => $request->catatan,
            'updated_by'            => Auth::user() ? Auth::user()->name : 'Admin',
        ];

        if ($request->hasFile('file_surat_tugas')) {
            $file = $request->file('file_surat_tugas');
            $fileName = 'ST_' . time() . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $file->getClientOriginalName());
            $filePath = $file->storeAs('private/surat_tugas', $fileName);
            $data['file_surat_tugas'] = $filePath;
        }

        $suratTugas->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Data Surat Tugas berhasil diperbarui.',
        ]);
    }

    public function previewNomorSt(Request $request)
    {
        $unit = $request->get('kode_unit', 'REK');
        $tanggal = $request->get('tanggal_surat', date('Y-m-d'));
        $preview = \App\Services\NomorSuratGeneratorService::preview('A', 'ST', $unit, $tanggal);

        return response()->json([
            'success' => true,
            'nomor'   => $preview['nomor_surat_lengkap'],
            'data'    => $preview,
        ]);
    }

    public function approve($id)
    {
        $suratTugas = SuratTugas::findOrFail($id);

        // Jika nomor surat masih berupa placeholder pengajuan mandiri, generate nomor resmi
        if (str_starts_with($suratTugas->nomor_surat, 'DIAJUKAN/')) {
            $reg = \App\Services\NomorSuratGeneratorService::generateAndRegister([
                'kode_tujuan'      => 'A',
                'kode_jenis_surat' => 'ST',
                'kode_unit'        => 'REK',
                'tanggal_surat'    => $suratTugas->tanggal_mulai ? $suratTugas->tanggal_mulai->format('Y-m-d') : date('Y-m-d'),
                'perihal'          => 'Surat Tugas: ' . $suratTugas->keperluan,
                'tujuan_surat'     => $suratTugas->lokasi_tugas,
                'pemohon_id'       => $suratTugas->data_dosen_tendik_id,
                'nama_pemohon'     => $suratTugas->nama_pegawai,
                'created_by'       => Auth::user() ? Auth::user()->name : 'General Affair',
            ]);
            $suratTugas->nomor_surat = $reg->nomor_surat_lengkap;
        }

        $suratTugas->status = 'Disetujui';
        $suratTugas->alasan_penolakan = null;
        $suratTugas->updated_by = Auth::user() ? Auth::user()->name : 'General Affair';
        $suratTugas->save();

        // Notifikasi ke Pegawai
        try {
            $pegawai = \App\Models\DataDosenTendik::find($suratTugas->data_dosen_tendik_id);
            if ($pegawai && $pegawai->user) {
                $pegawai->user->notify(new \App\Notifications\PengajuanDiprosesNotification(
                    "Pengajuan Surat Tugas Anda ({$suratTugas->nomor_surat}) telah DISETUJUI.",
                    'surat_tugas',
                    route('users.surat-tugas.index'),
                    'Lihat Tugas',
                    'fa-check-circle text-success'
                ));
            }
        } catch (\Throwable $th) {
            \Log::error('Notif Surat Tugas Approve Error: ' . $th->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Surat Tugas berhasil disetujui. Kehadiran dinas luar otomatis aktif pada tanggal tersebut.',
            'nomor_surat' => $suratTugas->nomor_surat,
        ]);
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:500',
        ], [
            'alasan_penolakan.required' => 'Wajib mengisi alasan penolakan surat tugas.',
        ]);

        $suratTugas = SuratTugas::findOrFail($id);
        $suratTugas->status = 'Ditolak';
        $suratTugas->alasan_penolakan = $request->alasan_penolakan;
        $suratTugas->updated_by = Auth::user() ? Auth::user()->name : 'General Affair';
        $suratTugas->save();

        // Notifikasi ke Pegawai
        try {
            $pegawai = \App\Models\DataDosenTendik::find($suratTugas->data_dosen_tendik_id);
            if ($pegawai && $pegawai->user) {
                $pegawai->user->notify(new \App\Notifications\PengajuanDiprosesNotification(
                    "Pengajuan Surat Tugas Anda DITOLAK. Alasan: " . $request->alasan_penolakan,
                    'surat_tugas',
                    route('users.surat-tugas.index'),
                    'Cek Detail',
                    'fa-times-circle text-danger'
                ));
            }
        } catch (\Throwable $th) {
            \Log::error('Notif Surat Tugas Reject Error: ' . $th->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan Surat Tugas telah ditolak.',
        ]);
    }

    public function destroy($id)
    {
        $suratTugas = SuratTugas::findOrFail($id);

        if ($suratTugas->file_surat_tugas && Storage::exists($suratTugas->file_surat_tugas)) {
            Storage::delete($suratTugas->file_surat_tugas);
        }

        $suratTugas->delete();

        return response()->json([
            'success' => true,
            'message' => 'Surat Tugas berhasil dihapus.',
        ]);
    }

    public function downloadBerkas($id)
    {
        $suratTugas = SuratTugas::findOrFail($id);

        if (!$suratTugas->file_surat_tugas || !Storage::exists($suratTugas->file_surat_tugas)) {
            abort(404, 'Berkas file surat tugas tidak ditemukan.');
        }

        return Storage::download($suratTugas->file_surat_tugas);
    }
}
