<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\MiddlewareController;
use Illuminate\Http\Request;
use App\Models\PeminjamanRuangan;
use App\Models\MasterRuangan;
use App\Models\MasterUnit;
use App\Models\DataDosenTendik;
use Modules\System\Models\MenuSidebar;
use Yajra\DataTables\Facades\DataTables;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PeminjamanRuanganController extends MiddlewareController
{
    use ApiResponseTrait;

    public function __construct()
    {
        $this->registerPermissions('admin:peminjaman-ruangan');
    }

    /**
     * Hitung struktur matriks jadwal ruangan untuk tanggal dan filter tertentu
     */
    public function getScheduleMatrixData($tanggal, $unitId = null, $ruanganId = null)
    {
        $ruangansQuery = MasterRuangan::where('is_active', 1)->orderBy('id', 'asc');
        if ($ruanganId) {
            $ruangansQuery->where('id', $ruanganId);
        }
        $ruangans = $ruangansQuery->get();

        $timeSlots = [
            ['start' => '07:00:00', 'end' => '08:00:00', 'label' => '07.00 - 08.00'],
            ['start' => '08:00:00', 'end' => '09:00:00', 'label' => '08.00 - 09.00'],
            ['start' => '09:00:00', 'end' => '10:00:00', 'label' => '09.00 - 10.00'],
            ['start' => '10:00:00', 'end' => '11:00:00', 'label' => '10.00 - 11.00'],
            ['start' => '11:00:00', 'end' => '12:00:00', 'label' => '11.00 - 12.00'],
            ['start' => '12:00:00', 'end' => '13:00:00', 'label' => '12.00 - 13.00'],
            ['start' => '13:00:00', 'end' => '14:00:00', 'label' => '13.00 - 14.00'],
            ['start' => '14:00:00', 'end' => '15:00:00', 'label' => '14.00 - 15.00'],
            ['start' => '15:00:00', 'end' => '16:00:00', 'label' => '15.00 - 16.00'],
            ['start' => '16:00:00', 'end' => '17:00:00', 'label' => '16.00 - 17.00'],
        ];

        $query = PeminjamanRuangan::with(['ruangan', 'pegawai', 'unit'])
            ->whereDate('tanggal_mulai', '<=', $tanggal)
            ->whereDate('tanggal_selesai', '>=', $tanggal)
            ->whereIn('status', ['menunggu', 'disetujui', 'selesai']);

        if ($unitId) {
            $query->where('unit_id', $unitId);
        }

        $bookings = $query->orderBy('jam_mulai', 'asc')->get();
        $bookingsByRoom = $bookings->groupBy('ruangan_id');

        $totalRuangan = MasterRuangan::where('is_active', 1)->count();
        $allBookingsToday = PeminjamanRuangan::whereDate('tanggal_mulai', '<=', $tanggal)
            ->whereDate('tanggal_selesai', '>=', $tanggal)
            ->whereIn('status', ['menunggu', 'disetujui', 'selesai'])
            ->get();

        $terplotGaCount = $allBookingsToday->where('is_ga_plot', 1)->pluck('ruangan_id')->unique()->count();
        $terpakaiUnitCount = $allBookingsToday->where('is_ga_plot', 0)->pluck('ruangan_id')->unique()->count();
        $allBookedRoomIds = $allBookingsToday->pluck('ruangan_id')->unique();
        $tersediaCount = max(0, $totalRuangan - $allBookedRoomIds->count());

        $stats = [
            'total'      => $totalRuangan,
            'tersedia'   => $tersediaCount,
            'terpakai'   => $terpakaiUnitCount,
            'terplot_ga' => $terplotGaCount,
        ];

        // Daftar ruangan untuk list sisi kiri
        $roomList = [];
        foreach ($ruangans as $r) {
            $rBookings = $bookingsByRoom->get($r->id, collect());
            $hasGa = $rBookings->contains(fn($b) => (bool)$b->is_ga_plot);
            $hasUnit = $rBookings->contains(fn($b) => !(bool)$b->is_ga_plot);

            if ($hasGa) {
                $statusKey = 'terplot_ga';
                $statusLabel = 'Terplot GA';
                $statusBadgeClass = 'badge-primary';
                $statusColor = '#2563eb';
            } elseif ($hasUnit) {
                $statusKey = 'terpakai';
                $statusLabel = 'Terpakai';
                $statusBadgeClass = 'badge-danger';
                $statusColor = '#dc2626';
            } else {
                $statusKey = 'tersedia';
                $statusLabel = 'Tersedia';
                $statusBadgeClass = 'badge-success';
                $statusColor = '#16a34a';
            }

            $roomList[] = [
                'id'           => $r->id,
                'kode'         => $r->kode_ruangan,
                'nama'         => $r->nama_ruangan,
                'kapasitas'    => $r->kapasitas,
                'gedung'       => $r->gedung,
                'lantai'       => $r->lantai,
                'status_key'   => $statusKey,
                'status_label' => $statusLabel,
                'status_badge' => $statusBadgeClass,
                'status_color' => $statusColor,
            ];
        }

        // Matriks jadwal waktu vs ruangan
        $skipTracker = [];
        foreach ($ruangans as $r) {
            $skipTracker[$r->id] = 0;
        }

        $matrixRows = [];
        foreach ($timeSlots as $slotIdx => $slot) {
            $cells = [];
            foreach ($ruangans as $r) {
                if ($skipTracker[$r->id] > 0) {
                    $skipTracker[$r->id]--;
                    $cells[] = [
                        'is_spanned' => true,
                        'ruangan_id' => $r->id,
                    ];
                    continue;
                }

                $rBookings = $bookingsByRoom->get($r->id, collect());
                $overlapping = $rBookings->first(function ($b) use ($slot) {
                    return $b->jam_mulai < $slot['end'] && $b->jam_selesai > $slot['start'];
                });

                if ($overlapping) {
                    $rowspan = 0;
                    for ($s = $slotIdx; $s < count($timeSlots); $s++) {
                        $checkSlot = $timeSlots[$s];
                        if ($overlapping->jam_mulai < $checkSlot['end'] && $overlapping->jam_selesai > $checkSlot['start']) {
                            $rowspan++;
                        } else {
                            break;
                        }
                    }
                    $skipTracker[$r->id] = $rowspan - 1;

                    $jamMulaiFmt = Carbon::parse($overlapping->jam_mulai)->format('H.i');
                    $jamSelesaiFmt = Carbon::parse($overlapping->jam_selesai)->format('H.i');
                    $unitShort = $overlapping->unit ? $overlapping->unit->nama_unit : 'Unit';

                    $cells[] = [
                        'is_spanned'    => false,
                        'is_booked'     => true,
                        'is_ga_plot'    => (bool)$overlapping->is_ga_plot,
                        'rowspan'       => $rowspan,
                        'booking_id'    => $overlapping->id,
                        'tiket'         => $overlapping->nomor_tiket,
                        'nama_kegiatan' => $overlapping->nama_kegiatan,
                        'unit_nama'     => $unitShort,
                        'pegawai_nama'  => $overlapping->pegawai ? $overlapping->pegawai->nama : '-',
                        'jam_label'     => "{$jamMulaiFmt} - {$jamSelesaiFmt}",
                        'ruangan_id'    => $r->id,
                    ];
                } else {
                    $cells[] = [
                        'is_spanned'   => false,
                        'is_booked'    => false,
                        'ruangan_id'   => $r->id,
                        'ruangan_nama' => $r->nama_ruangan,
                        'jam_mulai'    => substr($slot['start'], 0, 5),
                        'jam_selesai'  => substr($slot['end'], 0, 5),
                    ];
                }
            }

            $matrixRows[] = [
                'slot_label' => $slot['label'],
                'cells'      => $cells,
            ];
        }

        return [
            'tanggal'      => $tanggal,
            'tanggal_indo' => Carbon::parse($tanggal)->translatedFormat('l, d F Y'),
            'stats'        => $stats,
            'ruangans'     => $roomList,
            'matrix_rows'  => $matrixRows,
        ];
    }

    /**
     * Endpoint AJAX JSON untuk update matriks jadwal saat filter tanggal / unit diubah
     */
    public function getScheduleMatrix(Request $request)
    {
        $tanggal = $request->input('tanggal', date('Y-m-d'));
        $unitId = $request->input('unit_id');
        $ruanganId = $request->input('ruangan_id');

        $data = $this->getScheduleMatrixData($tanggal, $unitId, $ruanganId);

        return response()->json($data);
    }

    public function index(Request $request)
    {
        $selectedDate = $request->input('tanggal', date('Y-m-d'));
        $scheduleData = $this->getScheduleMatrixData($selectedDate);

        $ruangans = MasterRuangan::where('is_active', 1)->orderBy('nama_ruangan')->get();
        $units    = MasterUnit::orderBy('nama_unit')->get();
        $approvers = DataDosenTendik::select('id', 'nama', 'nik')->orderBy('nama')->get();

        $user = auth()->user();
        $currentPegawai = DataDosenTendik::where('user_id', $user->id)->first() ?? DataDosenTendik::where('nik', $user->username)->first();
        $isGaUser = $user->hasRole(['super admin hris', 'admin hris testing', 'staf general affair', 'staf sdm']);

        $menuIcon = MenuSidebar::where('route', 'admin.peminjaman-ruangan.index')->value('icon') ?: 'fas fa-chalkboard-teacher';

        return view('admin::kerumahtanggaan.peminjaman-ruangan.index', [
            'title'          => 'Peminjaman Ruangan Kampus',
            'menuIcon'       => $menuIcon,
            'stats'          => $scheduleData['stats'],
            'scheduleData'   => $scheduleData,
            'ruangans'       => $ruangans,
            'units'          => $units,
            'approvers'      => $approvers,
            'currentPegawai' => $currentPegawai,
            'currentUser'    => $user,
            'isGaUser'       => $isGaUser,
            'selectedDate'   => $selectedDate,
        ]);
    }

    public function datatable(Request $request)
    {
        $query = PeminjamanRuangan::with(['ruangan', 'pegawai', 'unit'])
            ->latest('id');

        if ($request->has('status') && $request->status !== '' && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        if ($request->filled('ruangan_id')) {
            $query->where('ruangan_id', $request->ruangan_id);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_mulai', '<=', $request->tanggal)
                  ->whereDate('tanggal_selesai', '>=', $request->tanggal);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('nomor_tiket', function ($row) {
                $tagGa = $row->is_ga_plot ? ' <span class="badge badge-primary" style="font-size:0.7rem;">GA Plot</span>' : '';
                return '<span class="badge badge-light border text-primary font-weight-bold px-2 py-1" style="font-size:0.83rem;"><i class="fas fa-ticket-alt mr-1 text-warning"></i>' . e($row->nomor_tiket) . '</span>' . $tagGa;
            })
            ->editColumn('nama_kegiatan', function ($row) {
                $html = '<div class="font-weight-bold text-dark" style="font-size:0.9rem;">' . e($row->nama_kegiatan) . '</div>';
                $html .= '<small class="text-muted"><i class="fas fa-user mr-1"></i>' . e($row->pegawai->nama ?? '-') . ($row->unit ? ' (' . e($row->unit->nama_unit) . ')' : '') . '</small>';
                return $html;
            })
            ->editColumn('ruangan', function ($row) {
                $r = $row->ruangan;
                $html = '<div class="font-weight-bold text-dark"><i class="fas fa-door-open mr-1 text-teal"></i>' . e($r->nama_ruangan ?? '-') . '</div>';
                if ($r && ($r->gedung || $r->lantai)) {
                    $html .= '<small class="text-muted">' . e($r->gedung ?? '') . ($r->lantai ? ', ' . e($r->lantai) : '') . '</small>';
                }
                return $html;
            })
            ->editColumn('waktu', function ($row) {
                $tglMulai = Carbon::parse($row->tanggal_mulai)->translatedFormat('d M Y');
                $tglSelesai = Carbon::parse($row->tanggal_selesai)->translatedFormat('d M Y');
                $jamMulai = substr($row->jam_mulai, 0, 5);
                $jamSelesai = substr($row->jam_selesai, 0, 5);

                $html = '<div class="font-weight-bold text-dark"><i class="far fa-calendar-alt mr-1 text-info"></i>' . $tglMulai;
                if ($row->tanggal_mulai != $row->tanggal_selesai) {
                    $html .= ' - ' . $tglSelesai;
                }
                $html .= '</div>';
                $html .= '<small class="text-muted"><i class="far fa-clock mr-1"></i>' . $jamMulai . ' - ' . $jamSelesai . ' WIB</small>';
                return $html;
            })
            ->editColumn('peserta', function ($row) {
                return '<div class="font-weight-bold text-dark text-center"><i class="fas fa-users mr-1 text-secondary"></i>' . number_format($row->jumlah_peserta) . '</div>';
            })
            ->editColumn('status', function ($row) {
                return $row->status_badge;
            })
            ->addColumn('action', function ($row) {
                $btn = '<div class="btn-group btn-group-sm" role="group">';
                $btn .= '<button type="button" class="btn btn-outline-info btn-detail" data-id="' . $row->id . '" title="Detail Permohonan"><i class="fas fa-eye"></i></button>';

                if ($row->status === 'menunggu') {
                    $btn .= '<button type="button" class="btn btn-success btn-approve" data-id="' . $row->id . '" data-tiket="' . e($row->nomor_tiket) . '" title="Setujui"><i class="fas fa-check"></i></button>';
                    $btn .= '<button type="button" class="btn btn-danger btn-reject" data-id="' . $row->id . '" data-tiket="' . e($row->nomor_tiket) . '" title="Tolak"><i class="fas fa-times"></i></button>';
                } elseif ($row->status === 'disetujui') {
                    $btn .= '<button type="button" class="btn btn-primary btn-selesai" data-id="' . $row->id . '" title="Tandai Selesai"><i class="fas fa-flag-checkered"></i></button>';
                }

                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['nomor_tiket', 'nama_kegiatan', 'ruangan', 'waktu', 'peserta', 'status', 'action'])
            ->make(true);
    }

    /**
     * Cek Collision / Deteksi Bentrok Jadwal Ruangan via AJAX
     */
    public function checkCollision(Request $request)
    {
        $ruanganId      = $request->ruangan_id;
        $tanggalMulai   = $request->tanggal_mulai;
        $jamMulai       = $request->jam_mulai;
        $tanggalSelesai = $request->tanggal_selesai ?: $tanggalMulai;
        $jamSelesai     = $request->jam_selesai;
        $ignoreId       = $request->ignore_id;

        if (!$ruanganId || !$tanggalMulai || !$jamMulai || !$jamSelesai) {
            return response()->json(['collision' => false]);
        }

        $bentrok = PeminjamanRuangan::with(['pegawai', 'ruangan'])
            ->where('ruangan_id', $ruanganId)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->when($ignoreId, function ($q) use ($ignoreId) {
                $q->where('id', '!=', $ignoreId);
            })
            ->where(function ($q) use ($tanggalMulai, $tanggalSelesai, $jamMulai, $jamSelesai) {
                $q->where(function ($sub) use ($tanggalMulai, $tanggalSelesai) {
                    $sub->whereDate('tanggal_mulai', '<=', $tanggalSelesai)
                        ->whereDate('tanggal_selesai', '>=', $tanggalMulai);
                })
                ->where(function ($sub) use ($jamMulai, $jamSelesai) {
                    $sub->where('jam_mulai', '<', $jamSelesai)
                        ->where('jam_selesai', '>', $jamMulai);
                });
            })
            ->first();

        if ($bentrok) {
            $tagGa = $bentrok->is_ga_plot ? ' [Jadwal Terplot GA]' : '';
            return response()->json([
                'collision' => true,
                'message'   => "Jadwal BENTROK dengan kegiatan '{$bentrok->nama_kegiatan}'{$tagGa} ({$bentrok->nomor_tiket}) pada jam " . substr($bentrok->jam_mulai, 0, 5) . " - " . substr($bentrok->jam_selesai, 0, 5) . " WIB.",
                'data'      => $bentrok,
            ]);
        }

        return response()->json([
            'collision' => false,
            'message'   => 'Ruangan tersedia pada waktu yang dipilih.',
        ]);
    }

    public function show($id)
    {
        $peminjaman = PeminjamanRuangan::with(['ruangan', 'pegawai', 'unit', 'targetApproval'])->findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data'   => $peminjaman,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ruangan_id'        => 'required|exists:master_ruangans,id',
            'target_approval_id'=> 'nullable|string',
            'nama_kegiatan'     => 'required|string|max:255',
            'tanggal_mulai'     => 'required|date',
            'jam_mulai'         => 'required',
            'tanggal_selesai'   => 'required|date|after_or_equal:tanggal_mulai',
            'jam_selesai'       => 'required',
            'jumlah_peserta'    => 'required|integer|min:1',
            'fasilitas_tambahan'=> 'nullable|string',
            'catatan_pemohon'   => 'nullable|string',
            'dokumen_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Cek Collision Server Side
        $collisionCheck = $this->checkCollision(new Request([
            'ruangan_id'      => $request->ruangan_id,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'jam_mulai'       => $request->jam_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'jam_selesai'     => $request->jam_selesai,
        ]))->getData();

        if ($collisionCheck->collision) {
            return response()->json([
                'status'  => 'error',
                'message' => $collisionCheck->message,
            ], 422);
        }

        // Generate Nomor Tiket: PR-YYYYMM-XXXX
        $prefix = 'PR-' . date('Ym') . '-';
        $last = PeminjamanRuangan::where('nomor_tiket', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->value('nomor_tiket');
        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;
        $nomorTiket = $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);

        // Upload Berkas Pendukung jika ada
        $fileName = null;
        if ($request->hasFile('dokumen_pendukung')) {
            $file = $request->file('dokumen_pendukung');
            $fileName = 'PR_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/peminjaman_ruangan'), $fileName);
        }

        // Pemohon Otomatis: User yang sedang login saat ini
        $user = auth()->user();
        $currentPegawai = DataDosenTendik::where('user_id', $user->id)->first() ?? DataDosenTendik::where('nik', $user->username)->first();
        $pegawaiId = $currentPegawai ? $currentPegawai->id : ($request->pegawai_id ?: $user->id);
        $unitId = $currentPegawai ? $currentPegawai->unit_id : null;

        $isGaPlot = $request->boolean('is_ga_plot');
        $status = $isGaPlot ? 'disetujui' : 'menunggu';
        $approvedBy = $isGaPlot ? $pegawaiId : null;
        $approvedAt = $isGaPlot ? now() : null;

        $peminjaman = PeminjamanRuangan::create([
            'nomor_tiket'        => $nomorTiket,
            'pegawai_id'         => $pegawaiId,
            'unit_id'            => $unitId,
            'ruangan_id'         => $request->ruangan_id,
            'nama_kegiatan'      => trim($request->nama_kegiatan),
            'tanggal_mulai'      => $request->tanggal_mulai,
            'jam_mulai'          => $request->jam_mulai,
            'tanggal_selesai'    => $request->tanggal_selesai,
            'jam_selesai'        => $request->jam_selesai,
            'jumlah_peserta'     => $request->jumlah_peserta,
            'fasilitas_tambahan' => $request->fasilitas_tambahan,
            'catatan_pemohon'    => $request->catatan_pemohon,
            'target_approval_id' => $request->target_approval_id,
            'dokumen_pendukung'  => $fileName,
            'status'             => $status,
            'is_ga_plot'         => $isGaPlot ? 1 : 0,
            'approved_by'        => $approvedBy,
            'approved_at'        => $approvedAt,
        ]);

        // Kirim Notifikasi jika bukan plot langsung GA
        try {
            if (!$isGaPlot && $peminjaman->target_approval_id) {
                $approverPegawai = DataDosenTendik::find($peminjaman->target_approval_id);
                if ($approverPegawai && $approverPegawai->user) {
                    $approverPegawai->user->notify(new \App\Notifications\PengajuanDiprosesNotification(
                        "Permohonan peminjaman ruangan baru tiket {$peminjaman->nomor_tiket} ({$peminjaman->nama_kegiatan}) memerlukan verifikasi Anda.",
                        'ruangan',
                        route('admin.approval-ruangan.index'),
                        'Verifikasi',
                        'fa-calendar-check text-warning'
                    ));
                }
            }
        } catch (\Throwable $th) {
            \Log::error('Notif Ruangan Create Error: ' . $th->getMessage());
        }

        $message = $isGaPlot
            ? 'Jadwal ruangan berhasil di-plot oleh General Affair (GA) dengan nomor tiket ' . $nomorTiket . '.'
            : 'Permohonan peminjaman ruangan berhasil diajukan dengan nomor tiket ' . $nomorTiket . '.';

        return response()->json([
            'status'  => 'success',
            'message' => $message,
            'data'    => $peminjaman,
        ]);
    }

    public function approve(Request $request, $id)
    {
        $peminjaman = PeminjamanRuangan::findOrFail($id);
        $user = auth()->user();
        $currentPegawai = DataDosenTendik::where('user_id', $user->id)->first() ?? DataDosenTendik::where('nik', $user->username)->first();

        $peminjaman->update([
            'status'           => 'disetujui',
            'approved_by'      => $currentPegawai ? $currentPegawai->id : $user->id,
            'approved_at'      => now(),
            'catatan_approval' => $request->catatan_approval,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => "Permohonan {$peminjaman->nomor_tiket} berhasil disetujui.",
        ]);
    }

    public function reject(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'alasan_penolakan' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()], 422);
        }

        $peminjaman = PeminjamanRuangan::findOrFail($id);
        $user = auth()->user();
        $currentPegawai = DataDosenTendik::where('user_id', $user->id)->first() ?? DataDosenTendik::where('nik', $user->username)->first();

        $peminjaman->update([
            'status'           => 'ditolak',
            'approved_by'      => $currentPegawai ? $currentPegawai->id : $user->id,
            'approved_at'      => now(),
            'catatan_approval' => $request->alasan_penolakan,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => "Permohonan {$peminjaman->nomor_tiket} telah ditolak.",
        ]);
    }

    public function markCompleted($id)
    {
        $peminjaman = PeminjamanRuangan::findOrFail($id);
        $peminjaman->update(['status' => 'selesai']);

        return response()->json([
            'status'  => 'success',
            'message' => "Peminjaman {$peminjaman->nomor_tiket} telah ditandai selesai.",
        ]);
    }
}
