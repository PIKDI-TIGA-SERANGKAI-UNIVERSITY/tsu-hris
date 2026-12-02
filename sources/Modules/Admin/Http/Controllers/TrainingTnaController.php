<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\MiddlewareController;
use Illuminate\Http\Request;
use App\Models\TrainingNeedsAnalysis;
use App\Models\MasterUnit;
use App\Models\DataDosenTendik;
use Modules\System\Models\MenuSidebar;
use Yajra\DataTables\Facades\DataTables;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class TrainingTnaController extends MiddlewareController
{
    use ApiResponseTrait;

    public function __construct()
    {
        $this->registerPermissions('admin:training-tna');
    }

    public function index(?Request $request = null)
    {
        $request = $request ?? request();
        $tahun = $request->get('tahun', date('Y'));

        $stats = [
            'total'       => TrainingNeedsAnalysis::where('tahun', $tahun)->count(),
            'diajukan'    => TrainingNeedsAnalysis::where('tahun', $tahun)->whereIn('status', ['Diajukan', 'Diverifikasi'])->count(),
            'disetujui'   => TrainingNeedsAnalysis::where('tahun', $tahun)->where('status', 'Disetujui')->count(),
            'ditolak'     => TrainingNeedsAnalysis::where('tahun', $tahun)->where('status', 'Ditolak')->count(),
            'draft'       => TrainingNeedsAnalysis::where('tahun', $tahun)->where('status', 'Draft')->count(),
            'total_biaya' => TrainingNeedsAnalysis::where('tahun', $tahun)->where('status', 'Disetujui')->sum('estimasi_biaya'),
        ];

        $units = MasterUnit::orderBy('nama_unit', 'asc')->get();
        $menuIcon = MenuSidebar::where('route', 'admin.training-tna.index')->value('icon') ?: 'fas fa-clipboard-list';

        return view('admin::training.tna.index', [
            'title'    => 'Training Needs Analysis (TNA)',
            'menuIcon' => $menuIcon,
            'stats'    => $stats,
            'units'    => $units,
            'tahun'    => $tahun,
        ]);
    }

    public function datatable(Request $request)
    {
        $query = TrainingNeedsAnalysis::with(['unit', 'verifier'])
            ->latest('id');

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }
        if ($request->filled('unit_id')) {
            $query->where('unit_id', $request->unit_id);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('nomor_tna', function ($row) {
                return '<span class="badge badge-light border text-primary font-weight-bold px-2 py-1"><i class="fas fa-barcode mr-1"></i>' . e($row->nomor_tna) . '</span>';
            })
            ->editColumn('nama_kebutuhan', function ($row) {
                $html = '<div class="font-weight-bold text-dark" style="font-size:0.95rem;">' . e($row->nama_kebutuhan) . '</div>';
                $html .= '<small class="text-muted"><i class="fas fa-tag mr-1 text-info"></i>' . e($row->kategori_kompetensi) . ' | Sumber: ' . e($row->sumber_kebutuhan) . '</small>';
                return $html;
            })
            ->editColumn('unit', function ($row) {
                $namaUnit = $row->unit ? $row->unit->nama_unit : ($row->nama_pengusul ?: 'Umum / Universitas');
                $html = '<div class="font-weight-bold text-secondary"><i class="fas fa-building mr-1"></i>' . e($namaUnit) . '</div>';
                if ($row->nama_pengusul) {
                    $html .= '<small class="text-muted">Pengusul: ' . e($row->nama_pengusul) . '</small>';
                }
                return $html;
            })
            ->editColumn('target_peserta', function ($row) {
                return '<div class="font-weight-bold text-dark">' . e($row->target_peserta) . '</div>' .
                       '<small class="badge badge-light border"><i class="fas fa-users mr-1"></i>~' . $row->estimasi_peserta . ' Peserta</small>';
            })
            ->editColumn('prioritas', function ($row) {
                return $row->prioritas_badge;
            })
            ->editColumn('estimasi_biaya', function ($row) {
                return '<span class="font-weight-bold text-teal">' . $row->formatted_biaya . '</span>';
            })
            ->editColumn('status', function ($row) {
                return $row->status_badge;
            })
            ->addColumn('action', function ($row) {
                $btn = '<div class="btn-group btn-group-sm" role="group">';
                $btn .= '<button type="button" class="btn btn-outline-info btn-detail" data-id="' . $row->id . '" title="Rincian TNA"><i class="fas fa-eye"></i></button>';

                if (in_array($row->status, ['Draft', 'Diajukan'])) {
                    $btn .= '<button type="button" class="btn btn-outline-primary btn-edit" data-id="' . $row->id . '" title="Edit Usulan"><i class="fas fa-edit"></i></button>';
                }

                if (in_array($row->status, ['Diajukan', 'Diverifikasi'])) {
                    $btn .= '<button type="button" class="btn btn-outline-success btn-verify" data-id="' . $row->id . '" data-nomor="' . e($row->nomor_tna) . '" title="Verifikasi / Setujui"><i class="fas fa-check"></i></button>';
                }

                $btn .= '<button type="button" class="btn btn-outline-danger btn-delete" data-id="' . $row->id . '" data-nomor="' . e($row->nomor_tna) . '" title="Hapus"><i class="fas fa-trash"></i></button>';
                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['nomor_tna', 'nama_kebutuhan', 'unit', 'target_peserta', 'prioritas', 'estimasi_biaya', 'status', 'action'])
            ->make(true);
    }

    public function show($id)
    {
        $tna = TrainingNeedsAnalysis::with(['unit', 'verifier'])->findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data'   => $tna,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tahun'               => 'required|integer|min:2020|max:2035',
            'unit_id'             => 'nullable|exists:master_units,id',
            'nama_pengusul'       => 'nullable|string|max:150',
            'target_peserta'      => 'required|string|max:255',
            'kategori_kompetensi' => 'required|string|max:50',
            'nama_kebutuhan'      => 'required|string|max:255',
            'sumber_kebutuhan'    => 'required|string|max:100',
            'gap_kompetensi'      => 'required|string',
            'tujuan_pengembangan' => 'required|string',
            'rekomendasi_solusi'  => 'required|string|max:50',
            'prioritas'           => 'required|in:Tinggi,Sedang,Rendah',
            'estimasi_peserta'    => 'required|integer|min:1',
            'estimasi_biaya'      => 'nullable|numeric|min:0',
            'status'              => 'required|in:Draft,Diajukan,Diverifikasi,Disetujui,Ditolak',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Generate Nomor TNA: TNA-YYYY-XXXX
        $tahun = $request->tahun;
        $prefix = "TNA-{$tahun}-";
        $last = TrainingNeedsAnalysis::where('nomor_tna', 'like', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->value('nomor_tna');
        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;
        $nomorTna = $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);

        $tna = TrainingNeedsAnalysis::create([
            'nomor_tna'           => $nomorTna,
            'tahun'               => $request->tahun,
            'unit_id'             => $request->unit_id,
            'nama_pengusul'       => $request->nama_pengusul ?: Auth::user()->name,
            'target_peserta'      => trim($request->target_peserta),
            'kategori_kompetensi' => $request->kategori_kompetensi,
            'nama_kebutuhan'      => trim($request->nama_kebutuhan),
            'sumber_kebutuhan'    => $request->sumber_kebutuhan,
            'gap_kompetensi'      => trim($request->gap_kompetensi),
            'tujuan_pengembangan' => trim($request->tujuan_pengembangan),
            'rekomendasi_solusi'  => $request->rekomendasi_solusi,
            'prioritas'           => $request->prioritas,
            'estimasi_peserta'    => $request->estimasi_peserta,
            'estimasi_biaya'      => $request->estimasi_biaya ?: 0,
            'status'              => $request->status,
            'created_by'          => Auth::user() ? Auth::user()->name : 'Admin',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Usulan TNA berhasil disimpan dengan nomor ' . $nomorTna . '.',
            'data'    => $tna,
        ]);
    }

    public function update(Request $request, $id)
    {
        $tna = TrainingNeedsAnalysis::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'tahun'               => 'required|integer|min:2020|max:2035',
            'unit_id'             => 'nullable|exists:master_units,id',
            'nama_pengusul'       => 'nullable|string|max:150',
            'target_peserta'      => 'required|string|max:255',
            'kategori_kompetensi' => 'required|string|max:50',
            'nama_kebutuhan'      => 'required|string|max:255',
            'sumber_kebutuhan'    => 'required|string|max:100',
            'gap_kompetensi'      => 'required|string',
            'tujuan_pengembangan' => 'required|string',
            'rekomendasi_solusi'  => 'required|string|max:50',
            'prioritas'           => 'required|in:Tinggi,Sedang,Rendah',
            'estimasi_peserta'    => 'required|integer|min:1',
            'estimasi_biaya'      => 'nullable|numeric|min:0',
            'status'              => 'required|in:Draft,Diajukan,Diverifikasi,Disetujui,Ditolak',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $tna->update([
            'tahun'               => $request->tahun,
            'unit_id'             => $request->unit_id,
            'nama_pengusul'       => $request->nama_pengusul ?: $tna->nama_pengusul,
            'target_peserta'      => trim($request->target_peserta),
            'kategori_kompetensi' => $request->kategori_kompetensi,
            'nama_kebutuhan'      => trim($request->nama_kebutuhan),
            'sumber_kebutuhan'    => $request->sumber_kebutuhan,
            'gap_kompetensi'      => trim($request->gap_kompetensi),
            'tujuan_pengembangan' => trim($request->tujuan_pengembangan),
            'rekomendasi_solusi'  => $request->rekomendasi_solusi,
            'prioritas'           => $request->prioritas,
            'estimasi_peserta'    => $request->estimasi_peserta,
            'estimasi_biaya'      => $request->estimasi_biaya ?: 0,
            'status'              => $request->status,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data usulan TNA berhasil diperbarui.',
            'data'    => $tna,
        ]);
    }

    public function verify(Request $request, $id)
    {
        $request->validate([
            'status'             => 'required|in:Disetujui,Ditolak,Diverifikasi',
            'catatan_verifikasi' => 'nullable|string',
        ]);

        $tna = TrainingNeedsAnalysis::findOrFail($id);

        $currentPegawai = DataDosenTendik::where('user_id', Auth::id())->first();
        $verifierId = $currentPegawai ? $currentPegawai->id : null;

        $tna->update([
            'status'             => $request->status,
            'catatan_verifikasi' => $request->catatan_verifikasi,
            'verified_by'        => $verifierId,
            'verified_at'        => now(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => "Usulan TNA {$tna->nomor_tna} berhasil diubah statusnya menjadi {$request->status}.",
        ]);
    }

    public function destroy($id)
    {
        $tna = TrainingNeedsAnalysis::findOrFail($id);
        $tna->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Usulan TNA berhasil dihapus.',
        ]);
    }
}
