<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\MiddlewareController;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\KpiPeriode;
use App\Models\KpiMasterPerspektif;
use App\Models\KpiMasterIndikator;
use App\Models\KpiUnitIndikator;
use App\Models\KpiApprovalHistory;
use App\Models\MasterUnit;
use App\Models\DataDosenTendik;
use App\Models\KpiPegawaiIndikator;
use App\Traits\ApiResponseTrait;

class KpiPerencanaanController extends MiddlewareController
{
    use ApiResponseTrait;

    public function __construct()
    {
        $this->registerPermissions('admin:kpi');
    }

    public function index(Request $request)
    {
        $periodes = KpiPeriode::orderBy('tahun', 'desc')->get();
        $selectedPeriodeId = $request->input('periode_id', optional(KpiPeriode::where('is_active', 1)->first())->id ?? optional($periodes->first())->id);
        $currentPeriode = KpiPeriode::find($selectedPeriodeId);

        $units = MasterUnit::orderBy('nama_unit', 'asc')->get();
        $selectedUnitId = $request->input('unit_id');

        $perspektifs = KpiMasterPerspektif::where('is_active', 1)->orderBy('urutan', 'asc')->get();
        $selectedPerspektifId = $request->input('perspektif_id');

        $selectedLevel = $request->input('level_kpi'); // 'all', 'rektor', 'unit'
        $selectedStatus = $request->input('status'); // 'all', 'draft', 'submitted', 'approved'
        $search = $request->input('search');

        $activeTab = $request->input('tab', 'all_list'); // 'all_list', 'rektor', 'unit', 'cascading'

        // Base Query
        $query = KpiUnitIndikator::with(['masterIndikator.perspektif', 'unit', 'parentUnitIndikator', 'childUnitIndikators', 'kpiPegawaiIndikators.pegawai'])
            ->where('periode_id', $selectedPeriodeId);

        if ($selectedUnitId && $selectedUnitId !== 'all') {
            $query->where('master_unit_id', $selectedUnitId);
        }

        if ($selectedPerspektifId && $selectedPerspektifId !== 'all') {
            $query->whereHas('masterIndikator', function ($q) use ($selectedPerspektifId) {
                $q->where('perspektif_id', $selectedPerspektifId);
            });
        }

        if ($selectedLevel && $selectedLevel !== 'all') {
            $query->where('level_kpi', $selectedLevel);
        }

        if ($selectedStatus && $selectedStatus !== 'all') {
            $query->where('status_approval', $selectedStatus);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('masterIndikator', function ($mq) use ($search) {
                    $mq->where('nama_indikator', 'like', "%{$search}%")
                       ->orWhere('kode_indikator', 'like', "%{$search}%");
                })->orWhere('sasaran_strategis', 'like', "%{$search}%")
                  ->orWhere('formula_pengukuran', 'like', "%{$search}%");
            });
        }

        $allKpis = (clone $query)->orderBy('urutan', 'asc')->orderBy('id', 'asc')->get();

        // Separate collections for tabs
        $kpiRektorList = $allKpis->filter(function ($i) {
            return $i->level_kpi === 'rektor';
        });

        $kpiUnitList = $allKpis->filter(function ($i) {
            return $i->level_kpi !== 'rektor';
        });

        // 4 Stat Cards
        $totalIndikator = $allKpis->count();
        $totalBobot = round($allKpis->sum('bobot'), 1);
        $totalRektor = $kpiRektorList->count();
        $totalUnit = $kpiUnitList->count();

        // BSC Weight distribution for mini progress bar
        $bscDistribution = [];
        $totalBobotBSC = $totalBobot > 0 ? $totalBobot : 1;
        $colorMap = [
            'FIN' => ['color' => '#10b981', 'name' => 'Keuangan (FIN)'],
            'CUS' => ['color' => '#0ea5e9', 'name' => 'Pelanggan (CUS)'],
            'INT' => ['color' => '#6366f1', 'name' => 'Proses Internal (INT)'],
            'LRN' => ['color' => '#f59e0b', 'name' => 'Pertumbuhan (LRN)'],
        ];

        foreach ($perspektifs as $p) {
            $pItems = $allKpis->filter(function ($k) use ($p) {
                return optional($k->masterIndikator)->perspektif_id == $p->id;
            });
            $pBobot = $pItems->sum('bobot');
            $pct = round(($pBobot / $totalBobotBSC) * 100, 1);
            $bscDistribution[] = [
                'perspektif' => $p,
                'bobot'      => $pBobot,
                'pct'        => $pct,
                'color'      => $colorMap[$p->kode]['color'] ?? '#64748b',
                'label'      => $colorMap[$p->kode]['name'] ?? $p->nama_perspektif,
            ];
        }

        // Master Indikators for wizard/picker
        $masterIndikators = KpiMasterIndikator::with(['perspektif', 'parent'])
            ->where('is_active', 1)
            ->orderBy('kode_indikator', 'asc')
            ->get();

        return view('admin::kpi.perencanaan.index', [
            'title'                => 'Perencanaan KPI',
            'menuIcon'             => 'fas fa-tasks',
            'periodes'             => $periodes,
            'currentPeriode'       => $currentPeriode,
            'units'                => $units,
            'selectedUnitId'       => $selectedUnitId,
            'perspektifs'          => $perspektifs,
            'selectedPerspektifId' => $selectedPerspektifId,
            'selectedLevel'        => $selectedLevel,
            'selectedStatus'       => $selectedStatus,
            'search'               => $search,
            'activeTab'            => $activeTab,
            'allKpis'              => $allKpis,
            'kpiRektorList'        => $kpiRektorList,
            'kpiUnitList'          => $kpiUnitList,
            'totalIndikator'       => $totalIndikator,
            'totalBobot'           => $totalBobot,
            'totalRektor'          => $totalRektor,
            'totalUnit'            => $totalUnit,
            'bscDistribution'      => $bscDistribution,
            'masterIndikators'     => $masterIndikators,
        ]);
    }

    /**
     * Simpan Perencanaan KPI Baru dari Wizard 4 Tahap
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'periode_id'         => 'required|exists:kpi_periodes,id',
            'level_kpi'          => 'required|string|in:rektor,unit',
            'master_unit_id'     => 'nullable|exists:master_units,id',
            'sasaran_strategis'  => 'nullable|string|max:500',
            'master_indikator_id'=> 'nullable|exists:kpi_master_indikators,id',
            'definisi_indikator' => 'nullable|string|max:255',
            'satuan'             => 'required|string|max:50',
            'target_angka'       => 'required|numeric',
            'bobot'              => 'required|numeric|min:0|max:100',
            'formula_pengukuran' => 'nullable|string|max:255',
            'jenis_cascading'    => 'nullable|string|max:50',
            'action_type'        => 'nullable|string|in:draft,submit',
            'catatan'            => 'nullable|string|max:500',
        ]);

        // Cari atau buat master indikator jika diinput custom
        $masterIndikatorId = $validated['master_indikator_id'] ?? null;
        if (!$masterIndikatorId && !empty($validated['definisi_indikator'])) {
            $perspektif = KpiMasterPerspektif::first();
            $mIndikator = KpiMasterIndikator::create([
                'nama_indikator' => $validated['definisi_indikator'],
                'kode_indikator' => 'KPI-' . strtoupper(Str::random(6)),
                'perspektif_id'  => $perspektif ? $perspektif->id : 1,
                'satuan'         => $validated['satuan'],
                'level'          => $validated['level_kpi'] === 'rektor' ? 'induk' : 'sub',
                'is_active'      => true,
            ]);
            $masterIndikatorId = $mIndikator->id;
        }

        $statusApproval = ($request->input('action_type') === 'submit') ? 'submitted' : 'draft';

        $unitIndikator = KpiUnitIndikator::create([
            'periode_id'          => $validated['periode_id'],
            'level_kpi'           => $validated['level_kpi'],
            'master_unit_id'      => $validated['master_unit_id'] ?? ($validated['level_kpi'] === 'rektor' ? null : optional(MasterUnit::first())->id),
            'sasaran_strategis'   => $validated['sasaran_strategis'] ?? null,
            'master_indikator_id' => $masterIndikatorId,
            'formula_pengukuran'  => $validated['formula_pengukuran'] ?? null,
            'target_angka'        => $validated['target_angka'],
            'target_label'        => (string)$validated['target_angka'],
            'satuan'              => $validated['satuan'],
            'bobot'               => $validated['bobot'],
            'target_terkunci'     => false,
            'jenis_cascading'     => $validated['jenis_cascading'] ?? 'Direct',
            'status_approval'     => $statusApproval,
            'status_kinerja'      => 'on_track',
            'status_monev'        => 'Draft',
        ]);

        // Simpan audit trail history
        KpiApprovalHistory::create([
            'kpi_unit_indikator_id' => $unitIndikator->id,
            'user_id'               => auth()->id(),
            'action'                => $statusApproval === 'submitted' ? 'submit' : 'draft',
            'from_status'           => null,
            'to_status'             => $statusApproval,
            'catatan'               => $request->input('catatan') ?: ($statusApproval === 'submitted' ? 'Pengajuan rencana indikator baru' : 'Draft rencana dibuat'),
        ]);

        return $this->sendSuccess('Rencana Indikator KPI berhasil disusun!', $unitIndikator);
    }

    public function show($id)
    {
        $item = KpiUnitIndikator::with(['masterIndikator.perspektif', 'unit', 'parentUnitIndikator', 'approvalHistories.user'])->findOrFail($id);
        return $this->sendSuccess('Data KPI berhasil dimuat.', $item);
    }

    public function update(Request $request, $id)
    {
        $item = KpiUnitIndikator::findOrFail($id);

        if ($item->target_terkunci) {
            return $this->sendError('Indikator telah dikunci oleh pimpinan dan tidak dapat diubah.', null, 403);
        }

        $validated = $request->validate([
            'level_kpi'          => 'required|string|in:rektor,unit',
            'master_unit_id'     => 'nullable|exists:master_units,id',
            'sasaran_strategis'  => 'nullable|string|max:500',
            'formula_pengukuran' => 'nullable|string|max:255',
            'target_angka'       => 'required|numeric',
            'satuan'             => 'required|string|max:50',
            'bobot'              => 'required|numeric|min:0|max:100',
            'jenis_cascading'    => 'nullable|string|max:50',
        ]);

        $item->update([
            'level_kpi'          => $validated['level_kpi'],
            'master_unit_id'     => $validated['master_unit_id'] ?? $item->master_unit_id,
            'sasaran_strategis'  => $validated['sasaran_strategis'],
            'formula_pengukuran' => $validated['formula_pengukuran'],
            'target_angka'       => $validated['target_angka'],
            'target_label'       => (string)$validated['target_angka'],
            'satuan'             => $validated['satuan'],
            'bobot'              => $validated['bobot'],
            'jenis_cascading'    => $validated['jenis_cascading'] ?? $item->jenis_cascading,
        ]);

        return $this->sendSuccess('Indikator KPI berhasil diperbarui.', $item);
    }

    public function destroy($id)
    {
        $item = KpiUnitIndikator::findOrFail($id);

        if ($item->target_terkunci) {
            return $this->sendError('Indikator telah dikunci dan tidak dapat dihapus.', null, 403);
        }

        $item->delete();
        return $this->sendSuccess('Indikator KPI berhasil dihapus.');
    }

    public function toggleLock($id)
    {
        $item = KpiUnitIndikator::findOrFail($id);
        $item->target_terkunci = !$item->target_terkunci;
        $item->save();

        $statusMsg = $item->target_terkunci ? 'Target indikator berhasil dikunci.' : 'Kunci target indikator dibuka.';
        return $this->sendSuccess($statusMsg, ['target_terkunci' => $item->target_terkunci]);
    }

    public function cascadeDown(Request $request)
    {
        $validated = $request->validate([
            'parent_kpi_id'   => 'required|exists:kpi_unit_indikators,id',
            'target_unit_ids' => 'required|array',
            'target_unit_ids.*' => 'exists:master_units,id',
            'jenis_cascading' => 'required|string|max:50',
            'bobot'           => 'required|numeric|min:0|max:100',
        ]);

        $parent = KpiUnitIndikator::findOrFail($validated['parent_kpi_id']);

        $createdCount = 0;
        foreach ($validated['target_unit_ids'] as $unitId) {
            KpiUnitIndikator::create([
                'periode_id'               => $parent->periode_id,
                'level_kpi'                => 'unit',
                'master_unit_id'           => $unitId,
                'master_indikator_id'      => $parent->master_indikator_id,
                'parent_unit_indikator_id' => $parent->id,
                'sasaran_strategis'        => $parent->sasaran_strategis,
                'formula_pengukuran'       => $parent->formula_pengukuran,
                'target_angka'             => $parent->target_angka,
                'target_label'             => $parent->target_label,
                'satuan'                   => $parent->satuan,
                'bobot'                    => $validated['bobot'],
                'jenis_cascading'          => $validated['jenis_cascading'],
                'status_approval'          => 'draft',
                'status_kinerja'           => 'on_track',
                'status_monev'             => 'Draft',
            ]);
            $createdCount++;
        }

        return $this->sendSuccess("Berhasil menurunkan indikator ke {$createdCount} Unit Kerja!");
    }

    /**
     * Memuat data Cascading ke Pegawai (Modal Mockup Halaman 1 Screen 2)
     */
    public function getCascadingPegawai($id)
    {
        $unitIndikator = KpiUnitIndikator::with(['masterIndikator.perspektif', 'unit', 'kpiPegawaiIndikators.pegawai'])->findOrFail($id);
        
        $pegawaiQuery = DataDosenTendik::select('id', 'user_id', 'nama', 'nip', 'posisi', 'unit_id');
        if ($unitIndikator->master_unit_id) {
            $pegawaiQuery->where('unit_id', $unitIndikator->master_unit_id);
        }
        $eligiblePegawai = $pegawaiQuery->orderBy('nama', 'asc')->get();

        if ($eligiblePegawai->isEmpty()) {
            $eligiblePegawai = DataDosenTendik::select('id', 'user_id', 'nama', 'nip', 'posisi', 'unit_id')->orderBy('nama', 'asc')->get();
        }

        return $this->sendSuccess('Data cascading pegawai berhasil dimuat.', [
            'indikator' => $unitIndikator,
            'assigned'  => $unitIndikator->kpiPegawaiIndikators,
            'eligible'  => $eligiblePegawai,
        ]);
    }

    /**
     * Simpan / Perbarui Cascading Indikator Unit ke Pegawai
     */
    public function saveCascadingPegawai(Request $request, $id)
    {
        $unitIndikator = KpiUnitIndikator::with('masterIndikator')->findOrFail($id);

        $validated = $request->validate([
            'assignments'                => 'required|array|min:1',
            'assignments.*.pegawai_id'   => 'required|exists:data_dosen_tendiks,id',
            'assignments.*.target_angka' => 'required|numeric',
            'assignments.*.bobot'        => 'nullable|numeric|min:0|max:100',
            'assignments.*.satuan'       => 'nullable|string|max:50',
            'assignments.*.triwulan'     => 'nullable|string|max:10',
        ]);

        $saved = [];
        foreach ($validated['assignments'] as $item) {
            $pegawai = DataDosenTendik::find($item['pegawai_id']);
            if (!$pegawai) continue;

            $kpiPegawai = KpiPegawaiIndikator::updateOrCreate(
                [
                    'kpi_unit_indikator_id' => $unitIndikator->id,
                    'pegawai_id'            => $pegawai->id,
                ],
                [
                    'user_id'         => $pegawai->user_id,
                    'periode_id'      => $unitIndikator->periode_id,
                    'master_unit_id'  => $unitIndikator->master_unit_id,
                    'kode_kpi'        => optional($unitIndikator->masterIndikator)->kode_indikator ?? ('IND-' . $unitIndikator->id),
                    'nama_indikator'  => optional($unitIndikator->masterIndikator)->nama_indikator ?? 'Indikator Kinerja',
                    'sasaran_kinerja' => $unitIndikator->sasaran_strategis ?? optional($unitIndikator->masterIndikator)->nama_indikator,
                    'satuan'          => !empty($item['satuan']) ? $item['satuan'] : ($unitIndikator->satuan ?? 'Dokumen'),
                    'target_angka'    => $item['target_angka'],
                    'bobot'           => $item['bobot'] ?? $unitIndikator->bobot,
                    'triwulan'        => $item['triwulan'] ?? 'TW3',
                    'status_approval' => 'draft',
                ]
            );
            $saved[] = $kpiPegawai;
        }

        return $this->sendSuccess("Berhasil menyimpan penugasan cascading ke " . count($saved) . " pegawai!", $saved);
    }

    /**
     * Hapus Penugasan Cascading Pegawai
     */
    public function deleteCascadingPegawai($pegawaiIndikatorId)
    {
        $kpiPegawai = KpiPegawaiIndikator::findOrFail($pegawaiIndikatorId);
        $kpiPegawai->delete();
        return $this->sendSuccess('Penugasan indikator pegawai berhasil dihapus.');
    }
}
