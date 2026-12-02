<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\MiddlewareController;
use Illuminate\Http\Request;
use App\Models\KpiPeriode;
use App\Models\MasterUnit;
use App\Models\DataDosenTendik;
use App\Models\KpiPegawaiIndikator;
use App\Traits\ApiResponseTrait;

class KpiIndividuPegawaiController extends MiddlewareController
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
        $selectedUnitId = $request->input('unit_id', 'all');
        $selectedStatus = $request->input('status', 'all');
        $search = $request->input('search');

        // Query daftar staf / pegawai yang memiliki KPI pada periode ini
        $pegawaiIds = KpiPegawaiIndikator::where('periode_id', $selectedPeriodeId)
            ->distinct()
            ->pluck('pegawai_id');

        $staffQuery = DataDosenTendik::with('unit')
            ->whereIn('id', $pegawaiIds);

        if ($selectedUnitId && $selectedUnitId !== 'all') {
            $staffQuery->where('unit_id', $selectedUnitId);
        }

        if ($search) {
            $staffQuery->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('posisi', 'like', "%{$search}%");
            });
        }

        $staffList = $staffQuery->orderBy('nama', 'asc')->get();

        // Hitung metrik KPI per masing-masing staf
        foreach ($staffList as $staf) {
            $stafKpis = KpiPegawaiIndikator::where('pegawai_id', $staf->id)
                ->where('periode_id', $selectedPeriodeId)
                ->get();

            $staf->total_kpi         = $stafKpis->count();
            $staf->sudah_dikirim     = $stafKpis->where('status_approval', '!=', 'draft')->count();
            $staf->perlu_revisi      = $stafKpis->where('status_approval', 'revision_needed')->count();
            $staf->menunggu_validasi = $stafKpis->where('status_approval', 'submitted')->count();
            $staf->tervalidasi       = $stafKpis->whereIn('status_approval', ['verified', 'approved'])->count();
            $staf->avg_capaian       = $staf->total_kpi > 0 ? round($stafKpis->avg('capaian_persen'), 1) : 0;
        }

        // Filter status jika diminta
        if ($selectedStatus && $selectedStatus !== 'all') {
            if ($selectedStatus === 'submitted') {
                $staffList = $staffList->filter(fn($s) => $s->menunggu_validasi > 0);
            } elseif ($selectedStatus === 'revision_needed') {
                $staffList = $staffList->filter(fn($s) => $s->perlu_revisi > 0);
            } elseif ($selectedStatus === 'verified') {
                $staffList = $staffList->filter(fn($s) => $s->tervalidasi > 0);
            }
        }

        // Active first employee & their active indicator for the right detail panel (Mockup Page 2 Bottom Right)
        $activeStaff = $staffList->first();
        $activeIndicator = null;
        if ($activeStaff) {
            $activeIndicator = KpiPegawaiIndikator::where('pegawai_id', $activeStaff->id)
                ->where('periode_id', $selectedPeriodeId)
                ->where('status_approval', 'submitted')
                ->first()
                ?? KpiPegawaiIndikator::where('pegawai_id', $activeStaff->id)->where('periode_id', $selectedPeriodeId)->first();
        }

        return view('admin::kpi.individu.pegawai.index', [
            'title'             => 'KPI Pegawai – Monitoring Bawahan (Atasan)',
            'menuIcon'          => 'fas fa-users-cog',
            'periodes'          => $periodes,
            'currentPeriode'    => $currentPeriode,
            'units'             => $units,
            'selectedUnitId'    => $selectedUnitId,
            'selectedStatus'    => $selectedStatus,
            'search'            => $search,
            'staffList'         => $staffList,
            'activeStaff'       => $activeStaff,
            'activeIndicator'   => $activeIndicator,
        ]);
    }

    public function getIndicators($pegawaiId)
    {
        $indicators = KpiPegawaiIndikator::where('pegawai_id', $pegawaiId)
            ->orderBy('urutan', 'asc')
            ->get();
        return $this->sendSuccess('Daftar indikator bawahan berhasil dimuat.', $indicators);
    }

    public function getIndicatorDetail($id)
    {
        $kpi = KpiPegawaiIndikator::with(['pegawai.unit', 'kpiUnitIndikator.masterIndikator'])->findOrFail($id);
        return $this->sendSuccess('Detail pengajuan KPI bawahan berhasil dimuat.', $kpi);
    }

    public function approve(Request $request, $id)
    {
        $kpi = KpiPegawaiIndikator::findOrFail($id);
        $kpi->status_approval = 'verified';
        $kpi->catatan_atasan = $request->input('catatan') ?: 'Capaian dan berkas bukti telah diperiksa dan disetujui resmi oleh atasan langsung.';
        $kpi->atasan_id = auth()->id();
        $kpi->verified_at = now();
        $kpi->save();

        return $this->sendSuccess('Pengajuan realisasi KPI berhasil diverifikasi dan disetujui!', $kpi);
    }

    public function revision(Request $request, $id)
    {
        $validated = $request->validate([
            'catatan' => 'required|string|max:1000',
        ]);

        $kpi = KpiPegawaiIndikator::findOrFail($id);
        $kpi->status_approval = 'revision_needed';
        $kpi->catatan_atasan = $validated['catatan'];
        $kpi->atasan_id = auth()->id();
        $kpi->save();

        return $this->sendSuccess('Pengajuan KPI telah dikembalikan ke bawahan dengan catatan revisi.', $kpi);
    }
}
