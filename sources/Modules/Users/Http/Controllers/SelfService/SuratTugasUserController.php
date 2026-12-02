<?php

namespace Modules\Users\Http\Controllers\SelfService;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\SuratTugas;
use App\Models\DataDosenTendik;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class SuratTugasUserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function getCurrentProfile()
    {
        $user = Auth::user();
        if (!$user) return null;

        $profile = DataDosenTendik::where('user_id', $user->id)->first();
        if (!$profile) {
            $profile = DataDosenTendik::where('nama', $user->name)
                ->orWhere('nik', $user->name)
                ->first();
        }
        return $profile;
    }

    public function index()
    {
        $profile = $this->getCurrentProfile();
        $title = 'Surat Tugas & Dinas Luar Saya';
        return view('users::surat-tugas.index', compact('profile', 'title'));
    }

    public function datatable(Request $request)
    {
        $profile = $this->getCurrentProfile();
        $query = SuratTugas::where('data_dosen_tendik_id', $profile ? $profile->id : 'none')->latest();

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('rentang_tanggal', function ($row) {
                $mulai = Carbon::parse($row->tanggal_mulai)->translatedFormat('d M Y');
                $selesai = Carbon::parse($row->tanggal_selesai)->translatedFormat('d M Y');
                $durasi = Carbon::parse($row->tanggal_mulai)->diffInDays(Carbon::parse($row->tanggal_selesai)) + 1;

                return '<div>
                    <span class="font-weight-bold text-primary">' . $mulai . ' s.d ' . $selesai . '</span><br>
                    <small class="badge badge-light border text-muted"><i class="far fa-clock mr-1"></i>' . $durasi . ' Hari Dinas</small>
                </div>';
            })
            ->addColumn('kategori_badge', function ($row) {
                $kat = $row->kategori_penugasan ?: 'Inisiasi Universitas';
                $color = 'badge-primary';
                if (str_contains($kat, 'Fakultas')) $color = 'badge-info';
                if (str_contains($kat, 'Tendik') || str_contains($kat, 'Mandiri')) $color = 'badge-secondary';

                return '<span class="badge ' . $color . ' px-2 py-1">' . e($kat) . '</span>';
            })
            ->addColumn('status_badge', function ($row) {
                $badges = [
                    'Disetujui'  => 'badge-success',
                    'Menunggu'   => 'badge-warning text-dark',
                    'Ditolak'    => 'badge-danger',
                    'Dibatalkan' => 'badge-danger',
                    'Selesai'    => 'badge-secondary',
                ];
                $cls = $badges[$row->status] ?? 'badge-info';
                $html = '<span class="badge ' . $cls . ' px-2 py-1 font-weight-bold">' . e($row->status) . '</span>';

                if ($row->status === 'Ditolak' && $row->alasan_penolakan) {
                    $html .= '<br><small class="text-danger mt-1 d-block"><i class="fas fa-exclamation-circle mr-1"></i>' . e($row->alasan_penolakan) . '</small>';
                }

                return $html;
            })
            ->addColumn('berkas_btn', function ($row) {
                if ($row->file_surat_tugas) {
                    return '<a href="' . route('users.surat-tugas.download-berkas', $row->id) . '" target="_blank" class="btn btn-xs btn-outline-primary"><i class="fas fa-file-pdf mr-1"></i> Unduh Berkas</a>';
                }
                return '<span class="text-muted font-italic" style="font-size: 8pt;">-</span>';
            })
            ->rawColumns(['rentang_tanggal', 'kategori_badge', 'status_badge', 'berkas_btn'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $profile = $this->getCurrentProfile();
        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Profil pegawai Anda belum terdaftar dalam sistem.',
            ], 422);
        }

        $request->validate([
            'kategori_penugasan'   => 'required|string|max:100',
            'tanggal_mulai'        => 'required|date',
            'tanggal_selesai'      => 'required|date|after_or_equal:tanggal_mulai',
            'keperluan'            => 'required|string',
            'lokasi_tugas'         => 'required|string|max:255',
            'pejabat_pemberi_tugas'=> 'nullable|string|max:255',
            'nomor_surat'          => 'nullable|string|max:150',
            'file_surat_tugas'     => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'catatan'              => 'nullable|string',
        ], [
            'kategori_penugasan.required' => 'Pilih kategori penugasan.',
            'tanggal_mulai.required'      => 'Tanggal mulai tugas wajib diisi.',
            'tanggal_selesai.required'    => 'Tanggal selesai tugas wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'keperluan.required'          => 'Keperluan / agenda dinas luar wajib diisi.',
            'lokasi_tugas.required'       => 'Lokasi penugasan wajib diisi.',
        ]);

        $nomorSurat = $request->nomor_surat;
        // Jika tidak diisi nomor, set placeholder pengajuan
        if (!$nomorSurat) {
            $nomorSurat = 'DIAJUKAN/' . date('Ymd') . '/' . ($profile->nik ?: 'ST');
        }

        $filePath = null;
        if ($request->hasFile('file_surat_tugas')) {
            $file = $request->file('file_surat_tugas');
            $fileName = 'ST_MANDIRI_' . time() . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $file->getClientOriginalName());
            $filePath = $file->storeAs('private/surat_tugas', $fileName);
        }

        SuratTugas::create([
            'nomor_surat'           => $nomorSurat,
            'data_dosen_tendik_id'  => $profile->id,
            'nama_pegawai'          => $profile->nama,
            'kategori_penugasan'    => $request->kategori_penugasan,
            'is_mandiri'            => 1,
            'tanggal_mulai'         => $request->tanggal_mulai,
            'tanggal_selesai'       => $request->tanggal_selesai,
            'keperluan'             => $request->keperluan,
            'lokasi_tugas'          => $request->lokasi_tugas,
            'pejabat_pemberi_tugas' => $request->pejabat_pemberi_tugas ?: ($profile->tipe_karyawan === 'Dosen' ? 'Dekan / Rektor' : 'Pimpinan Unit / BAUK'),
            'status'                => 'Menunggu',
            'file_surat_tugas'      => $filePath,
            'catatan'               => $request->catatan,
            'created_by'            => Auth::user() ? Auth::user()->name : $profile->nama,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan Surat Tugas Dinas Luar berhasil dikirimkan ke General Affair & SDM untuk verifikasi.',
        ]);
    }

    public function downloadBerkas($id)
    {
        $profile = $this->getCurrentProfile();
        $suratTugas = SuratTugas::where('id', $id)
            ->where('data_dosen_tendik_id', $profile ? $profile->id : null)
            ->firstOrFail();

        if (!$suratTugas->file_surat_tugas || !Storage::exists($suratTugas->file_surat_tugas)) {
            abort(404, 'Berkas file surat tugas tidak ditemukan.');
        }

        return Storage::download($suratTugas->file_surat_tugas);
    }
}
