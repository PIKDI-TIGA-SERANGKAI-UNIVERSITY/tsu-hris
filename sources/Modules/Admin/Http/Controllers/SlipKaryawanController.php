<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\MiddlewareController;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\DataDosenTendik;
use App\Models\PayrollPeriod;
use App\Models\PayrollKaryawan;
use App\Models\ThrPeriod;
use App\Models\ThrKaryawan;
use App\Models\PayrollLemburPeriod;
use App\Models\PayrollLemburKaryawan;
use App\Models\HonorariumDosen;
use App\Models\DataAbsensi;
use App\Models\MasterTandaTangan;
use Modules\System\Models\MenuSidebar;

class SlipKaryawanController extends MiddlewareController
{
    public function __construct()
    {
        $this->registerPermissions('admin:slip-karyawan');
    }

    /**
     * Mendapatkan profil karyawan dari user yang sedang login
     */
    private function getCurrentProfile()
    {
        $user = Auth::user();
        if (!$user) return null;

        $profile = DataDosenTendik::where('user_id', $user->id)->first();
        if (!$profile && !empty($user->nik)) {
            $profile = DataDosenTendik::where('nik', $user->nik)->first();
        }
        return $profile;
    }

    private function getNamaBulan($bulanNum): string
    {
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        return $bulan[(int)$bulanNum] ?? (string)$bulanNum;
    }

    /**
     * Halaman Utama Slip Karyawan
     */
    public function index()
    {
        $menuData = MenuSidebar::where('route', 'admin.slip-karyawan.index')->first();
        $profile = $this->getCurrentProfile();
        $isDosen = $profile && $profile->tipe_karyawan === 'Dosen';

        $tab = request()->query('tab', 'gaji');
        if (!in_array($tab, ['gaji', 'absensi', 'lembur', 'thr', 'honorarium'])) {
            $tab = 'gaji';
        }
        if (!$isDosen && $tab === 'honorarium') {
            $tab = 'gaji';
        }

        return view('admin::slip-karyawan.index', [
            'title'     => 'Slip Karyawan',
            'menuIcon'  => $menuData->icon ?? 'fas fa-receipt',
            'profile'   => $profile,
            'isDosen'   => $isDosen,
            'activeTab' => $tab,
        ]);
    }

    /**
     * JSON DataTable: Slip Gaji Pokok (Payroll)
     */
    public function jsonGaji()
    {
        $profile = $this->getCurrentProfile();
        $karyawanId = $profile ? $profile->id : 'none';

        $data = PayrollKaryawan::with('period')
            ->where('data_dosen_tendik_id', $karyawanId)
            ->get()
            ->sortByDesc(function ($row) {
                return ($row->period->tahun ?? '0') . sprintf('%02d', $row->period->bulan ?? '0');
            })
            ->values();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('periode', function ($row) {
                $p = $row->period;
                if (!$p) return '-';
                $nama = htmlspecialchars($p->nama_periode);
                $bulanTahun = $this->getNamaBulan($p->bulan) . ' ' . $p->tahun;
                $cutoff = '';
                if ($p->start_date_cutoff && $p->end_date_cutoff) {
                    $cutoff = '<div style="font-size: .75rem; color: #64748b; margin-top: 2px;">'
                            . '<i class="far fa-calendar-alt mr-1"></i> Cut-off: '
                            . Carbon::parse($p->start_date_cutoff)->translatedFormat('d M') . ' - '
                            . Carbon::parse($p->end_date_cutoff)->translatedFormat('d M Y') . '</div>';
                }
                return '<div><strong style="color: #094b54; font-size: .88rem;">' . $nama . '</strong>'
                     . '<div class="text-muted small">' . $bulanTahun . '</div>' . $cutoff . '</div>';
            })
            ->addColumn('gaji_bersih_formatted', function ($row) {
                return '<div class="font-weight-bold" style="color: #166534; font-size: .9rem;">'
                     . 'Rp ' . number_format($row->gaji_bersih, 0, ',', '.') . '</div>';
            })
            ->addColumn('status_approval', function ($row) {
                $p = $row->period;
                $isApproved = $p && ($p->status === 'approved' || !empty($p->locked_at));

                if ($isApproved) {
                    return '<span style="display:inline-flex;align-items:center;gap:.3rem;padding:.22rem .65rem;border-radius:20px;font-size:.73rem;font-weight:600;background:#dcfce7;color:#166534;">'
                         . '<i class="fas fa-check-circle" style="font-size:.68rem;"></i> Disetujui Pimpinan</span>';
                } else {
                    return '<span style="display:inline-flex;align-items:center;gap:.3rem;padding:.22rem .65rem;border-radius:20px;font-size:.73rem;font-weight:600;background:#fef9c3;color:#854d0e;">'
                         . '<i class="fas fa-clock" style="font-size:.68rem;"></i> Menunggu Approval</span>';
                }
            })
            ->addColumn('aksi', function ($row) {
                $p = $row->period;
                $isApproved = $p && ($p->status === 'approved' || !empty($p->locked_at));

                if ($isApproved) {
                    $url = route('admin.slip-karyawan.download-gaji', $row->id);
                    return '<a href="' . $url . '" target="_blank" class="btn btn-sm btn-danger shadow-sm font-weight-bold px-3 py-1" style="font-size:.78rem;" title="Buka & Cetak Slip Gaji Resmi PDF">'
                         . '<i class="fas fa-file-pdf mr-1"></i> Cetak Slip</a>';
                } else {
                    return '<button type="button" class="btn btn-sm btn-secondary disabled" disabled style="opacity:.65;font-size:.78rem;" title="Slip belum dapat diunduh karena masih dalam proses verifikasi & approval pimpinan">'
                         . '<i class="fas fa-lock mr-1"></i> Belum Siap</button>';
                }
            })
            ->rawColumns(['periode', 'gaji_bersih_formatted', 'status_approval', 'aksi'])
            ->make(true);
    }

