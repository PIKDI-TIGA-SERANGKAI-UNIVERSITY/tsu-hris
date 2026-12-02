<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\MiddlewareController;
use Illuminate\Http\Request;
use App\Models\MasterRuangan;
use Modules\System\Models\MenuSidebar;
use Yajra\DataTables\Facades\DataTables;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Validator;

class MasterRuanganController extends MiddlewareController
{
    use ApiResponseTrait;

    public function __construct()
    {
        $this->registerPermissions('admin:master-ruangan');
    }

    public function index()
    {
        $stats = [
            'total'     => MasterRuangan::count(),
            'aktif'     => MasterRuangan::where('is_active', 1)->count(),
            'non_aktif' => MasterRuangan::where('is_active', 0)->count(),
            'kapasitas' => MasterRuangan::sum('kapasitas'),
        ];

        $menuIcon = MenuSidebar::where('route', 'admin.master-ruangan.index')->value('icon') ?: 'fas fa-door-open';

        return view('admin::master-data.master-ruangan.index', [
            'title'    => 'Master Data Ruangan Kampus',
            'menuIcon' => $menuIcon,
            'stats'    => $stats,
        ]);
    }

    public function datatable()
    {
        $data = MasterRuangan::query()->orderBy('kode_ruangan', 'asc');

        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('kode_ruangan', function ($row) {
                return '<span class="badge badge-light border text-primary font-weight-bold px-2 py-1" style="font-size:0.85rem;">' . e($row->kode_ruangan) . '</span>';
            })
            ->editColumn('nama_ruangan', function ($row) {
                $html = '<div class="font-weight-bold text-dark" style="font-size: 0.9rem;">' . e($row->nama_ruangan) . '</div>';
                if ($row->gedung || $row->lantai) {
                    $html .= '<small class="text-muted"><i class="fas fa-map-marker-alt mr-1 text-danger"></i>' . e($row->gedung ?? '') . ($row->lantai ? ', ' . e($row->lantai) : '') . '</small>';
                }
                return $html;
            })
            ->editColumn('kapasitas', function ($row) {
                return '<div class="font-weight-bold text-dark"><i class="fas fa-users mr-1 text-info"></i>' . number_format($row->kapasitas) . ' <small class="text-muted">orang</small></div>';
            })
            ->editColumn('fasilitas', function ($row) {
                if (!$row->fasilitas) return '<span class="text-muted font-italic">-</span>';
                return '<span class="small text-muted" style="line-height: 1.35; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" title="' . e($row->fasilitas) . '">' . e($row->fasilitas) . '</span>';
            })
            ->editColumn('is_active', function ($row) {
                if ($row->is_active) {
                    return '<span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Aktif</span>';
                }
                return '<span class="badge badge-danger px-2 py-1"><i class="fas fa-times-circle mr-1"></i> Non-Aktif</span>';
            })
            ->addColumn('action', function ($row) {
                $btn = '<div class="btn-group btn-group-sm" role="group">';
                $btn .= '<button type="button" class="btn btn-outline-info btn-edit" data-id="' . $row->id . '" title="Edit Ruangan"><i class="fas fa-edit"></i></button>';
                $btn .= '<button type="button" class="btn btn-outline-danger btn-delete" data-id="' . $row->id . '" data-name="' . e($row->nama_ruangan) . '" title="Hapus"><i class="fas fa-trash-alt"></i></button>';
                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['kode_ruangan', 'nama_ruangan', 'kapasitas', 'fasilitas', 'is_active', 'action'])
            ->make(true);
    }

    public function show($id)
    {
        $ruangan = MasterRuangan::findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data'   => $ruangan,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_ruangan' => 'required|string|max:50|unique:master_ruangans,kode_ruangan',
            'nama_ruangan' => 'required|string|max:150',
            'gedung'       => 'nullable|string|max:100',
            'lantai'       => 'nullable|string|max:50',
            'kapasitas'    => 'required|integer|min:1',
            'fasilitas'    => 'nullable|string',
            'keterangan'   => 'nullable|string',
            'is_active'    => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $ruangan = MasterRuangan::create([
            'kode_ruangan' => strtoupper(trim($request->kode_ruangan)),
            'nama_ruangan' => trim($request->nama_ruangan),
            'gedung'       => $request->gedung,
            'lantai'       => $request->lantai,
            'kapasitas'    => $request->kapasitas,
            'fasilitas'    => $request->fasilitas,
            'keterangan'   => $request->keterangan,
            'is_active'    => $request->is_active,
            'created_by'   => auth()->id(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data ruangan berhasil ditambahkan.',
            'data'    => $ruangan,
        ]);
    }

    public function update(Request $request, $id)
    {
        $ruangan = MasterRuangan::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'kode_ruangan' => 'required|string|max:50|unique:master_ruangans,kode_ruangan,' . $id,
            'nama_ruangan' => 'required|string|max:150',
            'gedung'       => 'nullable|string|max:100',
            'lantai'       => 'nullable|string|max:50',
            'kapasitas'    => 'required|integer|min:1',
            'fasilitas'    => 'nullable|string',
            'keterangan'   => 'nullable|string',
            'is_active'    => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $ruangan->update([
            'kode_ruangan' => strtoupper(trim($request->kode_ruangan)),
            'nama_ruangan' => trim($request->nama_ruangan),
            'gedung'       => $request->gedung,
            'lantai'       => $request->lantai,
            'kapasitas'    => $request->kapasitas,
            'fasilitas'    => $request->fasilitas,
            'keterangan'   => $request->keterangan,
            'is_active'    => $request->is_active,
            'updated_by'   => auth()->id(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data ruangan berhasil diperbarui.',
            'data'    => $ruangan,
        ]);
    }

    public function destroy($id)
    {
        $ruangan = MasterRuangan::findOrFail($id);

        if ($ruangan->peminjaman()->count() > 0) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Ruangan tidak dapat dihapus karena sudah memiliki riwayat peminjaman.',
            ], 422);
        }

        $ruangan->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Ruangan berhasil dihapus.',
        ]);
    }
}
