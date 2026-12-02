<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\MiddlewareController;
use Illuminate\Http\Request;
use App\Models\TrainingPlan;
use App\Models\TrainingNeedsAnalysis;
use App\Models\DataDosenTendik;
use Modules\System\Models\MenuSidebar;
use Yajra\DataTables\Facades\DataTables;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class TrainingPlanController extends MiddlewareController
{
    use ApiResponseTrait;

    public function __construct()
    {
        $this->registerPermissions('admin:training-plan');
    }

    public function index(?Request $request = null)
    {
        $request = $request ?? request();
        $tahun = $request->get('tahun', date('Y'));

        $stats = [
            'total'          => TrainingPlan::where('tahun', $tahun)->count(),
            'disetujui'      => TrainingPlan::where('tahun', $tahun)->where('status', 'Disetujui')->count(),
            'diusulkan'      => TrainingPlan::where('tahun', $tahun)->where('status', 'Diusulkan')->count(),
            'ditunda'        => TrainingPlan::where('tahun', $tahun)->where('status', 'Ditunda')->count(),
            'ditolak'        => TrainingPlan::where('tahun', $tahun)->where('status', 'Ditolak')->count(),
            'total_anggaran' => TrainingPlan::where('tahun', $tahun)->where('status', 'Disetujui')->sum('estimasi_biaya'),
            'total_peserta'  => TrainingPlan::where('tahun', $tahun)->where('status', 'Disetujui')->sum('estimasi_peserta'),
        ];

        // Daftar TNA yang Disetujui untuk pilihan referensi
        $tnaList = TrainingNeedsAnalysis::where('status', 'Disetujui')
            ->orderBy('nama_kebutuhan', 'asc')
            ->get();

        $menuIcon = MenuSidebar::where('route', 'admin.training-plan.index')->value('icon') ?: 'fas fa-calendar-alt';

        return view('admin::training.plan.index', [
            'title'    => 'Training Plan & Budget Tahunan',
            'menuIcon' => $menuIcon,
            'stats'    => $stats,
            'tnaList'  => $tnaList,
            'tahun'    => $tahun,
        ]);
    }

    public function datatable(Request $request)
    {
        $query = TrainingPlan::with(['tna', 'approver'])
            ->latest('id');

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('kuartal')) {
            $query->where('kuartal', $request->kuartal);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('nomor_program', function ($row) {
                return '<span class="badge badge-light border text-primary font-weight-bold px-2 py-1"><i class="fas fa-calendar mr-1"></i>' . e($row->nomor_program) . '</span>';
            })
            ->editColumn('nama_program', function ($row) {
                $html = '<div class="font-weight-bold text-dark" style="font-size:0.95rem;">' . e($row->nama_program) . '</div>';
                $html .= '<small class="text-muted"><i class="fas fa-chalkboard-teacher mr-1 text-teal"></i>' . e($row->penyelenggara) . ' (' . e($row->metode) . ')</small>';
                return $html;
            })
            ->editColumn('tna_ref', function ($row) {
                if ($row->tna) {
                    return '<span class="badge badge-info text-white px-2 py-1" title="' . e($row->tna->nama_kebutuhan) . '"><i class="fas fa-link mr-1"></i>' . e($row->tna->nomor_tna) . '</span><br><small class="text-muted">' . \Illuminate\Support\Str::limit($row->tna->nama_kebutuhan, 25) . '</small>';
                }
                return '<span class="badge badge-light border text-muted">Mandiri / Non-TNA</span>';
            })
            ->editColumn('jadwal_kuartal', function ($row) {
                $html = $row->kuartal_badge;
                if ($row->jadwal_rencana) {
                    $html .= '<div class="small text-muted mt-1 font-weight-bold">' . e($row->jadwal_rencana) . '</div>';
                }
                return $html;
            })
            ->editColumn('target_peserta', function ($row) {
                return '<div class="font-weight-bold text-dark">' . e($row->target_peserta) . '</div>' .
                       '<small class="badge badge-light border"><i class="fas fa-users mr-1"></i>~' . $row->estimasi_peserta . ' Peserta</small>';
            })
            ->editColumn('estimasi_biaya', function ($row) {
                $html = '<span class="font-weight-bold text-teal">' . $row->formatted_biaya . '</span>';
                if ($row->referensi_rkat) {
                    $html .= '<br><small class="badge badge-light border text-muted" title="Akun RKAT"><i class="fas fa-wallet mr-1"></i>' . e($row->referensi_rkat) . '</small>';
                }
                return $html;
            })
            ->editColumn('status', function ($row) {
                return $row->status_badge;
            })
            ->addColumn('action', function ($row) {
                $btn = '<div class="btn-group btn-group-sm" role="group">';
                $btn .= '<button type="button" class="btn btn-outline-info btn-detail" data-id="' . $row->id . '" title="Rincian Program"><i class="fas fa-eye"></i></button>';

                if (in_array($row->status, ['Diusulkan', 'Direviu'])) {
                    $btn .= '<button type="button" class="btn btn-outline-primary btn-edit" data-id="' . $row->id . '" title="Edit Program"><i class="fas fa-edit"></i></button>';
                    $btn .= '<button type="button" class="btn btn-outline-success btn-approve" data-id="' . $row->id . '" data-nomor="' . e($row->nomor_program) . '" title="Setujui Program"><i class="fas fa-check"></i></button>';
                }

                $btn .= '<button type="button" class="btn btn-outline-danger btn-delete" data-id="' . $row->id . '" data-nomor="' . e($row->nomor_program) . '" title="Hapus"><i class="fas fa-trash"></i></button>';
                $btn .= '</div>';
                return $btn;
            })
            ->rawColumns(['nomor_program', 'nama_program', 'tna_ref', 'jadwal_kuartal', 'target_peserta', 'estimasi_biaya', 'status', 'action'])
            ->make(true);
    }

    public function show($id)
    {
        $plan = TrainingPlan::with(['tna.unit', 'approver', 'trainings'])->findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data'   => $plan,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tahun'                 => 'required|integer|min:2020|max:2035',
            'nama_program'          => 'required|string|max:255',
            'tna_id'                => 'nullable|exists:training_needs_analyses,id',
            'kategori_kompetensi'   => 'nullable|string|max:50',
            'tujuan_kompetensi'     => 'required|string',
            'target_peserta'        => 'required|string|max:255',
            'estimasi_peserta'      => 'required|integer|min:1',
            'metode'                => 'required|string|max:50',
            'penyelenggara'         => 'required|string|max:150',
            'jadwal_rencana'        => 'nullable|string|max:100',
            'kuartal'               => 'required|in:Q1,Q2,Q3,Q4',
            'estimasi_biaya'        => 'nullable|numeric|min:0',
            'referensi_rkat'        => 'nullable|string|max:255',
            'indikator_keberhasilan'=> 'nullable|string',
            'status'                => 'required|in:Diusulkan,Direviu,Disetujui,Ditunda,Ditolak',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Generate Nomor Program: TPB-YYYY-XXXX
        $tahun = $request->tahun;
        $prefix = "TPB-{$tahun}-";
        $last = TrainingPlan::where('nomor_program', 'like', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->value('nomor_program');
        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;
        $nomorProgram = $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);

        $plan = TrainingPlan::create([
            'nomor_program'         => $nomorProgram,
            'tahun'                 => $request->tahun,
            'nama_program'          => trim($request->nama_program),
            'tna_id'                => $request->tna_id,
            'kategori_kompetensi'   => $request->kategori_kompetensi,
            'tujuan_kompetensi'     => trim($request->tujuan_kompetensi),
            'target_peserta'        => trim($request->target_peserta),
            'estimasi_peserta'      => $request->estimasi_peserta,
            'metode'                => $request->metode,
            'penyelenggara'         => trim($request->penyelenggara),
            'jadwal_rencana'        => $request->jadwal_rencana,
            'kuartal'               => $request->kuartal,
            'estimasi_biaya'        => $request->estimasi_biaya ?: 0,
            'referensi_rkat'        => $request->referensi_rkat,
            'indikator_keberhasilan'=> trim($request->indikator_keberhasilan),
            'status'                => $request->status,
            'created_by'            => Auth::user() ? Auth::user()->name : 'Admin',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Program Training Plan & Budget berhasil disimpan dengan nomor ' . $nomorProgram . '.',
            'data'    => $plan,
        ]);
    }

    public function update(Request $request, $id)
    {
        $plan = TrainingPlan::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'tahun'                 => 'required|integer|min:2020|max:2035',
            'nama_program'          => 'required|string|max:255',
            'tna_id'                => 'nullable|exists:training_needs_analyses,id',
            'kategori_kompetensi'   => 'nullable|string|max:50',
            'tujuan_kompetensi'     => 'required|string',
            'target_peserta'        => 'required|string|max:255',
            'estimasi_peserta'      => 'required|integer|min:1',
            'metode'                => 'required|string|max:50',
            'penyelenggara'         => 'required|string|max:150',
            'jadwal_rencana'        => 'nullable|string|max:100',
            'kuartal'               => 'required|in:Q1,Q2,Q3,Q4',
            'estimasi_biaya'        => 'nullable|numeric|min:0',
            'referensi_rkat'        => 'nullable|string|max:255',
            'indikator_keberhasilan'=> 'nullable|string',
            'status'                => 'required|in:Diusulkan,Direviu,Disetujui,Ditunda,Ditolak',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $plan->update([
            'tahun'                 => $request->tahun,
            'nama_program'          => trim($request->nama_program),
            'tna_id'                => $request->tna_id,
            'kategori_kompetensi'   => $request->kategori_kompetensi,
            'tujuan_kompetensi'     => trim($request->tujuan_kompetensi),
            'target_peserta'        => trim($request->target_peserta),
            'estimasi_peserta'      => $request->estimasi_peserta,
            'metode'                => $request->metode,
            'penyelenggara'         => trim($request->penyelenggara),
            'jadwal_rencana'        => $request->jadwal_rencana,
            'kuartal'               => $request->kuartal,
            'estimasi_biaya'        => $request->estimasi_biaya ?: 0,
            'referensi_rkat'        => $request->referensi_rkat,
            'indikator_keberhasilan'=> trim($request->indikator_keberhasilan),
            'status'                => $request->status,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data Training Plan & Budget berhasil diperbarui.',
            'data'    => $plan,
        ]);
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'status'              => 'required|in:Disetujui,Ditunda,Ditolak,Direviu',
            'catatan_persetujuan' => 'nullable|string',
        ]);

        $plan = TrainingPlan::findOrFail($id);

        $currentPegawai = DataDosenTendik::where('user_id', Auth::id())->first();
        $approverId = $currentPegawai ? $currentPegawai->id : null;

        $plan->update([
            'status'              => $request->status,
            'catatan_persetujuan' => $request->catatan_persetujuan,
            'approved_by'         => $approverId,
            'approved_at'         => now(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => "Program rencana {$plan->nomor_program} berhasil diubah statusnya menjadi {$request->status}.",
        ]);
    }

    public function destroy($id)
    {
        $plan = TrainingPlan::findOrFail($id);
        $plan->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Program Training Plan berhasil dihapus.',
        ]);
    }
}