    /**
     * JSON DataTable: Slip Absensi
     */
    public function jsonAbsensi()
    {
        $profile = $this->getCurrentProfile();
        $pin = $profile ? ($profile->pin_absensi ?: $profile->nik) : null;

        if (!$pin) {
            return DataTables::of(collect([]))->make(true);
        }

        $records = DataAbsensi::select(
                'periode_bulan',
                'periode_tahun',
                DB::raw('COUNT(*) as total_hari'),
                DB::raw('MAX(uploaded_at) as tgl_upload'),
                DB::raw('MAX(uploaded_name) as uploader')
            )
            ->where('pin', $pin)
            ->whereNotNull('periode_bulan')
            ->whereNotNull('periode_tahun')
            ->groupBy('periode_tahun', 'periode_bulan')
            ->orderByDesc('periode_tahun')
            ->orderByDesc('periode_bulan')
            ->get();

        return DataTables::of($records)
            ->addIndexColumn()
            ->addColumn('periode', function ($row) {
                $namaBulan = $this->getNamaBulan($row->periode_bulan);
                return '<div><strong style="color: #094b54; font-size: .88rem;">Presensi ' . $namaBulan . ' ' . $row->periode_tahun . '</strong>'
                     . '<div class="text-muted small">' . $row->total_hari . ' hari absensi tercatat</div></div>';
            })
            ->addColumn('info_upload', function ($row) {
                $tgl = $row->tgl_upload ? Carbon::parse($row->tgl_upload)->translatedFormat('d M Y H:i') : '-';
                $uploader = $row->uploader ? htmlspecialchars($row->uploader) : 'Bagian SDM';
                return '<div style="font-size:.8rem;color:#334155;">'
                     . '<div><i class="fas fa-upload mr-1 text-secondary" style="font-size:.7rem;"></i> ' . $tgl . '</div>'
                     . '<small class="text-muted">Oleh: ' . $uploader . '</small></div>';
            })
            ->addColumn('status', function ($row) {
                return '<span style="display:inline-flex;align-items:center;gap:.3rem;padding:.22rem .65rem;border-radius:20px;font-size:.73rem;font-weight:600;background:#dcfce7;color:#166534;">'
                     . '<i class="fas fa-check-circle" style="font-size:.68rem;"></i> Data Tersedia</span>';
            })
            ->addColumn('aksi', function ($row) {
                $url = route('admin.slip-karyawan.download-absensi', [
                    'periode_bulan' => $row->periode_bulan,
                    'periode_tahun' => $row->periode_tahun,
                ]);
                return '<a href="' . $url . '" target="_blank" class="btn btn-sm btn-info shadow-sm font-weight-bold px-3 py-1" style="font-size:.78rem;background:#0284c7;border-color:#0284c7;" title="Unduh Slip Rekap Presensi Bulanan PDF">'
                     . '<i class="fas fa-file-pdf mr-1"></i> Cetak Slip</a>';
            })
            ->rawColumns(['periode', 'info_upload', 'status', 'aksi'])
            ->make(true);
    }

