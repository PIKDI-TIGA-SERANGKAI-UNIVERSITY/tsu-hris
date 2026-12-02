<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\MiddlewareController;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\KpiPeriode;
use App\Models\KpiMasterPerspektif;
use App\Models\KpiMasterIndikator;
use App\Models\KpiUnitIndikator;
use App\Models\KpiApprovalHistory;
use App\Models\MasterUnit;
use App\Models\User;
use App\Models\KpiPegawaiIndikator;
use App\Traits\ApiResponseTrait;

class KpiRealisasiController extends MiddlewareController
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

        $activeQuarter = $request->input('quarter', 'q3'); // 'all', 'q1', 'q2', 'q3', 'q4'
        $selectedStatus = $request->input('status'); // 'all', 'sudah', 'belum'
        $search = $request->input('search');

        // Query
        $query = KpiUnitIndikator::with(['masterIndikator.perspektif', 'unit', 'kpiPegawaiIndikators.pegawai'])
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

        $allKpis = $query->orderBy('urutan', 'asc')->orderBy('id', 'asc')->get();

        // Filter status based on active quarter
        if ($selectedStatus === 'sudah') {
            $filteredKpis = $allKpis->filter(function ($k) use ($activeQuarter) {
                if ($activeQuarter === 'all') {
                    return $k->realisasi_angka !== null;
                }
                $field = 'realisasi_' . $activeQuarter;
                return $k->{$field} !== null;
            });
        } elseif ($selectedStatus === 'belum') {
            $filteredKpis = $allKpis->filter(function ($k) use ($activeQuarter) {
                if ($activeQuarter === 'all') {
                    return $k->realisasi_angka === null;
                }
                $field = 'realisasi_' . $activeQuarter;
                return $k->{$field} === null;
            });
        } else {
            $filteredKpis = $allKpis;
        }

        // Metrics for active quarter
        $totalIndikator = $allKpis->count();
        if ($activeQuarter === 'all') {
            $sudahDiinput = $allKpis->whereNotNull('realisasi_angka')->count();
        } else {
            $realField = 'realisasi_' . $activeQuarter;
            $sudahDiinput = $allKpis->whereNotNull($realField)->count();
        }

        $belumDiinput = max(0, $totalIndikator - $sudahDiinput);
        $progresInput = $totalIndikator > 0 ? round(($sudahDiinput / $totalIndikator) * 100, 1) : 0;

        return view('admin::kpi.realisasi.index', [
            'title'                => 'Input dan Realisasi KPI',
            'menuIcon'             => 'fas fa-edit',
            'periodes'             => $periodes,
            'currentPeriode'       => $currentPeriode,
            'units'                => $units,
            'selectedUnitId'       => $selectedUnitId,
            'perspektifs'          => $perspektifs,
            'selectedPerspektifId' => $selectedPerspektifId,
            'activeQuarter'        => $activeQuarter,
            'selectedStatus'       => $selectedStatus,
            'search'               => $search,
            'filteredKpis'         => $filteredKpis,
            'totalIndikator'       => $totalIndikator,
            'sudahDiinput'         => $sudahDiinput,
            'belumDiinput'         => $belumDiinput,
            'progresInput'         => $progresInput,
        ]);
    }

    /**
     * Halaman Input KPI Baru (Mockup Image 6)
     */
    public function create(Request $request)
    {
        $periodes = KpiPeriode::orderBy('tahun', 'desc')->get();
        $selectedPeriodeId = $request->input('periode_id', optional(KpiPeriode::where('is_active', 1)->first())->id ?? optional($periodes->first())->id);
        $currentPeriode = KpiPeriode::find($selectedPeriodeId);

        $perspektifs = KpiMasterPerspektif::where('is_active', 1)->orderBy('urutan', 'asc')->get();
        $units = MasterUnit::orderBy('nama_unit', 'asc')->get();
        $masterIndikators = KpiMasterIndikator::with(['perspektif'])->where('is_active', 1)->orderBy('kode_indikator', 'asc')->get();

        $quarter = $request->input('quarter', 'q3');

        return view('admin::kpi.realisasi.form', [
            'title'            => 'Input KPI ' . ($currentPeriode ? $currentPeriode->tahun : '2027'),
            'menuIcon'         => 'fas fa-pen-square',
            'isEdit'           => false,
            'kpi'              => new KpiUnitIndikator(),
            'periodes'         => $periodes,
            'currentPeriode'   => $currentPeriode,
            'perspektifs'      => $perspektifs,
            'units'            => $units,
            'masterIndikators' => $masterIndikators,
            'quarter'          => $quarter,
        ]);
    }

    /**
     * Halaman Edit & Detail Input KPI (Mockup Image 6)
     */
    public function edit(Request $request, $id)
    {
        $kpi = KpiUnitIndikator::with(['masterIndikator.perspektif', 'unit', 'childUnitIndikators.unit', 'approvalHistories.user'])->findOrFail($id);

        $periodes = KpiPeriode::orderBy('tahun', 'desc')->get();
        $currentPeriode = $kpi->periode ?: KpiPeriode::find($kpi->periode_id);

        $perspektifs = KpiMasterPerspektif::where('is_active', 1)->orderBy('urutan', 'asc')->get();
        $units = MasterUnit::orderBy('nama_unit', 'asc')->get();
        $masterIndikators = KpiMasterIndikator::with(['perspektif'])->where('is_active', 1)->orderBy('kode_indikator', 'asc')->get();

        $quarter = $request->input('quarter', 'q3');

        $levelTitle = $kpi->level_kpi === 'rektor' ? 'Input KPI Rektor' : 'Input KPI Unit';

        return view('admin::kpi.realisasi.form', [
            'title'            => "{$levelTitle} " . ($currentPeriode ? $currentPeriode->tahun : '2027'),
            'menuIcon'         => 'fas fa-pen-square',
            'isEdit'           => true,
            'kpi'              => $kpi,
            'periodes'         => $periodes,
            'currentPeriode'   => $currentPeriode,
            'perspektifs'      => $perspektifs,
            'units'            => $units,
            'masterIndikators' => $masterIndikators,
            'quarter'          => $quarter,
        ]);
    }

    /**
     * Simpan KPI Baru dari Form Image 6
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_kpi'            => 'nullable|string|max:50',
            'periode_id'          => 'required|exists:kpi_periodes,id',
            'level_kpi'           => 'required|string|in:rektor,unit',
            'perspektif_id'       => 'required|exists:kpi_master_perspektifs,id',
            'sasaran_strategis'   => 'required|string|max:500',
            'nama_indikator'      => 'required|string|max:255',
            'jenis_kpi'           => 'nullable|string|max:50',
            'definisi_operasional'=> 'nullable|string|max:1000',
            'formula_pengukuran'  => 'nullable|string|max:255',
            'satuan'              => 'required|string|max:50',
            'baseline'            => 'nullable|numeric',
            'target_angka'        => 'required|numeric',
            'sumber_target'       => 'nullable|string|max:255',
            'frekuensi_monitoring'=> 'nullable|string|max:50',
            'bobot'               => 'required|numeric|min:0|max:100',
            'pic_utama'           => 'nullable|string|max:255',
            'unit_terkait'        => 'nullable|string|max:255',
            'master_unit_id'      => 'nullable|exists:master_units,id',
            'realisasi_angka'     => 'nullable|numeric',
            'quarter'             => 'required|string|in:all,q1,q2,q3,q4',
            'file_bukti'          => 'nullable|file|mimes:pdf,docx,xlsx,jpg,png,jpeg|max:10240',
            'catatan_validasi'    => 'nullable|string|max:500',
            'action_type'         => 'nullable|string|in:draft,submit,lock',
        ]);

        // Cari atau buat master indikator
        $kodeKpi = $validated['kode_kpi'] ?: ('KPI-' . strtoupper(Str::random(6)));
        $mIndikator = KpiMasterIndikator::create([
            'nama_indikator'       => $validated['nama_indikator'],
            'kode_indikator'       => $kodeKpi,
            'perspektif_id'        => $validated['perspektif_id'],
            'satuan'               => $validated['satuan'],
            'deskripsi'            => $validated['definisi_operasional'] ?? null,
            'formula_penghitungan' => $validated['formula_pengukuran'] ?? null,
            'level'                => $validated['level_kpi'] === 'rektor' ? 'induk' : 'sub',
            'is_active'            => true,
        ]);

        $statusApproval = match($validated['action_type'] ?? 'draft') {
            'submit' => 'submitted',
            'lock'   => 'approved',
            default  => 'draft',
        };

        $quarter = $validated['quarter'];
        $target = (float)$validated['target_angka'];
        $realisasi = isset($validated['realisasi_angka']) ? (float)$validated['realisasi_angka'] : null;
        $bobot = (float)$validated['bobot'];

        $capaian = null;
        $skor = null;
        if ($realisasi !== null && $target > 0) {
            $capaian = round(($realisasi / $target) * 100, 2);
            $skor = round(($capaian * $bobot) / 100, 2);
        }

        // Upload Evidence
        $filePath = null;
        if ($request->hasFile('file_bukti')) {
            $file = $request->file('file_bukti');
            $filename = 'evidence_' . time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('kpi_evidence', $filename, 'public');
        }

        $kpi = new KpiUnitIndikator();
        $kpi->periode_id = $validated['periode_id'];
        $kpi->level_kpi = $validated['level_kpi'];
        $kpi->master_unit_id = $validated['master_unit_id'] ?? ($validated['level_kpi'] === 'rektor' ? null : optional(MasterUnit::first())->id);
        $kpi->master_indikator_id = $mIndikator->id;
        $kpi->sasaran_strategis = $validated['sasaran_strategis'];
        $kpi->formula_pengukuran = $validated['formula_pengukuran'] ?? null;
        $kpi->satuan = $validated['satuan'];
        $kpi->target_angka = $target;
        $kpi->target_label = (string)$target;
        $kpi->bobot = $bobot;
        $kpi->target_terkunci = ($validated['action_type'] === 'lock');
        $kpi->unit_terkait = $validated['unit_terkait'] ?? null;
        $kpi->status_approval = $statusApproval;
        $kpi->status_kinerja = ($capaian && $capaian < 90) ? 'perlu_perhatian' : 'on_track';
        $kpi->catatan_validasi = $validated['catatan_validasi'] ?? null;

        if ($quarter === 'all') {
            $kpi->realisasi_angka = $realisasi;
            $kpi->capaian_persen = $capaian;
            $kpi->skor = $skor;
            $kpi->file_bukti = $filePath;
        } else {
            $kpi->{'target_' . $quarter} = $target;
            $kpi->{'realisasi_' . $quarter} = $realisasi;
            $kpi->{'capaian_' . $quarter} = $capaian;
            $kpi->{'skor_' . $quarter} = $skor;
            $kpi->{'file_bukti_' . $quarter} = $filePath;
            $kpi->{'status_' . $quarter} = $realisasi !== null ? 'selesai' : 'in_progress';

            $kpi->realisasi_angka = $realisasi;
            $kpi->capaian_persen = $capaian;
            $kpi->skor = $skor;
            $kpi->file_bukti = $filePath;
        }

        $kpi->save();

        // Audit Trail
        KpiApprovalHistory::create([
            'kpi_unit_indikator_id' => $kpi->id,
            'user_id'               => auth()->id(),
            'action'                => $statusApproval,
            'from_status'           => null,
            'to_status'             => $statusApproval,
            'catatan'               => 'Penyusunan indikator & input realisasi baru',
        ]);

        return redirect()->route('admin.kpi.realisasi.index', ['quarter' => $quarter])
            ->with('success', 'Indikator KPI dan Realisasi berhasil disimpan!');
    }

    /**
     * Update dari Form Lengkap Image 6
     */
    public function update(Request $request, $id)
    {
        $kpi = KpiUnitIndikator::findOrFail($id);

        $validated = $request->validate([
            'perspektif_id'       => 'nullable|exists:kpi_master_perspektifs,id',
            'sasaran_strategis'   => 'required|string|max:500',
            'nama_indikator'      => 'required|string|max:255',
            'definisi_operasional'=> 'nullable|string|max:1000',
            'formula_pengukuran'  => 'nullable|string|max:255',
            'satuan'              => 'required|string|max:50',
            'baseline'            => 'nullable|numeric',
            'target_angka'        => 'required|numeric',
            'bobot'               => 'required|numeric|min:0|max:100',
            'pic_utama'           => 'nullable|string|max:255',
            'unit_terkait'        => 'nullable|string|max:255',
            'realisasi_angka'     => 'nullable|numeric',
            'quarter'             => 'required|string|in:all,q1,q2,q3,q4',
            'file_bukti'          => 'nullable|file|mimes:pdf,docx,xlsx,jpg,png,jpeg|max:10240',
            'catatan_validasi'    => 'nullable|string|max:500',
            'action_type'         => 'nullable|string|in:draft,submit,lock',
        ]);

        // Update Master Indikator
        if ($kpi->masterIndikator) {
            $kpi->masterIndikator->update([
                'nama_indikator'       => $validated['nama_indikator'],
                'satuan'               => $validated['satuan'],
                'deskripsi'            => $validated['definisi_operasional'] ?? $kpi->masterIndikator->deskripsi,
                'formula_penghitungan' => $validated['formula_pengukuran'] ?? $kpi->masterIndikator->formula_penghitungan,
                'perspektif_id'        => $validated['perspektif_id'] ?? $kpi->masterIndikator->perspektif_id,
            ]);
        }

        $quarter = $validated['quarter'];
        $target = (float)$validated['target_angka'];
        $realisasi = isset($validated['realisasi_angka']) ? (float)$validated['realisasi_angka'] : null;
        $bobot = (float)$validated['bobot'];

        $capaian = null;
        $skor = null;
        if ($realisasi !== null && $target > 0) {
            $capaian = round(($realisasi / $target) * 100, 2);
            $skor = round(($capaian * $bobot) / 100, 2);
        }

        // Upload Evidence
        if ($request->hasFile('file_bukti')) {
            $file = $request->file('file_bukti');
            $filename = 'evidence_' . $kpi->id . '_' . $quarter . '_' . time() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('kpi_evidence', $filename, 'public');
            $kpi->file_bukti = $filePath;
            if ($quarter !== 'all') {
                $kpi->{'file_bukti_' . $quarter} = $filePath;
            }
        }

        $kpi->sasaran_strategis = $validated['sasaran_strategis'];
        $kpi->formula_pengukuran = $validated['formula_pengukuran'] ?? $kpi->formula_pengukuran;
        $kpi->satuan = $validated['satuan'];
        $kpi->target_angka = $target;
        $kpi->target_label = (string)$target;
        $kpi->bobot = $bobot;
        $kpi->unit_terkait = $validated['unit_terkait'] ?? $kpi->unit_terkait;
        $kpi->catatan_validasi = $validated['catatan_validasi'] ?? $kpi->catatan_validasi;

        if ($validated['action_type'] === 'lock') {
            $kpi->target_terkunci = true;
            $kpi->status_approval = 'approved';
        } elseif ($validated['action_type'] === 'submit') {
            $kpi->status_approval = 'submitted';
        }

        if ($quarter === 'all') {
            $kpi->realisasi_angka = $realisasi;
            $kpi->capaian_persen = $capaian;
            $kpi->skor = $skor;
        } else {
            $kpi->{'target_' . $quarter} = $target;
            $kpi->{'realisasi_' . $quarter} = $realisasi;
            $kpi->{'capaian_' . $quarter} = $capaian;
            $kpi->{'skor_' . $quarter} = $skor;
            $kpi->{'status_' . $quarter} = $realisasi !== null ? 'selesai' : 'in_progress';

            $kpi->realisasi_angka = $realisasi;
            $kpi->capaian_persen = $capaian;
            $kpi->skor = $skor;
        }

        if ($capaian !== null) {
            $kpi->status_kinerja = ($capaian < 90) ? 'perlu_perhatian' : 'on_track';
        }

        $kpi->save();

        // Audit Trail
        KpiApprovalHistory::create([
            'kpi_unit_indikator_id' => $kpi->id,
            'user_id'               => auth()->id(),
            'action'                => $validated['action_type'] ?? 'update',
            'from_status'           => $kpi->status_approval,
            'to_status'             => $kpi->status_approval,
            'catatan'               => "Pembaruan detail realisasi {$quarter}: {$realisasi} {$kpi->satuan} (Capaian: {$capaian}%)",
        ]);

        return redirect()->route('admin.kpi.realisasi.index', ['quarter' => $quarter])
            ->with('success', 'Data Detail Realisasi KPI berhasil diperbarui!');
    }

    public function show($id)
    {
        $item = KpiUnitIndikator::with(['masterIndikator.perspektif', 'unit', 'approvalHistories.user'])->findOrFail($id);
        return $this->sendSuccess('Data realisasi KPI berhasil dimuat.', $item);
    }

    public function storeRealisasi(Request $request, $id)
    {
        $item = KpiUnitIndikator::findOrFail($id);

        if ($item->target_terkunci) {
            return $this->sendError('Indikator telah dikunci oleh pimpinan dan realisasi tidak dapat diubah.', null, 403);
        }

        $validated = $request->validate([
            'quarter'                => 'required|string|in:all,q1,q2,q3,q4',
            'target_angka'           => 'required|numeric',
            'realisasi_angka'        => 'required|numeric',
            'analisis_capaian'       => 'nullable|string|max:1000',
            'kendala'                => 'nullable|string|max:1000',
            'rencana_tindak_lanjut'  => 'nullable|string|max:1000',
            'target_terkunci'        => 'nullable|boolean',
            'file_bukti'             => 'nullable|file|mimes:pdf,docx,xlsx,jpg,png,jpeg|max:10240',
        ]);

        $quarter = $validated['quarter'];
        $target = (float)$validated['target_angka'];
        $realisasi = (float)$validated['realisasi_angka'];
        $bobot = (float)$item->bobot;

        $polaritas = strtolower(optional($item->masterIndikator)->polaritas ?? 'maximize');
        if ($target > 0) {
            if ($polaritas === 'minimize') {
                $capaian = ($realisasi > 0) ? ($target / $realisasi) * 100.0 : 100.0;
            } else {
                $capaian = ($realisasi / $target) * 100.0;
            }
        } else {
            $capaian = 100.0;
        }

        $capaian = round($capaian, 2);
        $skor = round(($capaian * $bobot) / 100.0, 2);

        $filePath = null;
        if ($request->hasFile('file_bukti')) {
            $file = $request->file('file_bukti');
            $filename = 'evidence_' . $item->id . '_' . $quarter . '_' . time() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('kpi_evidence', $filename, 'public');
        }

        $statusKinerja = 'on_track';
        if ($capaian < 70) {
            $statusKinerja = 'behind_target';
        } elseif ($capaian < 90) {
            $statusKinerja = 'perlu_perhatian';
        }

        $item->target_angka = $target;
        $item->analisis_capaian = $validated['analisis_capaian'] ?? $item->analisis_capaian;
        $item->kendala = $validated['kendala'] ?? $item->kendala;
        $item->rencana_tindak_lanjut = $validated['rencana_tindak_lanjut'] ?? $item->rencana_tindak_lanjut;
        $item->status_kinerja = $statusKinerja;

        if ($request->has('target_terkunci')) {
            $item->target_terkunci = (bool)$validated['target_terkunci'];
        }

        if ($quarter === 'all') {
            $item->realisasi_angka = $realisasi;
            $item->capaian_persen = $capaian;
            $item->skor = $skor;
            if ($filePath) {
                $item->file_bukti = $filePath;
            }
            $item->status_monev = ($capaian >= 100) ? 'Tercapai' : 'Terevaluasi';
        } else {
            $item->{'realisasi_' . $quarter} = $realisasi;
            $item->{'capaian_' . $quarter} = $capaian;
            $item->{'skor_' . $quarter} = $skor;
            $item->{'status_' . $quarter} = 'selesai';
            if ($filePath) {
                $item->{'file_bukti_' . $quarter} = $filePath;
                $item->file_bukti = $filePath;
            }

            $item->realisasi_angka = $realisasi;
            $item->capaian_persen = $capaian;
            $item->skor = $skor;
            $item->status_monev = ($capaian >= 100) ? 'Tercapai' : 'Terevaluasi';
        }

        $item->save();

        KpiApprovalHistory::create([
            'kpi_unit_indikator_id' => $item->id,
            'user_id'               => auth()->id(),
            'action'                => 'input_realisasi',
            'from_status'           => $item->status_approval,
            'to_status'             => $item->status_approval,
            'catatan'               => "Penginputan realisasi {$quarter}: {$realisasi} {$item->satuan} (Capaian: {$capaian}%)",
        ]);

        return $this->sendSuccess("Realisasi periode {$quarter} berhasil disimpan! Capaian: {$capaian}% (Skor: {$skor})", $item);
    }

    public function batchSave(Request $request)
    {
        $items = $request->input('items', []);
        $quarter = $request->input('quarter', 'q3');

        $updatedCount = 0;
        foreach ($items as $data) {
            $id = $data['id'] ?? null;
            if (!$id) continue;

            $kpi = KpiUnitIndikator::find($id);
            if (!$kpi || $kpi->target_terkunci) continue;

            $realisasi = isset($data['realisasi']) && $data['realisasi'] !== '' ? (float)$data['realisasi'] : null;
            if ($realisasi === null) continue;

            $target = (float)$kpi->target_angka;
            $bobot = (float)$kpi->bobot;

            $capaian = ($target > 0) ? round(($realisasi / $target) * 100, 2) : 100.0;
            $skor = round(($capaian * $bobot) / 100, 2);

            if ($quarter === 'all') {
                $kpi->realisasi_angka = $realisasi;
                $kpi->capaian_persen = $capaian;
                $kpi->skor = $skor;
                $kpi->status_monev = ($capaian >= 100) ? 'Tercapai' : 'Terevaluasi';
            } else {
                $kpi->{'realisasi_' . $quarter} = $realisasi;
                $kpi->{'capaian_' . $quarter} = $capaian;
                $kpi->{'skor_' . $quarter} = $skor;
                $kpi->{'status_' . $quarter} = 'selesai';
                $kpi->realisasi_angka = $realisasi;
                $kpi->capaian_persen = $capaian;
                $kpi->skor = $skor;
            }

            $kpi->save();
            $updatedCount++;
        }

        return $this->sendSuccess("Berhasil memperbarui {$updatedCount} data realisasi KPI!");
    }

    /**
     * Memuat Rincian Kontributor KPI Pegawai (Modal Mockup Halaman 1 Screen 5)
     */
    public function getKontributor($id)
    {
        $unitIndikator = KpiUnitIndikator::with([
            'masterIndikator.perspektif',
            'unit',
            'kpiPegawaiIndikators.pegawai.unit',
        ])->findOrFail($id);

        $kontributor = $unitIndikator->kpiPegawaiIndikators->map(function ($kpi) {
            return [
                'id'              => $kpi->id,
                'pegawai_nama'    => optional($kpi->pegawai)->nama ?? 'Pegawai',
                'pegawai_nip'     => optional($kpi->pegawai)->nip ?? '-',
                'pegawai_posisi'  => optional($kpi->pegawai)->posisi ?? '-',
                'unit_nama'       => optional($kpi->pegawai->unit)->nama_unit ?? '-',
                'target_angka'    => $kpi->target_angka,
                'realisasi_angka' => $kpi->realisasi_angka,
                'capaian_persen'  => $kpi->capaian_persen,
                'satuan'          => $kpi->satuan,
                'file_bukti'      => $kpi->file_bukti,
                'status_approval' => $kpi->status_approval,
                'status_badge'    => $kpi->status_badge,
                'catatan_atasan'  => $kpi->catatan_atasan,
            ];
        });

        $konsolidasiAngka = $unitIndikator->realisasi_konsolidasi_pegawai;

        return $this->sendSuccess('Rincian kontributor KPI pegawai berhasil dimuat.', [
            'indikator'          => $unitIndikator,
            'kontributor'        => $kontributor,
            'total_kontributor'  => $kontributor->count(),
            'verified_count'     => $kontributor->whereIn('status_approval', ['verified', 'approved'])->count(),
            'konsolidasi_angka'  => $konsolidasiAngka,
        ]);
    }

    /**
     * Sinkronkan Realisasi Unit Otomatis dari Akumulasi Pegawai Terverifikasi
     */
    public function syncKonsolidasi($id)
    {
        $unitIndikator = KpiUnitIndikator::with(['kpiPegawaiIndikators', 'masterIndikator'])->findOrFail($id);

        $konsolidasiAngka = $unitIndikator->realisasi_konsolidasi_pegawai;
        $unitIndikator->realisasi_angka = $konsolidasiAngka;
        $unitIndikator->realisasi_label = (string) $konsolidasiAngka;
        $unitIndikator->hitungCapaianDanSkor();
        $unitIndikator->save();

        return $this->sendSuccess('Realisasi unit berhasil disinkronkan otomatis dari akumulasi capaian pegawai terverifikasi!', [
            'realisasi_angka' => $unitIndikator->realisasi_angka,
            'capaian_persen'  => $unitIndikator->capaian_persen,
            'skor'            => $unitIndikator->skor,
        ]);
    }
}
