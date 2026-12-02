<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\MiddlewareController;
use Illuminate\Http\Request;
use App\Models\KpiPeriode;
use App\Models\MasterUnit;
use App\Models\DataDosenTendik;
use App\Models\KpiPegawaiIndikator;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Storage;

class KpiIndividuSayaController extends MiddlewareController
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
        $selectedStatus = $request->input('status', 'all'); // 'all', 'verified', 'submitted', 'revision_needed', 'draft'
        $activeTab = $request->input('tab', 'daftar'); // 'daftar', 'riwayat', 'rekap'

        // Identifikasi Pegawai Aktif (Fallback ke demo Budi Santoso jika login admin)
        $userId = auth()->id();
        $pegawai = DataDosenTendik::where('user_id', $userId)->first();
        if (!$pegawai) {
            $pegawai = DataDosenTendik::where('nama', 'like', '%Budi Santoso%')->first() 
                ?? DataDosenTendik::first();
        }

        // Cari Atasan Langsung
        $atasan = null;
        if ($pegawai) {
            // Ambil dari sample indikator atasan_id jika ada
            $sampleKpi = KpiPegawaiIndikator::where('pegawai_id', $pegawai->id)->whereNotNull('atasan_id')->first();
            if ($sampleKpi && $sampleKpi->atasan_id) {
                $atasan = DataDosenTendik::find($sampleKpi->atasan_id);
            }
            if (!$atasan) {
                $atasan = DataDosenTendik::where('nama', 'like', '%Siti Rahma%')->first();
            }
        }

        // Query Indikator Pegawai
        $query = KpiPegawaiIndikator::with(['kpiUnitIndikator.masterIndikator', 'atasan'])
            ->where('periode_id', $selectedPeriodeId);

        if ($pegawai) {
            $query->where('pegawai_id', $pegawai->id);
        }

        if ($selectedStatus && $selectedStatus !== 'all') {
            if ($selectedStatus === 'verified') {
                $query->whereIn('status_approval', ['verified', 'approved']);
            } else {
                $query->where('status_approval', $selectedStatus);
            }
        }

        $allKpis = KpiPegawaiIndikator::where('periode_id', $selectedPeriodeId)
            ->when($pegawai, function ($q) use ($pegawai) {
                $q->where('pegawai_id', $pegawai->id);
            })
            ->orderBy('urutan', 'asc')
            ->get();

        $kpis = $query->orderBy('urutan', 'asc')->get();

        // 5 Metrik Utama (Mockup Page 2)
        $totalIndikator = $allKpis->count();
        $tervalidasiCount = $allKpis->whereIn('status_approval', ['verified', 'approved'])->count();
        $menungguCount = $allKpis->where('status_approval', 'submitted')->count();
        $revisiCount = $allKpis->where('status_approval', 'revision_needed')->count();

        $tervalidasiPct = $totalIndikator > 0 ? round(($tervalidasiCount / $totalIndikator) * 100, 1) : 0;
        $menungguPct = $totalIndikator > 0 ? round(($menungguCount / $totalIndikator) * 100, 1) : 0;
        $revisiPct = $totalIndikator > 0 ? round(($revisiCount / $totalIndikator) * 100, 1) : 0;

        // Capaian Rata-rata KPI Saya
        $capaianSaya = $totalIndikator > 0 ? round($allKpis->avg('capaian_persen'), 1) : 92.5;

        // Catatan Terakhir dari Atasan
        $lastCatatanAtasan = $allKpis->whereNotNull('catatan_atasan')->where('catatan_atasan', '!=', '')->first();

        return view('admin::kpi.individu.saya.index', [
            'title'                => 'KPI Individu – KPI Saya',
            'menuIcon'             => 'fas fa-user-check',
            'periodes'             => $periodes,
            'currentPeriode'       => $currentPeriode,
            'units'                => $units,
            'selectedUnitId'       => $selectedUnitId,
            'selectedStatus'       => $selectedStatus,
            'activeTab'            => $activeTab,
            'pegawai'              => $pegawai,
            'atasan'               => $atasan,
            'kpis'                 => $kpis,
            'allKpis'              => $allKpis,
            // 5 Stat Cards
            'totalIndikator'       => $totalIndikator,
            'tervalidasiCount'     => $tervalidasiCount,
            'tervalidasiPct'       => $tervalidasiPct,
            'menungguCount'        => $menungguCount,
            'menungguPct'          => $menungguPct,
            'revisiCount'          => $revisiCount,
            'revisiPct'            => $revisiPct,
            'capaianSaya'          => $capaianSaya,
            'lastCatatanAtasan'    => $lastCatatanAtasan,
        ]);
    }

    public function detail($id)
    {
        $kpi = KpiPegawaiIndikator::with(['kpiUnitIndikator.masterIndikator', 'atasan'])->findOrFail($id);
        return $this->sendSuccess('Detail KPI individu berhasil dimuat.', $kpi);
    }

    public function storeRealisasi(Request $request)
    {
        $validated = $request->validate([
            'kpi_pegawai_indikator_id' => 'required|exists:kpi_pegawai_indikators,id',
            'realisasi_angka'          => 'required|numeric|min:0',
            'satuan'                   => 'nullable|string|max:50',
            'tanggal_capaian'          => 'required|date',
            'deskripsi_capaian'        => 'nullable|string|max:2000',
            'link_dokumen'             => 'nullable|url|max:500',
            'catatan_pegawai'          => 'nullable|string|max:1000',
            'action_type'              => 'required|in:draft,submit',
            'file_bukti'               => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240', // max 10MB
        ]);

        $kpi = KpiPegawaiIndikator::findOrFail($validated['kpi_pegawai_indikator_id']);
        
        $kpi->realisasi_angka   = $validated['realisasi_angka'];
        if (!empty($validated['satuan'])) {
            $kpi->satuan = $validated['satuan'];
        }
        $kpi->tanggal_capaian   = $validated['tanggal_capaian'];
        $kpi->deskripsi_capaian = $validated['deskripsi_capaian'] ?? $kpi->deskripsi_capaian;
        $kpi->link_dokumen      = $validated['link_dokumen'] ?? $kpi->link_dokumen;
        $kpi->catatan_pegawai   = $validated['catatan_pegawai'] ?? $kpi->catatan_pegawai;

        // Auto-Kalkulasi Capaian (%)
        if ($kpi->target_angka > 0) {
            $capaian = round(($kpi->realisasi_angka / $kpi->target_angka) * 100, 1);
            $kpi->capaian_persen = min($capaian, 120); // capped max 120%
        } else {
            $kpi->capaian_persen = 100.0;
        }

        // Kalkulasi Skor
        $kpi->skor = round(($kpi->capaian_persen * ($kpi->bobot ?: 10)) / 100, 2);

        // Upload Berkas Bukti
        if ($request->hasFile('file_bukti')) {
            $file = $request->file('file_bukti');
            $filename = 'bukti_kpi_' . $kpi->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('kpi_bukti', $filename, 'public');
            $kpi->file_bukti = $path;
        }

        if ($validated['action_type'] === 'submit') {
            $kpi->status_approval = 'submitted';
            $kpi->submitted_at = now();
            $message = 'Realisasi dan bukti dukung KPI berhasil diajukan ke atasan untuk verifikasi!';
        } else {
            $kpi->status_approval = 'draft';
            $message = 'Draft realisasi capaian berhasil disimpan sementara.';
        }

        $kpi->save();

        return $this->sendSuccess($message, $kpi);
    }
}