    /**
     * JSON DataTable: Slip Lembur
     */
    public function jsonLembur()
    {
        $profile = $this->getCurrentProfile();
        $karyawanId = $profile ? $profile->id : 'none';

        $data = PayrollLemburKaryawan::with('period')
            ->where('data_dosen_tendik_id', $karyawanId)
            ->get()
            ->sortByDesc(function ($row) {
                return ($row->period->tahun ?? '0') . sprintf('%02d', $row->period->bulan ?? '0');
            })
            ->values();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('periode', function ($row) {
                $p = $row->period;
                if (!$p) return '-';
                $nama = htmlspecialchars($p->nama_periode);
                $bulanTahun = $this->getNamaBulan($p->bulan) . ' ' . $p->tahun;
                $cutoff = '';
                if ($p->start_date_cutoff && $p->end_date_cutoff) {
                    $cutoff = '<div style="font-size: .75rem; color: #64748b; margin-top: 2px;">'
                            . '<i class="far fa-calendar-alt mr-1"></i> Rentang: '
                            . Carbon::parse($p->start_date_cutoff)->translatedFormat('d M') . ' - '
                            . Carbon::parse($p->end_date_cutoff)->translatedFormat('d M Y') . '</div>';
                }
                return '<div><strong style="color: #094b54; font-size: .88rem;">' . $nama . '</strong>'
                     . '<div class="text-muted small">' . $bulanTahun . '</div>' . $cutoff . '</div>';
            })
            ->addColumn('rincian_lembur', function ($row) {
                $jam = floatval($row->total_jam);
                $upah = 'Rp ' . number_format($row->total_upah_lembur, 0, ',', '.');
                return '<div style="font-size:.85rem;">'
                     . '<span class="badge badge-light border mr-1 font-weight-bold" style="color:#094b54;">' . $jam . ' Jam</span>'
                     . '<span class="font-weight-bold text-success">' . $upah . '</span>'
                     . '</div>';
            })
            ->addColumn('status_approval', function ($row) {
                $p = $row->period;
                $isApproved = $p && (in_array($p->status, ['approved', 'locked', 'final']) || !empty($p->locked_at));

                if ($isApproved) {
                    return '<span style="display:inline-flex;align-items:center;gap:.3rem;padding:.22rem .65rem;border-radius:20px;font-size:.73rem;font-weight:600;background:#dcfce7;color:#166534;">'
                         . '<i class="fas fa-check-circle" style="font-size:.68rem;"></i> Disetujui Pimpinan</span>';
                } else {
                    return '<span style="display:inline-flex;align-items:center;gap:.3rem;padding:.22rem .65rem;border-radius:20px;font-size:.73rem;font-weight:600;background:#fef9c3;color:#854d0e;">'
                         . '<i class="fas fa-clock" style="font-size:.68rem;"></i> Menunggu Approval</span>';
                }
            })
            ->addColumn('aksi', function ($row) {
                $p = $row->period;
                $isApproved = $p && (in_array($p->status, ['approved', 'locked', 'final']) || !empty($p->locked_at));

                if ($isApproved) {
                    $url = route('admin.slip-karyawan.download-lembur', $row->id);
                    return '<a href="' . $url . '" target="_blank" class="btn btn-sm btn-primary shadow-sm font-weight-bold px-3 py-1" style="font-size:.78rem;" title="Buka & Cetak Slip Lembur PDF">'
                         . '<i class="fas fa-file-pdf mr-1"></i> Cetak Slip</a>';
                } else {
                    return '<button type="button" class="btn btn-sm btn-secondary disabled" disabled style="opacity:.65;font-size:.78rem;" title="Slip belum dapat diunduh karena masih dalam proses verifikasi & approval pimpinan">'
                         . '<i class="fas fa-lock mr-1"></i> Belum Siap</button>';
                }
            })
            ->rawColumns(['periode', 'rincian_lembur', 'status_approval', 'aksi'])
            ->make(true);
    }

