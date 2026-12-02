<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\MiddlewareController;
use Illuminate\Http\Request;
use App\Models\KpiPeriode;
use App\Models\KpiMasterPerspektif;
use App\Models\KpiUnitIndikator;
use App\Models\KpiApprovalHistory;
use App\Models\MasterUnit;
use App\Models\User;
use App\Traits\ApiResponseTrait;

class KpiApprovalController extends MiddlewareController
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

        $activeTab = $request->input('tab', 'pengajuan'); // 'pengajuan', 'riwayat', 'notifikasi'
        $selectedStatus = $request->input('status', 'all'); // 'all', 'submitted', 'verified_admin', 'approved', 'revision_needed'
        $search = $request->input('search');

        // Query Base
        $query = KpiUnitIndikator::with(['masterIndikator.perspektif', 'unit', 'approvalHistories.user'])
            ->where('periode_id', $selectedPeriodeId);

        if ($selectedUnitId && $selectedUnitId !== 'all') {
            $query->where('master_unit_id', $selectedUnitId);
        }

        if ($selectedPerspektifId && $selectedPerspektifId !== 'all') {
            $query->whereHas('masterIndikator', function ($q) use ($selectedPerspektifId) {
                $q->where('perspektif_id', $selectedPerspektifId);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('masterIndikator', function ($mq) use ($search) {
                    $mq->where('nama_indikator', 'like', "%{$search}%")
                       ->orWhere('kode_indikator', 'like', "%{$search}%");
                })->orWhere('sasaran_strategis', 'like', "%{$search}%");
            });
        }

        $allKpis = $query->orderBy('created_at', 'desc')->get();

        // 5 Metrik Utama (Mockup Image 8)
        $totalPengajuan = $allKpis->count();
        $menungguValidasi = $allKpis->whereIn('status_approval', ['draft', 'submitted'])->count();
        $menungguPersetujuan = $allKpis->where('status_approval', 'verified_admin')->count();
        $disetujui = $allKpis->where('status_approval', 'approved')->count();
        $ditolakRevisi = $allKpis->whereIn('status_approval', ['revision_needed', 'rejected'])->count();

        // Filter based on tab
        if ($activeTab === 'riwayat') {
            $submissions = $allKpis->whereIn('status_approval', ['approved', 'rejected', 'revision_needed']);
        } elseif ($activeTab === 'notifikasi') {
            $submissions = $allKpis->whereIn('status_approval', ['submitted', 'verified_admin']);
        } else {
            // Daftar Pengajuan
            if ($selectedStatus && $selectedStatus !== 'all') {
                $submissions = $allKpis->where('status_approval', $selectedStatus);
            } else {
                $submissions = $allKpis;
            }
        }

        // Active first item for the right review drawer
        $activeItem = $submissions->first() ?? $allKpis->first();

        // Riwayat approval audit trail
        $auditTrails = KpiApprovalHistory::with(['kpiUnitIndikator.masterIndikator', 'user'])
            ->whereHas('kpiUnitIndikator', function($q) use ($selectedPeriodeId) {
                $q->where('periode_id', $selectedPeriodeId);
            })
            ->orderBy('created_at', 'desc')
            ->take(15)
            ->get();

        return view('admin::kpi.approval.index', [
            'title'               => 'Validasi dan Persetujuan KPI',
            'menuIcon'            => 'fas fa-check-double',
            'periodes'            => $periodes,
            'currentPeriode'      => $currentPeriode,
            'units'               => $units,
            'selectedUnitId'      => $selectedUnitId,
            'perspektifs'         => $perspektifs,
            'selectedPerspektifId'=> $selectedPerspektifId,
            'activeTab'           => $activeTab,
            'selectedStatus'      => $selectedStatus,
            'search'              => $search,
            'submissions'         => $submissions,
            'activeItem'          => $activeItem,
            'auditTrails'         => $auditTrails,
            // 5 Stat Cards
            'totalPengajuan'      => $totalPengajuan,
            'menungguValidasi'    => $menungguValidasi,
            'menungguPersetujuan' => $menungguPersetujuan,
            'disetujui'           => $disetujui,
            'ditolakRevisi'       => $ditolakRevisi,
        ]);
    }

    public function review($id)
    {
        $kpi = KpiUnitIndikator::with(['masterIndikator.perspektif', 'unit', 'approvalHistories.user'])->findOrFail($id);
        return $this->sendSuccess('Data usulan KPI berhasil dimuat.', $kpi);
    }

    /**
     * Aksi Validasi (Admin SDM / LPM)
     */
    public function validateSubmission(Request $request, $id)
    {
        $kpi = KpiUnitIndikator::findOrFail($id);
        $kpi->status_approval = 'verified_admin';
        $kpi->validator_id = auth()->id();
        $kpi->validated_at = now();
        $kpi->catatan_validasi = $request->input('catatan') ?: 'Dokumen dan bukti dukung telah diverifikasi sesuai ketentuan.';
        $kpi->save();

        KpiApprovalHistory::create([
            'kpi_unit_indikator_id' => $kpi->id,
            'user_id'               => auth()->id(),
            'action'                => 'verify',
            'from_status'           => 'submitted',
            'to_status'             => 'verified_admin',
            'catatan'               => $kpi->catatan_validasi,
        ]);

        return $this->sendSuccess('Usulan KPI berhasil divalidasi dan diteruskan ke Rektor untuk pengesahan.', $kpi);
    }

    /**
     * Aksi Pengesahan / Setujui (Rektor / Pimpinan)
     */
    public function approve(Request $request, $id)
    {
        $kpi = KpiUnitIndikator::findOrFail($id);
        $kpi->status_approval = 'approved';
        $kpi->target_terkunci = true;
        $kpi->approver_id = auth()->id();
        $kpi->approved_at = now();
        $kpi->catatan_approval = $request->input('catatan') ?: 'Usulan target dan realisasi KPI telah disahkan resmi oleh Rektor.';
        $kpi->save();

        KpiApprovalHistory::create([
            'kpi_unit_indikator_id' => $kpi->id,
            'user_id'               => auth()->id(),
            'action'                => 'approve',
            'from_status'           => $kpi->status_approval,
            'to_status'             => 'approved',
            'catatan'               => $kpi->catatan_approval,
        ]);

        return $this->sendSuccess('Dokumen KPI berhasil disetujui dan disahkan secara resmi!', $kpi);
    }

    /**
     * Aksi Minta Revisi
     */
    public function requestRevision(Request $request, $id)
    {
        $validated = $request->validate([
            'catatan' => 'required|string|max:1000',
        ]);

        $kpi = KpiUnitIndikator::findOrFail($id);
        $oldStatus = $kpi->status_approval;
        $kpi->status_approval = 'revision_needed';
        $kpi->catatan_validasi = $validated['catatan'];
        $kpi->save();

        KpiApprovalHistory::create([
            'kpi_unit_indikator_id' => $kpi->id,
            'user_id'               => auth()->id(),
            'action'                => 'request_revision',
            'from_status'           => $oldStatus,
            'to_status'             => 'revision_needed',
            'catatan'               => $validated['catatan'],
        ]);

        return $this->sendSuccess('Permintaan revisi berhasil dikirimkan ke unit pengusul.', $kpi);
    }

    /**
     * Aksi Tolak / Tunda
     */
    public function reject(Request $request, $id)
    {
        $kpi = KpiUnitIndikator::findOrFail($id);
        $oldStatus = $kpi->status_approval;
        $kpi->status_approval = 'rejected';
        $kpi->catatan_validasi = $request->input('catatan') ?: 'Pengajuan KPI ditolak/ditunda.';
        $kpi->save();

        KpiApprovalHistory::create([
            'kpi_unit_indikator_id' => $kpi->id,
            'user_id'               => auth()->id(),
            'action'                => 'reject',
            'from_status'           => $oldStatus,
            'to_status'             => 'rejected',
            'catatan'               => $kpi->catatan_validasi,
        ]);

        return $this->sendSuccess('Pengajuan KPI telah ditolak/ditunda.', $kpi);
    }
}
