<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\MiddlewareController;
use Illuminate\Http\Request;
use App\Models\PeminjamanArmada;
use App\Models\MasterArmada;
use Modules\System\Models\MenuSidebar;
use Yajra\DataTables\Facades\DataTables;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ApprovalArmadaController extends MiddlewareController
{
    use ApiResponseTrait;

    public function __construct()
    {
        $this->registerPermissions('admin:approval-armada');
    }

    public function index(Request $request)
    {
        $stats = [
            'menunggu'        => PeminjamanArmada::where('status', 'menunggu')->count(),
            'disetujui'       => PeminjamanArmada::where('status', 'disetujui')->count(),
            'sedang_digunakan'=> PeminjamanArmada::where('status', 'sedang_digunakan')->count(),
            'selesai'         => PeminjamanArmada::where('status', 'selesai')->count(),
            'ditolak'         => PeminjamanArmada::where('status', 'ditolak')->count(),
            'total'           => PeminjamanArmada::count(),
        ];

        $menuIcon = MenuSidebar::where('route', 'admin.approval-armada.index')->value('icon') ?: 'fas fa-shuttle-van';

        return view('admin::approval.peminjaman-armada.index', [
            'title'    => 'Approval Peminjaman Armada',
            'menuIcon' => $menuIcon,
            'stats'    => $stats,
        ]);
    }

    public function datatable(Request $request)
    {
        $query = PeminjamanArmada::with(['armada', 'pegawai', 'unit', 'targetApproval'])
            ->latest('id');

        if ($request->has('status') && $request->status !== '' && $request->status !== 'semua') {
            $query->where('status', $request->status);
        } else {
            $query->orderByRaw("FIELD(status, 'menunggu', 'disetujui', 'sedang_digunakan', 'selesai', 'ditolak')");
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
                $btn .= '<button type="button" class="btn btn-outline-info btn-detail" data-id="' . $row->id . '" title="Rincian Permohonan"><i class="fas fa-eye"></i></button>';

                if ($row->status === 'menunggu') {
                    $btn .= '<button type="button" class="btn btn-success btn-approve" data-id="' . $row->id . '" data-tiket="' . e($row->nomor_tiket) . '" title="Setujui"><i class="fas fa-check"></i></button>';
                    $btn .= '<button type="button" class="btn btn-danger btn-reject" data-id="' . $row->id . '" data-tiket="' . e($row->nomor_tiket) . '" title="Tolak"><i class="fas fa-times"></i></button>';
                } elseif ($row->status === 'disetujui') {
                    $btn .= '<button type="button" class="btn btn-primary btn-berangkat" data-id="' . $row->id . '" title="Mulai Berangkat"><i class="fas fa-road"></i></button>';
                } elseif ($row->status === 'sedang_digunakan') {
                    $btn .= '<button type="button" class="btn btn-info btn-selesai" data-id="' . $row->id . '" title="Selesai / Unit Kembali"><i class="fas fa-flag-checkered"></i></button>';
                }

                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['nomor_tiket', 'keperluan', 'armada', 'waktu', 'driver', 'status', 'action'])
            ->make(true);
    }
}