    /**
     * JSON DataTable: Slip THR
     */
    public function jsonThr()
    {
        $profile = $this->getCurrentProfile();
        $karyawanId = $profile ? $profile->id : 'none';

        $data = ThrKaryawan::with('period')
            ->where('data_dosen_tendik_id', $karyawanId)
            ->get()
            ->sortByDesc(function ($row) {
                return $row->period->tahun ?? '0';
            })
            ->values();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('periode', function ($row) {
                $p = $row->period;
                if (!$p) return '-';
                $nama = htmlspecialchars($p->nama_periode);
                return '<div><strong style="color: #094b54; font-size: .88rem;">' . $nama . '</strong>'
                     . '<div class="text-muted small">Tahun: ' . $p->tahun . '</div></div>';
            })
            ->addColumn('thr_bersih_formatted', function ($row) {
                return '<div class="font-weight-bold text-success" style="font-size: .9rem;">'
                     . 'Rp ' . number_format($row->thr_bersih ?? $row->nominal_thr ?? 0, 0, ',', '.') . '</div>';
            })
            ->addColumn('status_approval', function ($row) {
                $p = $row->period;
                $isApproved = $p && ($p->status === 'approved' || !empty($p->locked_at));

                if ($isApproved) {
                    return '<span style="display:inline-flex;align-items:center;gap:.3rem;padding:.22rem .65rem;border-radius:20px;font-size:.73rem;font-weight:600;background:#dcfce7;color:#166534;">'
                         . '<i class="fas fa-check-circle" style="font-size:.68rem;"></i> Disetujui Pimpinan</span>';
                } else {
                    return '<span style="display:inline-flex;align-items:center;gap:.3rem;padding:.22rem .65rem;border-radius:20px;font-size:.73rem;font-weight:600;background:#fef9c3;color:#854d0e;">'
                         . '<i class="fas fa-clock" style="font-size:.68rem;"></i> Menunggu Approval</span>';
                }
            })
            ->addColumn('aksi', function ($row) {
                $p = $row->period;
                $isApproved = $p && ($p->status === 'approved' || !empty($p->locked_at));

                if ($isApproved) {
                    $url = route('admin.slip-karyawan.download-thr', $row->id);
                    return '<a href="' . $url . '" target="_blank" class="btn btn-sm btn-success shadow-sm font-weight-bold px-3 py-1" style="font-size:.78rem;" title="Buka & Cetak Slip THR Resmi PDF">'
                         . '<i class="fas fa-file-pdf mr-1"></i> Cetak Slip</a>';
                } else {
                    return '<button type="button" class="btn btn-sm btn-secondary disabled" disabled style="opacity:.65;font-size:.78rem;" title="Slip belum dapat diunduh karena masih dalam proses verifikasi & approval pimpinan">'
                         . '<i class="fas fa-lock mr-1"></i> Belum Siap</button>';
                }
            })
            ->rawColumns(['periode', 'thr_bersih_formatted', 'status_approval', 'aksi'])
            ->make(true);
    }

