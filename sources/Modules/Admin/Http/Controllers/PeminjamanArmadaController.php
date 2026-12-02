<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\MiddlewareController;
use Illuminate\Http\Request;
use App\Models\PeminjamanArmada;
use App\Models\MasterArmada;
use App\Models\MasterUnit;
use App\Models\DataDosenTendik;
use Modules\System\Models\MenuSidebar;
use Yajra\DataTables\Facades\DataTables;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PeminjamanArmadaController extends MiddlewareController
{
    use ApiResponseTrait;

    public function __construct()
    {
        $this->registerPermissions('admin:peminjaman-armada');
    }

    /**
     * Hitung struktur matriks jadwal armada untuk tanggal dan filter tertentu
     */
    public function getScheduleMatrixData($tanggal, $unitId = null, $armadaId = null)
    {
        $armadasQuery = MasterArmada::where('is_active', 1)->orderBy('id', 'asc');
        if ($armadaId) {
            $armadasQuery->where('id', $armadaId);
        }
        $armadas = $armadasQuery->get();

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

        $query = PeminjamanArmada::with(['armada', 'pegawai', 'unit'])
            ->whereDate('tanggal_berangkat', '<=', $tanggal)
            ->whereDate('tanggal_kembali', '>=', $tanggal)
            ->whereIn('status', ['menunggu', 'disetujui', 'sedang_digunakan', 'selesai']);

        if ($unitId) {
            $query->where('unit_id', $unitId);
        }

        $bookings = $query->orderBy('jam_berangkat', 'asc')->get();
        $bookingsByArmada = $bookings->groupBy('armada_id');

        $totalArmada = MasterArmada::where('is_active', 1)->count();
        $allBookingsToday = PeminjamanArmada::whereDate('tanggal_berangkat', '<=', $tanggal)
            ->whereDate('tanggal_kembali', '>=', $tanggal)
            ->whereIn('status', ['menunggu', 'disetujui', 'sedang_digunakan', 'selesai'])
            ->get();

        $terplotGaCount = $allBookingsToday->where('is_ga_plot', 1)->pluck('armada_id')->unique()->count();
        $sedangBertugasCount = $allBookingsToday->where('is_ga_plot', 0)->pluck('armada_id')->unique()->count();
        $allBookedArmadaIds = $allBookingsToday->pluck('armada_id')->unique();
        $maintenanceArmadaIds = MasterArmada::where('is_active', 1)->where('kondisi', '!=', 'siap_pakai')->pluck('id');
        $unavailableIds = $allBookedArmadaIds->merge($maintenanceArmadaIds)->unique();
        $tersediaCount = max(0, $totalArmada - $unavailableIds->count());

        $stats = [
            'total'           => $totalArmada,
            'tersedia'        => $tersediaCount,
            'sedang_bertugas' => $sedangBertugasCount,
            'terplot_ga'      => $terplotGaCount,
        ];

        // Daftar armada untuk list sisi kiri
        $armadaList = [];
        foreach ($armadas as $a) {
            $aBookings = $bookingsByArmada->get($a->id, collect());
            $hasGa = $aBookings->contains(fn($b) => (bool)$b->is_ga_plot);
            $hasUnit = $aBookings->contains(fn($b) => !(bool)$b->is_ga_plot);

            if ($a->kondisi !== 'siap_pakai') {
                $statusKey = 'maintenance';
                $statusLabel = 'Maintenance';
                $statusBadgeClass = 'badge-secondary';
                $statusColor = '#6c757d';
            } elseif ($hasGa) {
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

            $armadaList[] = [
                'id'           => $a->id,
                'nama'         => $a->nama_kendaraan,
                'nopol'        => $a->nomor_polisi,
                'kapasitas'    => $a->kapasitas_penumpang,
                'kondisi'      => $a->kondisi,
                'foto'         => $a->foto ? asset('storage/armada/' . $a->foto) : null,
                'status_key'   => $statusKey,
                'status_label' => $statusLabel,
                'status_badge' => $statusBadgeClass,
                'status_color' => $statusColor,
            ];
        }

        // Matriks jadwal waktu vs armada
        $skipTracker = [];
        foreach ($armadas as $a) {
            $skipTracker[$a->id] = 0;
        }

        $matrixRows = [];
        foreach ($timeSlots as $slotIdx => $slot) {
            $cells = [];
            foreach ($armadas as $a) {
                if ($skipTracker[$a->id] > 0) {
                    $skipTracker[$a->id]--;
                    $cells[] = [
                        'is_spanned' => true,
                        'armada_id'  => $a->id,
                    ];
                    continue;
                }

                // Cek jika armada dalam kondisi maintenance (perbaikan / rusak)
                if ($a->kondisi !== 'siap_pakai') {
                    $rowspan = count($timeSlots);
                    $skipTracker[$a->id] = $rowspan - 1;
                    $cells[] = [
                        'is_spanned'     => false,
                        'is_booked'      => false,
                        'is_maintenance' => true,
                        'rowspan'        => $rowspan,
                        'armada_id'      => $a->id,
                        'armada_nama'    => $a->nama_kendaraan,
                        'label'          => 'Servis Berkala (Maintenance)',
                    ];
                    continue;
                }

                $aBookings = $bookingsByArmada->get($a->id, collect());
                $overlapping = $aBookings->first(function ($b) use ($slot) {
                    return $b->jam_berangkat < $slot['end'] && $b->jam_kembali > $slot['start'];
                });

                if ($overlapping) {
                    $rowspan = 0;
                    for ($s = $slotIdx; $s < count($timeSlots); $s++) {
                        $checkSlot = $timeSlots[$s];
                        if ($overlapping->jam_berangkat < $checkSlot['end'] && $overlapping->jam_kembali > $checkSlot['start']) {
                            $rowspan++;
                        } else {
                            break;
                        }
                    }
                    $skipTracker[$a->id] = $rowspan - 1;

                    $jamMulaiFmt = Carbon::parse($overlapping->jam_berangkat)->format('H.i');
                    $jamSelesaiFmt = Carbon::parse($overlapping->jam_kembali)->format('H.i');
                    $unitShort = $overlapping->unit ? $overlapping->unit->nama_unit : 'Unit';

                    $cells[] = [
                        'is_spanned'     => false,
                        'is_booked'      => true,
                        'is_maintenance' => false,
                        'is_ga_plot'     => (bool)$overlapping->is_ga_plot,
                        'rowspan'        => $rowspan,
                        'booking_id'     => $overlapping->id,
                        'tiket'          => $overlapping->nomor_tiket,
                        'keperluan'      => $overlapping->keperluan ?: $overlapping->tujuan,
                        'tujuan'         => $overlapping->tujuan,
                        'unit_nama'      => $unitShort,
                        'pegawai_nama'   => $overlapping->pegawai ? $overlapping->pegawai->nama : '-',
                        'jam_label'      => "{$jamMulaiFmt} - {$jamSelesaiFmt}",
                        'armada_id'      => $a->id,
                    ];
                } else {
                    $cells[] = [
                        'is_spanned'     => false,
                        'is_booked'      => false,
                        'is_maintenance' => false,
                        'armada_id'      => $a->id,
                        'armada_nama'    => $a->nama_kendaraan,
                        'jam_berangkat'  => substr($slot['start'], 0, 5),
                        'jam_kembali'    => substr($slot['end'], 0, 5),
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
            'armadas'      => $armadaList,
            'matrix_rows'  => $matrixRows,
        ];
    }

    /**
     * Endpoint AJAX JSON untuk update matriks jadwal armada saat filter tanggal / unit / armada diubah
     */
    public function getScheduleMatrix(Request $request)
    {
        $tanggal = $request->input('tanggal', date('Y-m-d'));
        $unitId = $request->input('unit_id');
        $armadaId = $request->input('armada_id');

        $data = $this->getScheduleMatrixData($tanggal, $unitId, $armadaId);

        return response()->json($data);
    }

    public function index(Request $request)
    {
        $selectedDate = $request->input('tanggal', date('Y-m-d'));
        $scheduleData = $this->getScheduleMatrixData($selectedDate);

        $armadas  = MasterArmada::where('is_active', 1)->orderByRaw('FIELD(id, 5, 6, 7, 8, 9, 10, 1, 2, 3, 4)')->get();
        $units    = MasterUnit::orderBy('nama_unit')->get();
        $approvers = DataDosenTendik::select('id', 'nama', 'nik')->orderBy('nama')->get();

        $user = auth()->user();
        $currentPegawai = DataDosenTendik::where('user_id', $user->id)->first() ?? DataDosenTendik::where('nik', $user->username)->first();
        $isGaUser = $user->hasRole(['super admin hris', 'admin hris testing', 'staf general affair', 'staf sdm']);

        $menuIcon = MenuSidebar::where('route', 'admin.peminjaman-armada.index')->value('icon') ?: 'fas fa-shuttle-van';

        return view('admin::kerumahtanggaan.peminjaman-armada.index', [
            'title'          => 'Peminjaman Armada Kendaraan Kampus',
            'menuIcon'       => $menuIcon,
            'stats'          => $scheduleData['stats'],
            'scheduleData'   => $scheduleData,
            'armadas'        => $armadas,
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
        $query = PeminjamanArmada::with(['armada', 'pegawai', 'unit'])
            ->latest('id');

        if ($request->has('status') && $request->status !== '' && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        if ($request->filled('armada_id')) {
            $query->where('armada_id', $request->armada_id);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_berangkat', '<=', $request->tanggal)
                  ->whereDate('tanggal_kembali', '>=', $request->tanggal);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('nomor_tiket', function ($row) {
                return '<span class="badge badge-light border text-primary font-weight-bold px-2 py-1" style="font-size:0.83rem;"><i class="fas fa-ticket-alt mr-1 text-warning"></i>' . e($row->nomor_tiket) . '</span>';
            })
            ->editColumn('keperluan', function ($row) {
                $html = '<div class="font-weight-bold text-dark" style="font-size:0.9rem;">' . e($row->tujuan) . '</div>';
                $html .= '<div class="small text-muted" style="line-height:1.25;">' . e(\Illuminate\Support\Str::limit($row->keperluan, 65)) . '</div>';
                $html .= '<small class="text-secondary"><i class="fas fa-user mr-1"></i>' . e($row->pegawai->nama ?? '-') . '</small>';
                return $html;
            })
            ->editColumn('armada', function ($row) {
                $a = $row->armada;
                $html = '<div class="font-weight-bold text-dark"><i class="fas fa-car mr-1 text-teal"></i>' . e($a->nama_kendaraan ?? '-') . '</div>';
                if ($a && $a->nomor_polisi) {
                    $html .= '<span class="badge badge-dark px-1 py-0" style="font-size:0.75rem;">' . e($a->nomor_polisi) . '</span>';
                }
                return $html;
            })
            ->editColumn('waktu', function ($row) {
                $tglBerangkat = Carbon::parse($row->tanggal_berangkat)->translatedFormat('d M Y');
                $tglKembali = Carbon::parse($row->tanggal_kembali)->translatedFormat('d M Y');
                $jamBerangkat = substr($row->jam_berangkat, 0, 5);
                $jamKembali = substr($row->jam_kembali, 0, 5);

                $html = '<div class="font-weight-bold text-dark"><i class="far fa-calendar-alt mr-1 text-info"></i>' . $tglBerangkat;
                if ($row->tanggal_berangkat != $row->tanggal_kembali) {
                    $html .= ' - ' . $tglKembali;
                }
                $html .= '</div>';
                $html .= '<small class="text-muted"><i class="far fa-clock mr-1"></i>' . $jamBerangkat . ' - ' . $jamKembali . ' WIB</small>';
                return $html;
            })
            ->editColumn('driver', function ($row) {
                if ($row->opsi_driver === 'lepas_kunci') {
                    return '<span class="badge badge-info px-2 py-1"><i class="fas fa-key mr-1"></i> Lepas Kunci</span>';
                }
                $html = '<span class="badge badge-primary px-2 py-1"><i class="fas fa-user-tie mr-1"></i> Sopir Kampus</span>';
                if ($row->nama_driver) {
                    $html .= '<div class="small font-weight-bold mt-1">' . e($row->nama_driver) . '</div>';
                }
                return $html;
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
                    $btn .= '<button type="button" class="btn btn-primary btn-berangkat" data-id="' . $row->id . '" title="Mulai Perjalanan / Berangkat"><i class="fas fa-road"></i></button>';
                } elseif ($row->status === 'sedang_digunakan') {
                    $btn .= '<button type="button" class="btn btn-info btn-selesai" data-id="' . $row->id . '" title="Selesai / Kendaraan Kembali"><i class="fas fa-flag-checkered"></i></button>';
                }

                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['nomor_tiket', 'keperluan', 'armada', 'waktu', 'driver', 'status', 'action'])
            ->make(true);
    }

    /**
     * Cek Ketersediaan / Tabrakan Jadwal Armada
     */
    public function checkAvailability(Request $request)
    {
        $armadaId         = $request->armada_id;
        $tanggalBerangkat = $request->tanggal_berangkat;
        $jamBerangkat     = $request->jam_berangkat;
        $tanggalKembali   = $request->tanggal_kembali ?: $tanggalBerangkat;
        $jamKembali       = $request->jam_kembali;
        $ignoreId         = $request->ignore_id;

        if (!$armadaId || !$tanggalBerangkat || !$jamBerangkat || !$jamKembali) {
            return response()->json(['collision' => false]);
        }

        $bentrok = PeminjamanArmada::with(['pegawai', 'armada'])
            ->where('armada_id', $armadaId)
            ->whereIn('status', ['menunggu', 'disetujui', 'sedang_digunakan'])
            ->when($ignoreId, function ($q) use ($ignoreId) {
                $q->where('id', '!=', $ignoreId);
            })
            ->where(function ($q) use ($tanggalBerangkat, $tanggalKembali, $jamBerangkat, $jamKembali) {
                $q->where('tanggal_berangkat', '<=', $tanggalKembali)
                  ->where('tanggal_kembali', '>=', $tanggalBerangkat)
                  ->where('jam_berangkat', '<', $jamKembali)
                  ->where('jam_kembali', '>', $jamBerangkat);
            })
            ->get();

        if ($bentrok->isNotEmpty()) {
            $item = $bentrok->first();
            $msg = 'PERINGATAN: Armada ' . ($item->armada->nama_kendaraan ?? '') . ' (' . ($item->armada->nomor_polisi ?? '') . ') sudah dijadwalkan ke "' . $item->tujuan . '" oleh ' . ($item->pegawai->nama ?? 'Sivitas') . ' (Status: ' . ucfirst($item->status) . ').';
            return response()->json([
                'collision' => true,
                'message'   => $msg,
                'bentrok'   => $bentrok,
            ]);
        }

        return response()->json([
            'collision' => false,
            'message'   => 'Armada tersedia dan siap digunakan.',
        ]);
    }

    public function show($id)
    {
        $peminjaman = PeminjamanArmada::with(['armada', 'pegawai', 'unit', 'approver', 'targetApproval'])->findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data'   => $peminjaman,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'armada_id'          => 'required|exists:master_armadas,id',
            'target_approval_id' => 'nullable|string',
            'pegawai_id'         => 'nullable|string',
            'tujuan'             => 'required|string|max:255',
            'keperluan'          => 'required|string',
            'tanggal_berangkat'  => 'required|date',
            'jam_berangkat'      => 'required',
            'tanggal_kembali'    => 'required|date|after_or_equal:tanggal_berangkat',
            'jam_kembali'        => 'required',
            'jumlah_penumpang'   => 'required|integer|min:1',
            'opsi_driver'        => 'required|in:lepas_kunci,butuh_driver',
            'nama_driver'        => 'nullable|string|max:150',
            'kontak_driver'      => 'nullable|string|max:50',
            'catatan_pemohon'    => 'nullable|string',
            'dokumen_pendukung'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Cek Collision Server Side
        $check = $this->checkAvailability(new Request([
            'armada_id'         => $request->armada_id,
            'tanggal_berangkat' => $request->tanggal_berangkat,
            'jam_berangkat'     => $request->jam_berangkat,
            'tanggal_kembali'   => $request->tanggal_kembali,
            'jam_kembali'       => $request->jam_kembali,
        ]))->getData();

        if ($check->collision) {
            return response()->json([
                'status'  => 'error',
                'message' => $check->message,
            ], 422);
        }

        // Generate Nomor Tiket: PA-YYYYMM-XXXX
        $prefix = 'PA-' . date('Ym') . '-';
        $last = PeminjamanArmada::where('nomor_tiket', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->value('nomor_tiket');
        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;
        $nomorTiket = $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);

        // Upload Berkas Pendukung jika ada
        $fileName = null;
        if ($request->hasFile('dokumen_pendukung')) {
            $file = $request->file('dokumen_pendukung');
            $fileName = 'PA_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/peminjaman_armada'), $fileName);
        }

        // Pemohon Otomatis: User yang sedang login saat ini
        $user = auth()->user();
        $isGaUser = $user->hasRole(['super admin hris', 'admin hris testing', 'staf general affair', 'staf sdm']);
        $isGaPlot = $isGaUser && $request->boolean('is_ga_plot');

        $currentPegawai = DataDosenTendik::where('user_id', $user->id)->first() ?? DataDosenTendik::where('nik', $user->username)->first();
        $pegawaiId = $currentPegawai ? $currentPegawai->id : ($request->pegawai_id ?: $user->id);
        $unitId = $currentPegawai ? $currentPegawai->unit_id : null;

        $peminjaman = PeminjamanArmada::create([
            'nomor_tiket'        => $nomorTiket,
            'pegawai_id'         => $pegawaiId,
            'unit_id'            => $unitId,
            'armada_id'          => $request->armada_id,
            'tujuan'             => trim($request->tujuan),
            'keperluan'          => trim($request->keperluan),
            'tanggal_berangkat'  => $request->tanggal_berangkat,
            'jam_berangkat'      => $request->jam_berangkat,
            'tanggal_kembali'    => $request->tanggal_kembali,
            'jam_kembali'        => $request->jam_kembali,
            'jumlah_penumpang'   => $request->jumlah_penumpang,
            'opsi_driver'        => $request->opsi_driver,
            'nama_driver'        => $request->nama_driver,
            'kontak_driver'      => $request->kontak_driver,
            'catatan_pemohon'    => $request->catatan_pemohon,
            'target_approval_id' => $isGaPlot ? null : $request->target_approval_id,
            'dokumen_pendukung'  => $fileName,
            'is_ga_plot'         => $isGaPlot ? 1 : 0,
            'status'             => $isGaPlot ? 'disetujui' : 'menunggu',
        ]);

        // Kirim Notifikasi ke Target Approval jika dipilih
        try {
            if ($peminjaman->target_approval_id) {
                $approverPegawai = DataDosenTendik::find($peminjaman->target_approval_id);
                if ($approverPegawai && $approverPegawai->user) {
                    $approverPegawai->user->notify(new \App\Notifications\PengajuanDiprosesNotification(
                        "Permohonan peminjaman armada baru tiket {$peminjaman->nomor_tiket} (Tujuan: {$peminjaman->tujuan}) memerlukan verifikasi Anda.",
                        'armada',
                        route('admin.approval-armada.index'),
                        'Verifikasi',
                        'fa-shuttle-van text-info'
                    ));
                }
            }
        } catch (\Throwable $th) {
            \Log::error('Notif Armada Create Error: ' . $th->getMessage());
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Permohonan peminjaman armada berhasil diajukan dengan nomor tiket ' . $nomorTiket . '.',
            'data'    => $peminjaman,
        ]);
    }

    public function approve(Request $request, $id)
    {
        $peminjaman = PeminjamanArmada::with('armada')->findOrFail($id);

        if ($peminjaman->status !== 'menunggu') {
            return response()->json([
                'status'  => 'error',
                'message' => 'Permohonan sudah tidak dalam status menunggu.',
            ], 422);
        }

        $peminjaman->update([
            'status'           => 'disetujui',
            'nama_driver'      => $request->nama_driver ?: $peminjaman->nama_driver,
            'kontak_driver'    => $request->kontak_driver ?: $peminjaman->kontak_driver,
            'approved_by'      => auth()->id(),
            'approved_at'      => now(),
            'catatan_approval' => $request->catatan_approval ?: 'Disetujui oleh General Affair / Kerumahtanggaan.',
        ]);

        // Notifikasi ke Pemohon
        try {
            $pemohonPegawai = DataDosenTendik::find($peminjaman->pegawai_id);
            $pemohonUser = $pemohonPegawai ? $pemohonPegawai->user : \App\Models\User::find($peminjaman->pegawai_id);
            if ($pemohonUser) {
                $armadaNama = $peminjaman->armada ? $peminjaman->armada->nama_kendaraan : 'Kendaraan';
                $pemohonUser->notify(new \App\Notifications\PengajuanDiprosesNotification(
                    "Permohonan peminjaman armada dinas Anda ({$armadaNama}, Tiket {$peminjaman->nomor_tiket}) telah DISETUJUI.",
                    'armada',
                    route('admin.peminjaman-armada.index'),
                    'Lihat Jadwal',
                    'fa-check-circle text-success'
                ));
            }
        } catch (\Throwable $th) {
            \Log::error('Notif Armada Approve Error: ' . $th->getMessage());
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Permohonan peminjaman armada tiket ' . $peminjaman->nomor_tiket . ' telah disetujui.',
        ]);
    }

    public function reject(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'alasan_penolakan' => 'required|string|min:5',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $peminjaman = PeminjamanArmada::with('armada')->findOrFail($id);

        $peminjaman->update([
            'status'           => 'ditolak',
            'approved_by'      => auth()->id(),
            'approved_at'      => now(),
            'catatan_approval' => $request->alasan_penolakan,
        ]);

        // Notifikasi ke Pemohon
        try {
            $pemohonPegawai = DataDosenTendik::find($peminjaman->pegawai_id);
            $pemohonUser = $pemohonPegawai ? $pemohonPegawai->user : \App\Models\User::find($peminjaman->pegawai_id);
            if ($pemohonUser) {
                $pemohonUser->notify(new \App\Notifications\PengajuanDiprosesNotification(
                    "Permohonan peminjaman armada Anda (Tiket {$peminjaman->nomor_tiket}) DITOLAK. Alasan: " . $request->alasan_penolakan,
                    'armada',
                    route('admin.peminjaman-armada.index'),
                    'Cek Detail',
                    'fa-times-circle text-danger'
                ));
            }
        } catch (\Throwable $th) {
            \Log::error('Notif Armada Reject Error: ' . $th->getMessage());
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Permohonan peminjaman armada tiket ' . $peminjaman->nomor_tiket . ' telah ditolak.',
        ]);
    }

    public function markDeparted($id)
    {
        $peminjaman = PeminjamanArmada::findOrFail($id);

        $peminjaman->update([
            'status' => 'sedang_digunakan',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Armada tiket ' . $peminjaman->nomor_tiket . ' telah ditandai mulai bertugas / sedang digunakan.',
        ]);
    }

    public function markCompleted($id)
    {
        $peminjaman = PeminjamanArmada::findOrFail($id);

        $peminjaman->update([
            'status' => 'selesai',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Penggunaan armada tiket ' . $peminjaman->nomor_tiket . ' telah selesai dan unit kembali ke kampus.',
        ]);
    }
}
