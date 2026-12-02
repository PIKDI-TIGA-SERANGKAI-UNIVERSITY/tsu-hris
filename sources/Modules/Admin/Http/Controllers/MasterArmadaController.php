<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\MiddlewareController;
use Illuminate\Http\Request;
use App\Models\MasterArmada;
use Modules\System\Models\MenuSidebar;
use Yajra\DataTables\Facades\DataTables;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Validator;

class MasterArmadaController extends MiddlewareController
{
    use ApiResponseTrait;

    public function __construct()
    {
        $this->registerPermissions('admin:master-armada');
    }

    public function index()
    {
        $stats = [
            'total'      => MasterArmada::count(),
            'siap_pakai' => MasterArmada::where('kondisi', 'siap_pakai')->where('is_active', 1)->count(),
            'perbaikan'  => MasterArmada::where('kondisi', 'perbaikan')->count(),
            'total_seat' => MasterArmada::sum('kapasitas_penumpang'),
        ];

        $menuIcon = MenuSidebar::where('route', 'admin.master-armada.index')->value('icon') ?: 'fas fa-car';

        return view('admin::master-data.master-armada.index', [
            'title'    => 'Master Data Armada Kendaraan Kampus',
            'menuIcon' => $menuIcon,
            'stats'    => $stats,
        ]);
    }

    public function datatable()
    {
        $data = MasterArmada::query()->orderBy('kode_armada', 'asc');

        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('kode_armada', function ($row) {
                return '<span class="badge badge-light border text-primary font-weight-bold px-2 py-1" style="font-size:0.85rem;">' . e($row->kode_armada) . '</span>';
            })
            ->editColumn('nama_kendaraan', function ($row) {
                $html = '<div class="font-weight-bold text-dark" style="font-size: 0.9rem;">' . e($row->nama_kendaraan) . '</div>';
                $html .= '<span class="badge badge-secondary px-2 py-0 mr-1" style="font-size: 0.72rem;">' . e($row->jenis_kendaraan) . '</span>';
                return $html;
            })
            ->editColumn('nomor_polisi', function ($row) {
                return '<span class="badge badge-dark px-2 py-1 font-weight-bold" style="letter-spacing: 0.5px;">' . e($row->nomor_polisi) . '</span>';
            })
            ->editColumn('kapasitas_penumpang', function ($row) {
                return '<div class="font-weight-bold text-dark"><i class="fas fa-chair mr-1 text-info"></i>' . number_format($row->kapasitas_penumpang) . ' <small class="text-muted">seat</small></div>';
            })
            ->editColumn('kondisi', function ($row) {
                return $row->kondisi_badge;
            })
            ->editColumn('is_active', function ($row) {
                if ($row->is_active) {
                    return '<span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Aktif</span>';
                }
                return '<span class="badge badge-danger px-2 py-1"><i class="fas fa-times-circle mr-1"></i> Non-Aktif</span>';
            })
            ->addColumn('action', function ($row) {
                $btn = '<div class="btn-group btn-group-sm" role="group">';
                $btn .= '<button type="button" class="btn btn-outline-info btn-edit" data-id="' . $row->id . '" title="Edit Armada"><i class="fas fa-edit"></i></button>';
                $btn .= '<button type="button" class="btn btn-outline-danger btn-delete" data-id="' . $row->id . '" data-name="' . e($row->nama_kendaraan) . '" title="Hapus"><i class="fas fa-trash-alt"></i></button>';
                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['kode_armada', 'nama_kendaraan', 'nomor_polisi', 'kapasitas_penumpang', 'kondisi', 'is_active', 'action'])
            ->make(true);
    }

    public function show($id)
    {
        $armada = MasterArmada::findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data'   => $armada,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_armada'         => 'required|string|max:50|unique:master_armadas,kode_armada',
            'nama_kendaraan'      => 'required|string|max:150',
            'nomor_polisi'        => 'required|string|max:50',
            'jenis_kendaraan'     => 'required|string|max:50',
            'kapasitas_penumpang' => 'required|integer|min:1',
            'kondisi'             => 'required|in:siap_pakai,perbaikan,tidak_layak',
            'keterangan'          => 'nullable|string',
            'is_active'           => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $armada = MasterArmada::create([
            'kode_armada'         => strtoupper(trim($request->kode_armada)),
            'nama_kendaraan'      => trim($request->nama_kendaraan),
            'nomor_polisi'        => strtoupper(trim($request->nomor_polisi)),
            'jenis_kendaraan'     => $request->jenis_kendaraan,
            'kapasitas_penumpang' => $request->kapasitas_penumpang,
            'kondisi'             => $request->kondisi,
            'keterangan'          => $request->keterangan,
            'is_active'           => $request->is_active,
            'created_by'          => auth()->id(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data armada berhasil ditambahkan.',
            'data'    => $armada,
        ]);
    }

    public function update(Request $request, $id)
    {
        $armada = MasterArmada::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'kode_armada'         => 'required|string|max:50|unique:master_armadas,kode_armada,' . $id,
            'nama_kendaraan'      => 'required|string|max:150',
            'nomor_polisi'        => 'required|string|max:50',
            'jenis_kendaraan'     => 'required|string|max:50',
            'kapasitas_penumpang' => 'required|integer|min:1',
            'kondisi'             => 'required|in:siap_pakai,perbaikan,tidak_layak',
            'keterangan'          => 'nullable|string',
            'is_active'           => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $armada->update([
            'kode_armada'         => strtoupper(trim($request->kode_armada)),
            'nama_kendaraan'      => trim($request->nama_kendaraan),
            'nomor_polisi'        => strtoupper(trim($request->nomor_polisi)),
            'jenis_kendaraan'     => $request->jenis_kendaraan,
            'kapasitas_penumpang' => $request->kapasitas_penumpang,
            'kondisi'             => $request->kondisi,
            'keterangan'          => $request->keterangan,
            'is_active'           => $request->is_active,
            'updated_by'          => auth()->id(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data armada berhasil diperbarui.',
            'data'    => $armada,
        ]);
    }

    public function destroy($id)
    {
        $armada = MasterArmada::findOrFail($id);

        if ($armada->peminjaman()->count() > 0) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Armada tidak dapat dihapus karena sudah memiliki riwayat peminjaman.',
            ], 422);
        }

        $armada->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Armada berhasil dihapus.',
        ]);
    }
}