    /**
     * JSON DataTable: Slip Honorarium (Khusus Dosen)
     */
    public function jsonHonorarium()
    {
        $profile = $this->getCurrentProfile();
        $karyawanId = $profile ? $profile->id : 'none';

        $data = HonorariumDosen::with('period')
            ->where('data_dosen_tendik_id', $karyawanId)
            ->get()
            ->sortByDesc(function ($row) {
                return ($row->period->tahun ?? '0') . sprintf('%02d', $row->period->bulan ?? '0');
            })
            ->values();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('periode', function ($row) {
                $p = $row->period;
                if (!$p) return '-';
                $nama = htmlspecialchars($p->nama_periode);
                $bulanTahun = $this->getNamaBulan($p->bulan) . ' ' . $p->tahun;
                $sem = !empty($p->semester) ? ' &bull; Sem: ' . htmlspecialchars($p->semester) : '';
                return '<div><strong style="color: #094b54; font-size: .88rem;">' . $nama . '</strong>'
                     . '<div class="text-muted small">' . $bulanTahun . $sem . '</div></div>';
            })
            ->addColumn('honor_bersih_formatted', function ($row) {
                $nominal = $row->total_transfer ?? $row->honor_bersih ?? 0;
                return '<div class="font-weight-bold text-success" style="font-size: .9rem;">'
                     . 'Rp ' . number_format($nominal, 0, ',', '.') . '</div>';
            })
            ->addColumn('status_approval', function ($row) {
                $p = $row->period;
                $isApproved = $p && ($p->status === 'approved' || !empty($p->locked_at));

                if ($isApproved) {
                    return '<span style="display:inline-flex;align-items:center;gap:.3rem;padding:.22rem .65rem;border-radius:20px;font-size:.73rem;font-weight:600;background:#dcfce7;color:#166534;">'
                         . '<i class="fas fa-check-circle" style="font-size:.68rem;"></i> Disetujui Pimpinan</span>';
                } else {
                    return '<span style="display:inline-flex;align-items:center;gap:.3rem;padding:.22rem .65rem;border-radius:20px;font-size:.73rem;font-weight:600;background:#fef9c3;color:#854d0e;">'
                         . '<i class="fas fa-clock" style="font-size:.68rem;"></i> Menunggu Approval</span>';
                }
            })
            ->addColumn('aksi', function ($row) {
                $p = $row->period;
                $isApproved = $p && ($p->status === 'approved' || !empty($p->locked_at));

                if ($isApproved) {
                    $url = route('admin.slip-karyawan.download-honorarium', $row->id);
                    return '<a href="' . $url . '" target="_blank" class="btn btn-sm btn-secondary shadow-sm font-weight-bold px-3 py-1" style="font-size:.78rem;" title="Buka & Cetak Slip Honorarium Dosen PDF">'
                         . '<i class="fas fa-file-pdf mr-1"></i> Cetak Slip</a>';
                } else {
                    return '<button type="button" class="btn btn-sm btn-secondary disabled" disabled style="opacity:.65;font-size:.78rem;" title="Slip belum dapat diunduh karena masih dalam proses verifikasi & approval pimpinan">'
                         . '<i class="fas fa-lock mr-1"></i> Belum Siap</button>';
                }
            })
            ->rawColumns(['periode', 'honor_bersih_formatted', 'status_approval', 'aksi'])
            ->make(true);
    }

    /**
     * Download Slip Gaji PDF Resmi
     */
    public function downloadGaji($karyawanId)
    {
        $profile = $this->getCurrentProfile();
        $row = PayrollKaryawan::with(['period', 'pegawai'])->findOrFail($karyawanId);

        $user = Auth::user();
        $isSuper = $user && $user->hasRole(['super admin hris', 'admin hris testing']);
        if (!$isSuper && (!$profile || $row->data_dosen_tendik_id !== $profile->id)) {
            abort(403, 'Anda tidak memiliki hak untuk mengunduh slip gaji pegawai lain.');
        }

        $period = $row->period;
        $isApproved = $period && ($period->status === 'approved' || !empty($period->locked_at));
        if (!$isSuper && !$isApproved) {
            abort(403, 'Slip Gaji belum dapat diunduh karena belum disetujui oleh pimpinan tertinggi.');
        }

        $ttdMaster = MasterTandaTangan::where('is_active', 1)
            ->whereIn('peruntukan', ['semua', 'slip_gaji', 'surat_sdm'])
            ->first();

        $pdf = Pdf::loadView('admin::payroll.slip_pdf', compact('row', 'period', 'ttdMaster'))
            ->setPaper('A4', 'portrait');

        $fileName = 'SLIP_GAJI_' . Str::slug($row->nama) . '_' . Str::slug($period->nama_periode ?? 'PERIODE') . '.pdf';
        return $pdf->stream($fileName);
    }

    /**
     * Download Slip Absensi PDF Resmi
     */
    public function downloadAbsensi(Request $request)
    {
        $profile = $this->getCurrentProfile();
        $pin = $profile ? ($profile->pin_absensi ?: $profile->nik) : null;

        if (!$pin) {
            abort(404, 'PIN Absensi belum terdaftar di profil kepegawaian Anda.');
        }

        return app(RekapAbsensiController::class)->downloadslip($request, $pin);
    }

