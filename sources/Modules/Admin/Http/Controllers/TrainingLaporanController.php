<?php

namespace Modules\Admin\Http\Controllers;

use App\Exports\LaporanRealisasiRkatExport;
use App\Http\Controllers\MiddlewareController;
use App\Models\MasterTandaTangan;
use App\Models\MasterUnit;
use App\Models\Training;
use App\Models\TrainingPlan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class TrainingLaporanController extends MiddlewareController
{
    public function __construct()
    {
        $this->registerPermissions('admin:training-laporan');
        $this->middleware('permission:admin:training-laporan:view')->only(['index']);
        $this->middleware('permission:admin:training-laporan:export')->only(['exportExcel', 'exportPdf']);
    }

    /**
     * Halaman Dashboard & Laporan Konsolidasi Realisasi RKAT Pelatihan
     */
    public function index(Request $request)
    {
        $data = $this->prepareReportData($request);
        $data['title'] = 'Laporan Realisasi RKAT Pelatihan';

        return view('admin::training.laporan.index', $data);
    }

    /**
     * Ekspor Laporan ke Format Excel (.xlsx)
     */
    public function exportExcel(Request $request)
    {
        $data = $this->prepareReportData($request);
        $tahun = $data['tahun'];
        $fileName = "LAPORAN_REALISASI_RKAT_PELATIHAN_{$tahun}.xlsx";

        return Excel::download(new LaporanRealisasiRkatExport($data), $fileName);
    }

    /**
     * Cetak Laporan Resmi ke Format PDF (A4 Landscape)
     */
    public function exportPdf(Request $request)
    {
        $data = $this->prepareReportData($request);
        $tahun = $data['tahun'];

        $pdf = Pdf::loadView('admin::training.laporan.cetak_pdf', $data)
            ->setPaper('A4', 'landscape');

        $fileName = "LAPORAN_REALISASI_RKAT_PELATIHAN_{$tahun}.pdf";

        return $pdf->stream($fileName);
    }

    /**
     * Siapkan dan hitung metrik konsolidasi data laporan
     */
    private function prepareReportData(Request $request): array
    {
        $tahun = $request->get('tahun', date('Y'));
        $unitId = $request->get('unit_id');
        $kategori = $request->get('kategori');

        // 1. Ambil data Training Plan (Program Terencana di RKAT)
        $plansQuery = TrainingPlan::with([
            'tna.unit',
            'trainings.pesertas.surveyResponse',
            'trainings.pesertas.evaluasiAtasan',
        ])
        ->when($tahun, fn($q) => $q->where('tahun', $tahun))
        ->when($unitId, fn($q) => $q->whereHas('tna', fn($tna) => $tna->where('unit_id', $unitId)))
        ->when($kategori, fn($q) => $q->where('kategori_kompetensi', $kategori))
        ->orderBy('nomor_program', 'asc');

        $plans = $plansQuery->get();

        // 2. Ambil data Training Ad-hoc (Kegiatan di luar RKAT terencana awal)
        $adhocQuery = Training::with([
            'pesertas.surveyResponse',
            'pesertas.evaluasiAtasan',
        ])
        ->whereNull('training_plan_id')
        ->when($tahun, fn($q) => $q->whereYear('tanggal_mulai', $tahun))
        ->when($kategori, fn($q) => $q->where('kategori', $kategori))
        ->orderBy('tanggal_mulai', 'asc');

        $adhocTrainings = $adhocQuery->get();

        // 3. Transformasi baris data Plan
        $allL1Scores = [];
        $allL2Gains = [];
        $allL3Statuses = [];
        $totalPesertaHadir = 0;
        $totalRealisasiBiaya = 0;
        $totalPaguRkat = $plans->sum('estimasi_biaya');
        $planTerlaksanaCount = 0;

        $processedPlans = $plans->map(function ($plan) use (
            &$allL1Scores,
            &$allL2Gains,
            &$allL3Statuses,
            &$totalPesertaHadir,
            &$totalRealisasiBiaya,
            &$planTerlaksanaCount
        ) {
            $trainings = $plan->trainings;
            $realisasiBiaya = $trainings->sum('biaya_realisasi');
            $totalRealisasiBiaya += $realisasiBiaya;

            // Kumpulkan peserta dari seluruh sesi training pada plan ini
            $pesertas = $trainings->flatMap->pesertas;
            $hadirCount = $pesertas->where('status_kehadiran', 'Hadir')->count();
            $totalPesertaHadir += $hadirCount;

            // Status Pelaksanaan
            $hasDone = $trainings->contains('status', 'Selesai');
            $hasRunning = $trainings->contains('status', 'Sedang Berjalan');
            $hasScheduled = $trainings->contains('status', 'Terjadwal');

            if ($hasDone) {
                $statusPelaksanaan = 'Selesai';
                $planTerlaksanaCount++;
            } elseif ($hasRunning) {
                $statusPelaksanaan = 'Sedang Berjalan';
                $planTerlaksanaCount++;
            } elseif ($hasScheduled) {
                $statusPelaksanaan = 'Terjadwal';
            } else {
                $statusPelaksanaan = ($plan->status === 'Disetujui') ? 'Belum Terlaksana' : $plan->status;
            }

            // Metrik Evaluasi Level 1 (Kepuasan 1 - 5)
            $l1Values = [];
            foreach ($pesertas as $p) {
                if ($p->surveyResponse) {
                    $resp = $p->surveyResponse;
                    $avgResp = ($resp->skor_materi + $resp->skor_narasumber + $resp->skor_fasilitas + $resp->skor_relevansi) / 4;
                    $l1Values[] = $avgResp;
                    $allL1Scores[] = $avgResp;
                }
            }
            $l1Score = count($l1Values) > 0 ? round(array_sum($l1Values) / count($l1Values), 2) : null;

            // Metrik Evaluasi Level 2 (Learning Gain)
            $l2Values = [];
            foreach ($pesertas as $p) {
                if ($p->learning_gain !== null) {
                    $l2Values[] = (float) $p->learning_gain;
                    $allL2Gains[] = (float) $p->learning_gain;
                }
            }
            $l2Gain = count($l2Values) > 0 ? round(array_sum($l2Values) / count($l2Values), 1) : null;

            // Metrik Evaluasi Level 3 (Penerapan Atasan)
            $l3Values = [];
            foreach ($pesertas as $p) {
                if ($p->evaluasiAtasan) {
                    $kat = $p->evaluasiAtasan->kategori_dampak;
                    $isPositif = in_array($kat, ['Signifikan', 'Positif', 'Sangat Baik', 'Baik']);
                    $l3Values[] = $isPositif;
                    $allL3Statuses[] = $isPositif;
                }
            }
            $l3PositifPct = count($l3Values) > 0
                ? round((count(array_filter($l3Values)) / count($l3Values)) * 100)
                : null;

            $selisih = $plan->estimasi_biaya - $realisasiBiaya;

            return [
                'id'                 => $plan->id,
                'kode'               => $plan->nomor_program,
                'tipe_sumber'        => 'RKAT Terencana',
                'nama_program'       => $plan->nama_program,
                'kategori'           => $plan->kategori_kompetensi ?: '-',
                'unit'               => $plan->tna && $plan->tna->unit ? $plan->tna->unit->nama_unit : 'Lintas Unit / Institusi',
                'jadwal'             => $plan->kuartal ?: ($plan->jadwal_rencana ?: '-'),
                'target_peserta'     => $plan->estimasi_peserta,
                'peserta_hadir'      => $hadirCount,
                'pagu_rkat'          => $plan->estimasi_biaya,
                'realisasi_biaya'    => $realisasiBiaya,
                'selisih_biaya'      => $selisih,
                'status_pelaksanaan' => $statusPelaksanaan,
                'l1_skor'            => $l1Score,
                'l2_gain'            => $l2Gain,
                'l3_positif_pct'     => $l3PositifPct,
                'is_adhoc'           => false,
            ];
        });

        // 4. Transformasi baris data Ad-hoc
        $processedAdhoc = $adhocTrainings->map(function ($adhoc) use (
            &$allL1Scores,
            &$allL2Gains,
            &$allL3Statuses,
            &$totalPesertaHadir,
            &$totalRealisasiBiaya
        ) {
            $realisasiBiaya = (float) ($adhoc->biaya_realisasi ?? 0);
            $totalRealisasiBiaya += $realisasiBiaya;

            $pesertas = $adhoc->pesertas;
            $hadirCount = $pesertas->where('status_kehadiran', 'Hadir')->count();
            $totalPesertaHadir += $hadirCount;

            // Metrik L1
            $l1Values = [];
            foreach ($pesertas as $p) {
                if ($p->surveyResponse) {
                    $resp = $p->surveyResponse;
                    $avgResp = ($resp->skor_materi + $resp->skor_narasumber + $resp->skor_fasilitas + $resp->skor_relevansi) / 4;
                    $l1Values[] = $avgResp;
                    $allL1Scores[] = $avgResp;
                }
            }
            $l1Score = count($l1Values) > 0 ? round(array_sum($l1Values) / count($l1Values), 2) : null;

            // Metrik L2
            $l2Values = [];
            foreach ($pesertas as $p) {
                if ($p->learning_gain !== null) {
                    $l2Values[] = (float) $p->learning_gain;
                    $allL2Gains[] = (float) $p->learning_gain;
                }
            }
            $l2Gain = count($l2Values) > 0 ? round(array_sum($l2Values) / count($l2Values), 1) : null;

            // Metrik L3
            $l3Values = [];
            foreach ($pesertas as $p) {
                if ($p->evaluasiAtasan) {
                    $kat = $p->evaluasiAtasan->kategori_dampak;
                    $isPositif = in_array($kat, ['Signifikan', 'Positif', 'Sangat Baik', 'Baik']);
                    $l3Values[] = $isPositif;
                    $allL3Statuses[] = $isPositif;
                }
            }
            $l3PositifPct = count($l3Values) > 0
                ? round((count(array_filter($l3Values)) / count($l3Values)) * 100)
                : null;

            return [
                'id'                 => $adhoc->id,
                'kode'               => 'ADHOC-' . substr($adhoc->id, 0, 6),
                'tipe_sumber'        => 'Kegiatan Ad-hoc',
                'nama_program'       => $adhoc->nama_training,
                'kategori'           => $adhoc->kategori ?: 'Ad-hoc',
                'unit'               => 'Mandiri / Penugasan Khusus',
                'jadwal'             => $adhoc->tanggal_mulai ? $adhoc->tanggal_mulai->format('d M Y') : '-',
                'target_peserta'     => $pesertas->count() ?: 1,
                'peserta_hadir'      => $hadirCount,
                'pagu_rkat'          => 0,
                'realisasi_biaya'    => $realisasiBiaya,
                'selisih_biaya'      => -$realisasiBiaya,
                'status_pelaksanaan' => $adhoc->status ?: 'Selesai',
                'l1_skor'            => $l1Score,
                'l2_gain'            => $l2Gain,
                'l3_positif_pct'     => $l3PositifPct,
                'is_adhoc'           => true,
            ];
        });

        // Gabungkan seluruh baris
        $reportItems = $processedPlans->concat($processedAdhoc);

        // 5. Kalkulasi Ringkasan Indikator Kinerja Utama (KPI Cards)
        $persentaseSerapan = $totalPaguRkat > 0
            ? round(($totalRealisasiBiaya / $totalPaguRkat) * 100, 1)
            : ($totalRealisasiBiaya > 0 ? 100.0 : 0.0);

        $totalProgramRencana = $plans->count();
        $persenKetercapaian = $totalProgramRencana > 0
            ? round(($planTerlaksanaCount / $totalProgramRencana) * 100, 1)
            : 0;

        $costPerTrainee = $totalPesertaHadir > 0
            ? round($totalRealisasiBiaya / $totalPesertaHadir)
            : 0;

        $overallL1Score = count($allL1Scores) > 0
            ? round(array_sum($allL1Scores) / count($allL1Scores), 2)
            : null;

        $overallL2Gain = count($allL2Gains) > 0
            ? round(array_sum($allL2Gains) / count($allL2Gains), 1)
            : null;

        $overallL3Pct = count($allL3Statuses) > 0
            ? round((count(array_filter($allL3Statuses)) / count($allL3Statuses)) * 100)
            : null;

        // Pilihan Filter
        $tahunList = TrainingPlan::select('tahun')->distinct()->pluck('tahun')->toArray();
        if (empty($tahunList)) {
            $tahunList = [date('Y')];
        }
        rsort($tahunList);

        $unitList = MasterUnit::orderBy('nama_unit', 'asc')->get();
        $selectedUnit = $unitId ? MasterUnit::find($unitId) : null;

        $kategoriList = [
            'Pedagogik',
            'Teknis',
            'Perilaku',
            'Digital',
            'Kepemimpinan',
            'Manajerial',
            'Sertifikasi Profesi',
            'Lainnya',
        ];

        // Pejabat Tanda Tangan untuk Cetak PDF
        $pejabatTtd = MasterTandaTangan::active()
            ->peruntukan('sdm')
            ->orderBy('urutan', 'asc')
            ->first();

        return [
            'tahun'                    => $tahun,
            'unitId'                   => $unitId,
            'kategori'                 => $kategori,
            'tahunList'                => $tahunList,
            'unitList'                 => $unitList,
            'selectedUnit'             => $selectedUnit,
            'kategoriList'             => $kategoriList,
            'reportItems'              => $reportItems,
            'totalPaguRkat'            => $totalPaguRkat,
            'totalRealisasiBiaya'      => $totalRealisasiBiaya,
            'totalSelisihBiaya'        => $totalPaguRkat - $totalRealisasiBiaya,
            'persentaseSerapan'        => $persentaseSerapan,
            'totalProgramRencana'      => $totalProgramRencana,
            'planTerlaksanaCount'      => $planTerlaksanaCount,
            'persenKetercapaian'       => $persenKetercapaian,
            'totalPesertaHadir'        => $totalPesertaHadir,
            'costPerTrainee'           => $costPerTrainee,
            'overallL1Score'           => $overallL1Score,
            'overallL2Gain'            => $overallL2Gain,
            'overallL3Pct'             => $overallL3Pct,
            'pejabatTtd'               => $pejabatTtd,
        ];
    }
}
