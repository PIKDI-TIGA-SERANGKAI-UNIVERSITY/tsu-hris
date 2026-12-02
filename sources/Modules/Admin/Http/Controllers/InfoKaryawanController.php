<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\MiddlewareController;
use App\Models\DataDosenTendik;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Modules\System\Models\MenuSidebar;
use Carbon\Carbon;

class InfoKaryawanController extends MiddlewareController
{
    public function __construct()
    {
        $this->registerPermissions('admin:info-karyawan');
    }

    /**
     * Menampilkan halaman utama Info Karyawan
     */
    public function index()
    {
        $menuData = MenuSidebar::where('route', 'admin.info-karyawan.index')->first();
        return view('admin::info-karyawan.index', [
            'title'    => 'Info Karyawan',
            'menuIcon' => $menuData->icon ?? 'fas fa-id-card-alt',
        ]);
    }

    /**
     * Sumber data JSON untuk Yajra DataTables
     */
    public function datatable()
    {
        $data = DataDosenTendik::with([
            'unit',
            'statusKaryawan',
            'pangkatGolongan',
            'jabatanFungsionals' => function ($q) {
                $q->where('is_active', 'Y')->with('masterFungsional');
            },
            'jabatanStrukturals' => function ($q) {
                $q->where('is_active', 'Y')->with('masterStruktural');
            }
        ])->orderBy('nama', 'asc');

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('nama_lengkap', function ($row) {
                // Nama beserta gelar
                $gelarDepan = $row->gelar_depan ? $row->gelar_depan . ' ' : '';
                $gelarBelakang = $row->gelar_belakang ? ', ' . $row->gelar_belakang : '';
                $namaLengkap = $gelarDepan . $row->nama . $gelarBelakang;

                // No.HP / WA
                $kontak = '';
                if (!empty($row->no_hp)) {
                    $href = str_starts_with($row->no_hp, 'wa.me/') ? 'https://' . $row->no_hp : $row->no_hp;

                    $kontak = '<div class="mt-2">
                       <a href="' . $href . '" target="_blank" class="text-success font-weight-bold shadow-sm"
                          style="background-color: #e8f5e9; padding: 4px 10px; border-radius: 20px; text-decoration: none; font-size: 0.75rem; border: 1px solid #c8e6c9; display: inline-block;">
                           <i class="fab fa-whatsapp mr-1" style="font-size: 0.9rem;"></i> Chat WA
                       </a>
                   </div>';
                }

                return '<div class="font-weight-bold text-dark text-uppercase" style="line-height: 1.2;">' . htmlspecialchars($namaLengkap) . '</div>' . $kontak;
            })
            ->addColumn('identitas', function ($row) {
                $nik = '<span class="badge badge-secondary mb-1">NIK: ' . htmlspecialchars($row->nik ?? '-') . '</span><br>';
                $warnaNidn = $row->nidn ? 'badge-success' : 'badge-warning';
                $teksNidn = $row->nidn ?? 'Tidak Ada';
                $nidn = '<span class="badge ' . $warnaNidn . '">NIDN: ' . htmlspecialchars($teksNidn) . '</span>';

                return $nik . $nidn;
            })
            ->addColumn('homebase_posisi', function ($row) {
                // Tipe Karyawan Badge
                if ($row->tipe_karyawan == 'Dosen') {
                    $tipeKaryawanBadge = '<span class="badge badge-primary px-2 py-1 mb-1 shadow-sm"><i class="fas fa-chalkboard-teacher mr-1"></i> DOSEN</span>';
                } elseif ($row->tipe_karyawan == 'Tendik') {
                    $tipeKaryawanBadge = '<span class="badge badge-warning text-dark px-2 py-1 mb-1 shadow-sm"><i class="fas fa-user-tie mr-1"></i> TENDIK</span>';
                } else {
                    $tipeKaryawanBadge = '<span class="badge badge-secondary px-2 py-1 mb-1 shadow-sm">Belum Diatur</span>';
                }

                // Homebase / Unit
                $unitName = $row->unit ? htmlspecialchars($row->unit->nama_unit) : '<span class="text-black-50 font-italic">Homebase belum diatur</span>';
                $htmlUnit = '<div class="font-weight-bold text-dark mt-1" style="font-size: 0.9rem;"><i class="fas fa-building text-info mr-1"></i> ' . $unitName . '</div>';

                // Posisi
                $posisi = $row->posisi ? htmlspecialchars($row->posisi) : '<span class="text-black-50 font-italic">Posisi belum diatur</span>';
                $htmlPosisi = '<div class="text-muted mt-1" style="font-size: 0.85rem;"><i class="fas fa-user-tag text-secondary mr-1"></i> ' . $posisi . '</div>';

                return $tipeKaryawanBadge . $htmlUnit . $htmlPosisi;
            })
            ->addColumn('jabatan', function ($row) {
                // LOGIC JABATAN STRUKTURAL
                if ($row->jabatanStrukturals->isEmpty()) {
                    $htmlStruktural = '
                        <div class="d-flex align-items-center mb-1 text-muted">
                            <div class="bg-light rounded-circle mr-2 d-flex justify-content-center align-items-center border shadow-sm" style="width: 24px; height: 24px; min-width: 24px;">
                                <i class="fas fa-minus text-muted" style="font-size: 0.65rem;"></i>
                            </div>
                            <span class="font-italic" style="font-size: 0.85rem;">Tidak ada struktural</span>
                        </div>';
                } else {
                    $badgesStr = '';
                    foreach ($row->jabatanStrukturals as $js) {
                        $namaStr = $js->masterStruktural ? htmlspecialchars($js->masterStruktural->nama_jabatan) : 'Unknown';
                        $badgesStr .= '
                        <div class="d-flex align-items-center mb-1">
                            <div class="bg-dark rounded-circle mr-2 d-flex justify-content-center align-items-center shadow-sm" style="width: 24px; height: 24px; min-width: 24px;">
                                <i class="fas fa-briefcase text-white" style="font-size: 0.65rem;"></i>
                            </div>
                            <span class="font-weight-bold text-dark" style="font-size: 0.9rem; line-height: 1.2;">' . $namaStr . '</span>
                        </div>';
                    }
                    $htmlStruktural = $badgesStr;
                }

                // LOGIC JABATAN FUNGSIONAL
                if ($row->jabatanFungsionals->isEmpty()) {
                    $htmlFungsional = '
                        <div class="d-flex align-items-center mt-2 text-muted">
                            <div class="bg-light rounded-circle mr-2 d-flex justify-content-center align-items-center border shadow-sm" style="width: 24px; height: 24px; min-width: 24px;">
                                <i class="fas fa-minus text-muted" style="font-size: 0.65rem;"></i>
                            </div>
                            <span class="font-italic" style="font-size: 0.85rem;">Tidak ada fungsional</span>
                        </div>';
                } else {
                    $badges = '';
                    foreach ($row->jabatanFungsionals as $jf) {
                        $namaFung = $jf->masterFungsional ? htmlspecialchars($jf->masterFungsional->nama_jabatan) : 'Unknown';
                        $badges .= '
                        <div class="d-flex align-items-center mt-2">
                            <div class="bg-info rounded-circle mr-2 d-flex justify-content-center align-items-center shadow-sm" style="width: 24px; height: 24px; min-width: 24px;">
                                <i class="fas fa-medal text-white" style="font-size: 0.65rem;"></i>
                            </div>
                            <span class="font-weight-bold text-info" style="font-size: 0.85rem; line-height: 1.2;">' . $namaFung . '</span>
                        </div>';
                    }
                    $htmlFungsional = $badges;
                }

                // LOGIC PANGKAT / GOLONGAN
                $htmlPangkat = '';
                if ($row->pangkatGolongan) {
                    $htmlPangkat = '
                        <div class="d-flex align-items-center mt-2">
                            <div class="bg-success rounded-circle mr-2 d-flex justify-content-center align-items-center shadow-sm" style="width: 24px; height: 24px; min-width: 24px;">
                                <i class="fas fa-layer-group text-white" style="font-size: 0.65rem;"></i>
                            </div>
                            <span class="font-weight-bold text-success" style="font-size: 0.85rem; line-height: 1.2;">' . htmlspecialchars($row->pangkatGolongan->nama_pangkat_golongan) . '</span>
                        </div>';
                }

                return $htmlStruktural . $htmlFungsional . $htmlPangkat;
            })
            ->addColumn('status_karyawan', function ($row) {
                $statusBadge = ($row->is_active == 1)
                    ? '<span class="badge badge-success mb-1">AKTIF</span>'
                    : '<span class="badge badge-danger mb-1">NON-AKTIF</span>';

                $tipeBadge = '<span class="badge badge-info">' . ($row->statusKaryawan ? htmlspecialchars($row->statusKaryawan->nama_status) : 'Belum Diatur') . '</span>';

                return $statusBadge . '<br>' . $tipeBadge;
            })
            ->addColumn('aksi', function ($row) {
                $showUrl = route('admin.info-karyawan.show', $row->id);
                return '<button type="button" class="btn btn-sm btn-info btn-detail shadow-sm px-3 font-weight-bold" data-url="' . $showUrl . '" title="Lihat Detail Profil">
                            <i class="fas fa-eye mr-1"></i> Detail
                        </button>';
            })
            ->rawColumns(['nama_lengkap', 'identitas', 'homebase_posisi', 'jabatan', 'status_karyawan', 'aksi'])
            ->make(true);
    }

    /**
     * Menampilkan Detail Karyawan (Hanya 3 Tab: Profil & Kampus, Pendidikan & Gelar, Jabatan & Pangkat)
     */
    public function show($id)
    {
        $karyawan = DataDosenTendik::with([
            'unit',
            'statusKaryawan',
            'pangkatGolongan',
            'jabatanStrukturals' => function ($q) {
                $q->where('is_active', 'Y')->with(['masterStruktural', 'unit']);
            },
            'jabatanFungsionals' => function ($q) {
                $q->where('is_active', 'Y')->with(['masterFungsional', 'pangkatGolongan']);
            },
        ])->findOrFail($id);

        $formConfig = DataDosenTendik::getFormConfig();

        // Filter HANYA 3 tab yang diizinkan untuk Info Karyawan
        $allowedTabs = ['tab_profil', 'tab_pendidikan', 'tab_kepangkatan'];
        $formConfig = array_intersect_key($formConfig, array_flip($allowedTabs));

        return view('admin::info-karyawan.show_modal', compact('karyawan', 'formConfig'));
    }
}