    /**
     * Download Slip Lembur PDF Resmi
     */
    public function downloadLembur($karyawanId)
    {
        $profile = $this->getCurrentProfile();
        $karyawan = PayrollLemburKaryawan::with(['period', 'details'])->findOrFail($karyawanId);

        $user = Auth::user();
        $isSuper = $user && $user->hasRole(['super admin hris', 'admin hris testing']);
        if (!$isSuper && (!$profile || $karyawan->data_dosen_tendik_id !== $profile->id)) {
            abort(403, 'Anda tidak memiliki hak untuk mengunduh slip lembur pegawai lain.');
        }

        $period = $karyawan->period;
        $isApproved = $period && (in_array($period->status, ['approved', 'locked', 'final']) || !empty($period->locked_at));
        if (!$isSuper && !$isApproved) {
            abort(403, 'Slip Lembur belum dapat diunduh karena belum disetujui oleh pimpinan tertinggi.');
        }

        $ttdMaster = MasterTandaTangan::where('is_active', 1)
            ->whereIn('peruntukan', ['semua', 'slip_lembur', 'slip_gaji', 'surat_sdm'])
            ->first();

        $pdf = Pdf::loadView('admin::payroll-lembur.slip_pdf', compact('karyawan', 'period', 'ttdMaster'))
            ->setPaper('A4', 'portrait');

        $cleanName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $karyawan->nama);
        $fileName = 'SLIP_LEMBUR_' . ($karyawan->nik ?: 'PEG') . '_' . $cleanName . '.pdf';
        return $pdf->stream($fileName);
    }

    /**
     * Download Slip THR PDF Resmi
     */
    public function downloadThr($karyawanId)
    {
        $profile = $this->getCurrentProfile();
        $karyawan = ThrKaryawan::with('period')->findOrFail($karyawanId);

        $user = Auth::user();
        $isSuper = $user && $user->hasRole(['super admin hris', 'admin hris testing']);
        if (!$isSuper && (!$profile || $karyawan->data_dosen_tendik_id !== $profile->id)) {
            abort(403, 'Anda tidak memiliki hak untuk mengunduh slip THR pegawai lain.');
        }

        $period = $karyawan->period;
        $isApproved = $period && ($period->status === 'approved' || !empty($period->locked_at));
        if (!$isSuper && !$isApproved) {
            abort(403, 'Slip THR belum dapat diunduh karena belum disetujui oleh pimpinan tertinggi.');
        }

        $ttdMaster = MasterTandaTangan::where('is_active', 1)
            ->whereIn('peruntukan', ['semua', 'slip_thr', 'surat_sdm'])
            ->first();

        $pdf = Pdf::loadView('admin::payroll.thr.slip_pdf', compact('karyawan', 'period', 'ttdMaster'))
            ->setPaper('A4', 'portrait');

        $cleanName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $karyawan->nama);
        $fileName = 'SLIP_THR_' . ($karyawan->nik ?: 'PEG') . '_' . $cleanName . '.pdf';
        return $pdf->stream($fileName);
    }

    /**
     * Download Slip Honorarium Dosen PDF Resmi
     */
    public function downloadHonorarium($id)
    {
        $profile = $this->getCurrentProfile();
        $item = HonorariumDosen::with(['period', 'pegawai'])->findOrFail($id);

        $user = Auth::user();
        $isSuper = $user && $user->hasRole(['super admin hris', 'admin hris testing']);
        if (!$isSuper && (!$profile || $item->data_dosen_tendik_id !== $profile->id)) {
            abort(403, 'Anda tidak memiliki hak untuk mengunduh slip honorarium dosen lain.');
        }

        $period = $item->period;
        $isApproved = $period && ($period->status === 'approved' || !empty($period->locked_at));
        if (!$isSuper && !$isApproved) {
            abort(403, 'Slip Honorarium belum dapat diunduh karena belum disetujui oleh pimpinan tertinggi.');
        }

        $ttdMaster = MasterTandaTangan::where('is_active', 1)
            ->whereIn('peruntukan', ['semua', 'slip_honorarium', 'surat_sdm'])
            ->first();

        $pdf = Pdf::loadView('admin::honorarium.slip_pdf', compact('item', 'period', 'ttdMaster'))
            ->setPaper('a4', 'portrait');

        $fileName = 'Slip_Honorarium_' . Str::slug($item->nama_dosen) . '_' . Str::slug($item->period->nama_periode ?? 'PERIODE') . '.pdf';
        return $pdf->stream($fileName);
    }
}

