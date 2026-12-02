<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\MiddlewareController;
use Illuminate\Http\Request;
use App\Models\PeminjamanRuangan;
use App\Models\MasterRuangan;
use Modules\System\Models\MenuSidebar;
use Yajra\DataTables\Facades\DataTables;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ApprovalRuanganController extends MiddlewareController
{
    use ApiResponseTrait;

    public function __construct()
    {
        $this->registerPermissions('admin:approval-ruangan');
    }

    public function index(Request $request)
    {
        $stats = [
            'menunggu'  => PeminjamanRuangan::where('status', 'menunggu')->count(),
            'disetujui' => PeminjamanRuangan::where('status', 'disetujui')->count(),
            'ditolak'   => PeminjamanRuangan::where('status', 'ditolak')->count(),
            'selesai'   => PeminjamanRuangan::where('status', 'selesai')->count(),
            'total'     => PeminjamanRuangan::count(),
        ];

        $menuIcon = MenuSidebar::where('route', 'admin.approval-ruangan.index')->value('icon') ?: 'fas fa-chalkboard-teacher';

        return view('admin::approval.peminjaman-ruangan.index', [
            'title'    => 'Approval Peminjaman Ruangan',
            'menuIcon' => $menuIcon,
            'stats'    => $stats,
        ]);
    }

    public function datatable(Request $request)
    {
        $query = PeminjamanRuangan::with(['ruangan', 'pegawai', 'unit', 'targetApproval'])
            ->latest('id');

        if ($request->has('status') && $request->status !== '' && $request->status !== 'semua') {
            $query->where('status', $request->status);
        } else {
            // Default tampilkan yang menunggu di urutan teratas
            $query->orderByRaw("FIELD(status, 'menunggu', 'disetujui', 'selesai', 'ditolak')");
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('nomor_tiket', function ($row) {
                return '<span class="badge badge-light border text-primary font-weight-bold px-2 py-1" style="font-size:0.83rem;"><i class="fas fa-ticket-alt mr-1 text-warning"></i>' . e($row->nomor_tiket) . '</span>';
            })
            ->editColumn('nama_kegiatan', function ($row) {
                $html = '<div class="font-weight-bold text-dark" style="font-size:0.9rem;">' . e($row->nama_kegiatan) . '</div>';
                $html .= '<small class="text-muted"><i class="fas fa-user mr-1 text-secondary"></i>' . e($row->pegawai->nama ?? '-') . ($row->unit ? ' (' . e($row->unit->nama_unit) . ')' : '') . '</small>';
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
            ->editColumn('target_approval', function ($row) {
                if ($row->targetApproval) {
                    return '<div class="font-weight-bold text-dark" style="font-size:0.85rem;"><i class="fas fa-user-shield mr-1 text-primary"></i>' . e($row->targetApproval->nama) . '</div>';
                }
                return '<span class="text-muted small">Kerumahtanggaan</span>';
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
                    $btn .= '<button type="button" class="btn btn-primary btn-selesai" data-id="' . $row->id . '" title="Tandai Selesai"><i class="fas fa-flag-checkered"></i></button>';
                }

                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['nomor_tiket', 'nama_kegiatan', 'ruangan', 'waktu', 'target_approval', 'status', 'action'])
            ->make(true);
    }
}
