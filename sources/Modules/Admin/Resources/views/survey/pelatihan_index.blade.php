@extends('system::template.admin.header')

@section('title', $title)

@section('link_href')
<style>
    :root {
        --tsu-primary: #094b54;
        --tsu-primary-dark: #063339;
        --tsu-primary-light: #cce6e9;
        --tsu-teal-accent: #0ea5e9;
        --tsu-surface: #ffffff;
        --tsu-bg-subtle: #f8fafc;
        --tsu-border: #e2e8f0;
    }

    .survey-stat-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 1.15rem 1.25rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        display: flex;
        align-items: center;
        gap: 1rem;
        height: 100%;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .survey-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(0,0,0,0.06);
    }
    .survey-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }

    .survey-training-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 0.75rem;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
    }
    .survey-training-card:hover {
        border-color: #094b54;
        background: #f8fafc;
        transform: translateX(3px);
    }
    .survey-training-card.active {
        border-color: #094b54;
        background: #f0fdf4;
        box-shadow: 0 4px 12px rgba(9, 75, 84, 0.08);
    }
    .survey-training-card.active::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: #094b54;
        border-top-left-radius: 12px;
        border-bottom-left-radius: 12px;
    }

    .main-evaluasi-tabs .nav-link {
        border-radius: 30px;
        padding: 0.55rem 1.4rem;
        font-size: 0.9rem;
        font-weight: 700;
        color: #475569;
        background: #f1f5f9;
        margin-right: 0.5rem;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }
    .main-evaluasi-tabs .nav-link:hover {
        color: #094b54;
        background: #e2e8f0;
    }
    .main-evaluasi-tabs .nav-link.active {
        background: #094b54;
        color: #ffffff;
        border-color: #094b54;
        box-shadow: 0 4px 10px rgba(9, 75, 84, 0.15);
    }

    .survey-nav-pills .nav-link {
        border-radius: 20px;
        padding: 0.4rem 1rem;
        font-size: 0.85rem;
        font-weight: 600;
        color: #64748b;
        background: #f1f5f9;
        margin-right: 0.4rem;
        border: 1px solid transparent;
        transition: all 0.2s ease;
    }
    .survey-nav-pills .nav-link.active {
        background: #094b54;
        color: #ffffff;
    }

    .table-likert th {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        background: #f8fafc;
        color: #475569;
        vertical-align: middle;
        text-align: center;
        border-bottom: 2px solid #e2e8f0;
    }
    .table-likert td {
        vertical-align: middle;
        font-size: 0.88rem;
    }
    .likert-radio-wrap {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .likert-radio-wrap input[type="radio"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #094b54;
    }

    .dropzone-box {
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        padding: 1.5rem;
        text-align: center;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .dropzone-box:hover {
        border-color: #094b54;
        background: #f0fdf4;
    }

    .level-badge {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 0.25rem 0.6rem;
        border-radius: 6px;
    }
</style>
@endsection

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-1" style="font-size: 0.82rem;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.training.index') }}" class="text-muted">Training</a></li>
                        <li class="breadcrumb-item active text-dark font-weight-bold" aria-current="page">Evaluasi Pelatihan</li>
                    </ol>
                </nav>
                <h1 class="m-0 text-dark font-weight-bold" style="font-size: 1.5rem;">
                    <i class="fas fa-poll-h text-primary mr-2" style="color: #094b54 !important;"></i>Evaluasi Pelatihan
                </h1>
                <p class="text-muted small mb-0">Evaluasi terpadu 3 tingkat: <strong>Level 1 (Kepuasan Peserta)</strong>, <strong>Level 2 (Pembelajaran / Pre & Post Test)</strong>, dan <strong>Level 3 (Penerapan Pasca Pelatihan 30–90 Hari oleh Atasan)</strong>.</p>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3" style="border-radius: 10px;" role="alert">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-3" style="border-radius: 10px;" role="alert">
                <i class="fas fa-exclamation-triangle mr-2"></i>{{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <!-- DUAL TABS: MONEV EVALUASI 3 LEVEL vs SURVEI MANDIRI SAYA -->
        <ul class="nav main-evaluasi-tabs mb-4" id="evaluasiMainTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="tab-rekap-sdm" data-toggle="pill" href="#pane-rekap-sdm" role="tab" aria-controls="pane-rekap-sdm" aria-selected="true">
                    <i class="fas fa-layer-group mr-2"></i>Dashboard Monev Evaluasi 3 Tingkat (SDM & Pimpinan)
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-survei-mandiri" data-toggle="pill" href="#pane-survei-mandiri" role="tab" aria-controls="pane-survei-mandiri" aria-selected="false">
                    <i class="fas fa-user-check mr-2"></i>Evaluasi Kepuasan Mandiri Saya (Peserta)
                    @if($belumDisurvei > 0)
                        <span class="badge badge-warning text-dark ml-1 px-2">{{ $belumDisurvei }}</span>
                    @endif
                </a>
            </li>
        </ul>

        <div class="tab-content" id="evaluasiMainTabsContent">

            <!-- ======================================================== -->
            <!-- TAB 1: DASHBOARD MONEV EVALUASI 3 TINGKAT (SDM & PIMPINAN) -->
            <!-- ======================================================== -->
            <div class="tab-pane fade show active" id="pane-rekap-sdm" role="tabpanel" aria-labelledby="tab-rekap-sdm">

                <!-- Header Filter: Pilih Kegiatan Pelatihan -->
                <div class="card shadow-sm border-0 mb-4" style="border-radius: 14px;">
                    <div class="card-body p-3">
                        <form method="GET" action="{{ route('admin.survey.pelatihan.index') }}" class="row align-items-center g-3">
                            <div class="col-md-7 col-12 mb-2 mb-md-0">
                                <label class="small font-weight-bold text-muted mb-1 text-uppercase">
                                    <i class="fas fa-filter text-primary mr-1"></i>Pilih Kegiatan Pelatihan untuk Dimonitor:
                                </label>
                                <select name="training_id" class="form-control font-weight-bold" onchange="this.form.submit()" style="border-radius: 8px;">
                                    @forelse($allTrainings as $at)
                                        <option value="{{ $at->id }}" {{ $selectedTraining && $selectedTraining->id == $at->id ? 'selected' : '' }}>
                                            {{ $at->nama_training }} — {{ $at->tanggal_mulai ? $at->tanggal_mulai->format('d M Y') : '-' }} ({{ $at->pesertas->count() }} Peserta)
                                        </option>
                                    @empty
                                        <option value="">-- Belum ada agenda pelatihan --</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-md-5 col-12 text-md-right text-left">
                                @if($selectedTraining)
                                    <div class="d-inline-block text-left mr-2">
                                        <span class="badge badge-light border text-muted px-2 py-1">Penyelenggara: <strong>{{ $selectedTraining->penyelenggara }}</strong></span>
                                        @if($selectedTraining->trainingPlan)
                                            <span class="badge badge-info text-white px-2 py-1">Plan: {{ $selectedTraining->trainingPlan->nomor_program }}</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('admin.training.show', $selectedTraining->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 font-weight-bold shadow-sm" target="_blank">
                                        <i class="fas fa-external-link-alt mr-1"></i> Detail Pelatihan
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                @if($selectedTraining)
                    <!-- 3 Level Summary Cards -->
                    <div class="row mb-4">
                        <!-- Card Level 1 -->
                        <div class="col-lg-4 col-12 mb-3">
                            <div class="card shadow-sm border-0 h-100" style="border-radius: 14px; border-top: 4px solid #0284c7 !important;">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="badge bg-light text-primary font-weight-bold level-badge">LEVEL 1: REACTION</span>
                                        <span class="small font-weight-bold text-muted">{{ $level1Stats['terisi_survei'] }}/{{ $level1Stats['total_peserta'] }} Respon</span>
                                    </div>
                                    <h6 class="font-weight-bold text-dark mb-1">Kepuasan Peserta</h6>
                                    <div class="d-flex align-items-baseline my-2">
                                        <h2 class="font-weight-bold text-primary mb-0 mr-2" style="font-size: 2rem;">
                                            {{ number_format($level1Stats['avg_total'], 2) }}
                                        </h2>
                                        <span class="text-muted small">/ 5.00</span>
                                    </div>
                                    <div class="progress mb-2" style="height: 6px;">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $level1Stats['persen_terisi'] }}%;"></div>
                                    </div>
                                    <div class="row text-muted small mt-2">
                                        <div class="col-6">Materi: <strong>{{ number_format($level1Stats['avg_materi'], 1) }}</strong></div>
                                        <div class="col-6">Fasilitator: <strong>{{ number_format($level1Stats['avg_narasumber'], 1) }}</strong></div>
                                        <div class="col-6">Fasilitas: <strong>{{ number_format($level1Stats['avg_fasilitas'], 1) }}</strong></div>
                                        <div class="col-6">Relevansi: <strong>{{ number_format($level1Stats['avg_relevansi'], 1) }}</strong></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Level 2 -->
                        <div class="col-lg-4 col-12 mb-3">
                            <div class="card shadow-sm border-0 h-100" style="border-radius: 14px; border-top: 4px solid #0d9488 !important;">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="badge bg-light text-teal font-weight-bold level-badge" style="color: #0d9488;">LEVEL 2: LEARNING</span>
                                        <span class="small font-weight-bold text-muted">{{ $level2Stats['terisi_test'] }}/{{ $level2Stats['total_peserta'] }} Peserta</span>
                                    </div>
                                    <h6 class="font-weight-bold text-dark mb-1">Pembelajaran & Pre-Post Test</h6>
                                    <div class="d-flex align-items-baseline my-2">
                                        <h2 class="font-weight-bold text-teal mb-0 mr-2" style="color: #0d9488; font-size: 2rem;">
                                            {{ $level2Stats['avg_learning_gain'] >= 0 ? '+' : '' }}{{ number_format($level2Stats['avg_learning_gain'], 1) }}
                                        </h2>
                                        <span class="text-muted small">Poin Gain</span>
                                    </div>
                                    <div class="progress mb-2" style="height: 6px;">
                                        <div class="progress-bar bg-teal" role="progressbar" style="width: {{ $level2Stats['persen_terisi'] }}%; background-color: #0d9488;"></div>
                                    </div>
                                    <div class="row text-muted small mt-2">
                                        <div class="col-6">Rata-rata Pre-Test: <strong class="text-dark">{{ number_format($level2Stats['avg_pre_test'], 1) }}</strong></div>
                                        <div class="col-6">Rata-rata Post-Test: <strong class="text-success">{{ number_format($level2Stats['avg_post_test'], 1) }}</strong></div>
                                        <div class="col-12 mt-1">Status: <span class="badge badge-light border text-success font-weight-bold">{{ $level2Stats['persen_terisi'] }}% Peserta Teruji</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Level 3 -->
                        <div class="col-lg-4 col-12 mb-3">
                            <div class="card shadow-sm border-0 h-100" style="border-radius: 14px; border-top: 4px solid #8b5cf6 !important;">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="badge bg-light font-weight-bold level-badge" style="color: #8b5cf6;">LEVEL 3: BEHAVIOR</span>
                                        <span class="small font-weight-bold text-muted">{{ $level3Stats['terevaluasi_atasan'] }}/{{ $level3Stats['total_peserta'] }} Dinilai</span>
                                    </div>
                                    <h6 class="font-weight-bold text-dark mb-1">Penerapan 30–90 Hari (Atasan)</h6>
                                    <div class="d-flex align-items-baseline my-2">
                                        <h2 class="font-weight-bold mb-0 mr-2" style="color: #8b5cf6; font-size: 2rem;">
                                            {{ number_format($level3Stats['avg_skor_atasan'], 2) }}
                                        </h2>
                                        <span class="text-muted small">/ 5.00 Skor Atasan</span>
                                    </div>
                                    <div class="progress mb-2" style="height: 6px;">
                                        <div class="progress-bar" role="progressbar" style="width: {{ $level3Stats['persen_terevaluasi'] }}%; background-color: #8b5cf6;"></div>
                                    </div>
                                    <div class="row text-muted small mt-2">
                                        <div class="col-12 mb-1">
                                            <span class="badge badge-success px-2 py-0">Sangat: {{ $level3Stats['sangat_berdampak'] }}</span>
                                            <span class="badge badge-info px-2 py-0 ml-1">Cukup: {{ $level3Stats['cukup_berdampak'] }}</span>
                                            <span class="badge badge-warning text-dark px-2 py-0 ml-1">Kurang: {{ $level3Stats['kurang_berdampak'] }}</span>
                                        </div>
                                        <div class="col-12 mt-1">Dampak: <strong>Efektivitas di Tempat Kerja</strong></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Peserta Pelatihan & Matriks Evaluasi 3 Tingkat -->
                    <div class="card shadow-sm border-0" style="border-radius: 14px; overflow: hidden;">
                        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                            <h6 class="font-weight-bold mb-0 text-dark">
                                <i class="fas fa-user-graduate text-primary mr-2"></i>Matriks Evaluasi Peserta: {{ $selectedTraining->nama_training }}
                            </h6>
                            <span class="badge badge-light border text-muted px-2 py-1">Total: {{ $selectedTraining->pesertas->count() }} Peserta</span>
                        </div>
                        <div class="card-body p-0">
                            @if($selectedTraining->pesertas->isEmpty())
                                <div class="text-center py-5 text-muted">
                                    <i class="fas fa-users-slash fa-3x mb-3 text-muted" style="opacity: 0.5;"></i>
                                    <p class="font-weight-bold mb-1">Belum ada peserta yang didaftarkan pada pelatihan ini.</p>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped align-middle mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th style="width: 40px;" class="text-center">#</th>
                                                <th>Peserta (Dosen / Tendik)</th>
                                                <th>Unit Kerja</th>
                                                <th style="width: 170px;" class="text-center">Level 1: Kepuasan</th>
                                                <th style="width: 200px;" class="text-center">Level 2: Pembelajaran</th>
                                                <th style="width: 220px;" class="text-center">Level 3: Penerapan Atasan</th>
                                                <th style="width: 110px;" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($selectedTraining->pesertas as $idx => $p)
                                                <tr>
                                                    <td class="text-center align-middle font-weight-bold text-muted">{{ $idx + 1 }}</td>
                                                    <td class="align-middle">
                                                        <div class="font-weight-bold text-dark">{{ $p->karyawan->nama ?? 'Pegawai' }}</div>
                                                        <small class="text-muted">{{ $p->karyawan->nip_nik ?? '-' }}</small>
                                                    </td>
                                                    <td class="align-middle">
                                                        <span class="badge badge-light border text-dark font-weight-normal">
                                                            {{ $p->karyawan->unit->nama_unit ?? 'Unit Kerja' }}
                                                        </span>
                                                    </td>

                                                    <!-- Level 1: Kepuasan & Sertifikat -->
                                                    <td class="text-center align-middle">
                                                        @if($p->is_survey_filled)
                                                            <span class="badge badge-success px-2 py-1 shadow-sm">
                                                                <i class="fas fa-check-circle mr-1"></i> Terisi
                                                            </span>
                                                            @if($p->surveyResponse)
                                                                @php
                                                                    $avgSr = round(($p->surveyResponse->skor_materi + $p->surveyResponse->skor_narasumber + $p->surveyResponse->skor_fasilitas + $p->surveyResponse->skor_relevansi) / 4, 1);
                                                                @endphp
                                                                <div class="small font-weight-bold text-primary mt-1">Skor: {{ $avgSr }}/5.0</div>
                                                            @endif
                                                        @else
                                                            <span class="badge badge-light border text-warning px-2 py-1">
                                                                <i class="fas fa-clock mr-1"></i> Belum
                                                            </span>
                                                        @endif
                                                        @if($p->sertifikat_file)
                                                            <div class="mt-1">
                                                                <a href="{{ asset($p->sertifikat_file) }}" target="_blank" class="badge badge-light border text-primary" title="Lihat Sertifikat">
                                                                    <i class="fas fa-certificate text-warning mr-1"></i> Sertifikat
                                                                </a>
                                                            </div>
                                                        @endif
                                                    </td>

                                                    <!-- Level 2: Pembelajaran (Pre & Post Test) -->
                                                    <td class="text-center align-middle">
                                                        @if($p->nilai_post_test !== null)
                                                            <div class="d-flex align-items-center justify-content-center gap-1 font-weight-bold small">
                                                                <span class="text-muted">Pre: {{ number_format($p->nilai_pre_test ?? 0, 0) }}</span>
                                                                <span class="mx-1">→</span>
                                                                <span class="text-dark">Post: {{ number_format($p->nilai_post_test, 0) }}</span>
                                                            </div>
                                                            <span class="badge {{ ($p->learning_gain ?? 0) >= 0 ? 'badge-success' : 'badge-danger' }} px-2 py-0 mt-1">
                                                                Gain: {{ ($p->learning_gain ?? 0) >= 0 ? '+' : '' }}{{ number_format($p->learning_gain ?? 0, 1) }}
                                                            </span>
                                                        @else
                                                            <span class="badge badge-light border text-muted px-2 py-1">
                                                                <i class="fas fa-minus mr-1"></i> Belum Ada Tes
                                                            </span>
                                                        @endif
                                                        <div class="mt-1">
                                                            <button type="button" class="btn btn-xs btn-outline-teal rounded-pill px-2 py-0 btn-input-learning"
                                                                    style="font-size: 0.72rem; color: #0d9488; border-color: #0d9488;"
                                                                    data-id="{{ $p->id }}"
                                                                    data-nama="{{ $p->karyawan->nama ?? 'Pegawai' }}"
                                                                    data-pre="{{ $p->nilai_pre_test }}"
                                                                    data-post="{{ $p->nilai_post_test }}"
                                                                    data-catatan="{{ $p->catatan_pembelajaran }}">
                                                                <i class="fas fa-pencil-alt mr-1"></i> Input Nilai
                                                            </button>
                                                        </div>
                                                    </td>

                                                    <!-- Level 3: Evaluasi Penerapan oleh Atasan -->
                                                    <td class="text-center align-middle">
                                                        @if($p->evaluasiAtasan)
                                                            <div class="font-weight-bold text-dark small">
                                                                <i class="fas fa-user-tie text-muted mr-1"></i>{{ $p->evaluasiAtasan->nama_atasan }}
                                                            </div>
                                                            <div class="my-1">
                                                                {!! $p->evaluasiAtasan->dampak_badge !!}
                                                                <span class="badge badge-light border text-dark font-weight-bold">
                                                                    Skor: {{ number_format($p->evaluasiAtasan->rata_rata_skor, 1) }}/5
                                                                </span>
                                                            </div>
                                                            <small class="text-muted d-block" style="font-size: 0.72rem;">Periode: {{ $p->evaluasiAtasan->periode_evaluasi }}</small>
                                                        @else
                                                            <span class="badge badge-light border text-secondary px-2 py-1">
                                                                <i class="fas fa-clock mr-1"></i> Belum Dievaluasi
                                                            </span>
                                                        @endif
                                                        <div class="mt-1">
                                                            <button type="button" class="btn btn-xs btn-outline-purple rounded-pill px-2 py-0 btn-evaluasi-atasan"
                                                                    style="font-size: 0.72rem; color: #7c3aed; border-color: #7c3aed;"
                                                                    data-id="{{ $p->id }}"
                                                                    data-nama="{{ $p->karyawan->nama ?? 'Pegawai' }}"
                                                                    data-unit="{{ $p->karyawan->unit->nama_unit ?? 'Unit Kerja' }}">
                                                                <i class="fas fa-clipboard-check mr-1"></i> {{ $p->evaluasiAtasan ? 'Ubah Penilaian' : 'Isi Evaluasi Atasan' }}
                                                            </button>
                                                        </div>
                                                    </td>

                                                    <!-- Aksi -->
                                                    <td class="text-center align-middle text-nowrap">
                                                        <a href="{{ route('admin.training.show', $selectedTraining->id) }}" class="btn btn-xs btn-outline-primary rounded-circle" title="Buka Detail Pelatihan" style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="text-center py-5 bg-white rounded shadow-sm">
                        <i class="fas fa-chalkboard fa-3x text-muted mb-3" style="opacity: 0.4;"></i>
                        <h6 class="font-weight-bold text-dark">Belum Ada Agenda Pelatihan Tersedia</h6>
                        <p class="text-muted small">Silakan tambahkan kegiatan pelatihan terlebih dahulu di menu Kegiatan Pelatihan.</p>
                    </div>
                @endif

            </div>

            <!-- ======================================================== -->
            <!-- TAB 2: EVALUASI KEPUASAN MANDIRI SAYA (SPLIT LAYOUT PESERTA) -->
            <!-- ======================================================== -->
            <div class="tab-pane fade" id="pane-survei-mandiri" role="tabpanel" aria-labelledby="tab-survei-mandiri">

                {{-- 4 Stat Cards Top Bar Peserta --}}
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
                        <div class="survey-stat-card">
                            <div class="survey-stat-icon bg-light text-primary" style="color: #0284c7 !important;">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div>
                                <small class="text-muted text-uppercase font-weight-bold" style="font-size: 0.72rem;">Pelatihan Diikuti</small>
                                <h4 class="font-weight-bold mb-0 text-dark">{{ $totalPelatihan }}</h4>
                                <small class="text-muted">Total agenda pelatihan Anda</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
                        <div class="survey-stat-card">
                            <div class="survey-stat-icon" style="background: rgba(16, 185, 129, 0.12); color: #059669;">
                                <i class="fas fa-check-square"></i>
                            </div>
                            <div>
                                <small class="text-muted text-uppercase font-weight-bold" style="font-size: 0.72rem;">Telah Disurvei</small>
                                <h4 class="font-weight-bold mb-0 text-success">{{ $telahDisurvei }} <span class="small text-muted font-weight-normal" style="font-size: 0.9rem;">({{ $persenTelah }}%)</span></h4>
                                <small class="text-success font-weight-semibold">Feedback terekam</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
                        <div class="survey-stat-card">
                            <div class="survey-stat-icon" style="background: rgba(245, 158, 11, 0.12); color: #d97706;">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <small class="text-muted text-uppercase font-weight-bold" style="font-size: 0.72rem;">Belum Disurvei</small>
                                <h4 class="font-weight-bold mb-0 text-warning">{{ $belumDisurvei }} <span class="small text-muted font-weight-normal" style="font-size: 0.9rem;">({{ $persenBelum }}%)</span></h4>
                                <small class="text-warning font-weight-semibold">Menunggu feedback Anda</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
                        <div class="survey-stat-card">
                            <div class="survey-stat-icon bg-light text-secondary">
                                <i class="fas fa-award"></i>
                            </div>
                            <div>
                                <small class="text-muted text-uppercase font-weight-bold" style="font-size: 0.72rem;">Sertifikat Diunggah</small>
                                <h4 class="font-weight-bold mb-0 text-dark">{{ $pesertaList->whereNotNull('sertifikat_file')->count() }}</h4>
                                <small class="text-muted">Portofolio kompetensi</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2-Kolom Split Layout Peserta --}}
                <div class="row">
                    {{-- KOLOM KIRI: Daftar Pelatihan Saya --}}
                    <div class="col-lg-5 mb-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                            <div class="card-header bg-white py-3 border-bottom">
                                <h6 class="font-weight-bold mb-3 text-dark d-flex align-items-center">
                                    <i class="fas fa-list-ul mr-2" style="color: #094b54;"></i> Pelatihan Yang Saya Ikuti
                                </h6>
                                <ul class="nav survey-nav-pills" id="statusFilterPills">
                                    <li class="nav-item">
                                        <a class="nav-link active" href="#" data-filter="all">Semua ({{ $totalPelatihan }})</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#" data-filter="unfilled">Belum ({{ $belumDisurvei }})</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#" data-filter="filled">Selesai ({{ $telahDisurvei }})</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body p-3" style="max-height: 600px; overflow-y: auto;">
                                @forelse($pesertaList as $p)
                                    @php
                                        $isSelected = $selectedPeserta && $selectedPeserta->id === $p->id;
                                        $isFilled = $p->is_survey_filled;
                                    @endphp
                                    <div class="survey-training-card {{ $isSelected ? 'active' : '' }} training-item"
                                         data-status="{{ $isFilled ? 'filled' : 'unfilled' }}"
                                         onclick="window.location.href='{{ route('admin.survey.pelatihan.index', ['selected_id' => $p->id]) }}#pane-survei-mandiri'">
                                        <div class="d-flex align-items-start justify-content-between mb-2">
                                            <span class="badge {{ $p->training->penyelenggara == 'Internal TSU' ? 'badge-primary' : 'badge-info' }} px-2 py-1 font-weight-normal" style="font-size: 0.72rem;">
                                                {{ $p->training->penyelenggara ?? 'Internal TSU' }}
                                            </span>
                                            @if($isFilled)
                                                <span class="badge badge-success px-2 py-1" style="font-size: 0.72rem;">
                                                    <i class="fas fa-check-circle mr-1"></i> Selesai
                                                </span>
                                            @else
                                                <span class="badge badge-warning text-dark px-2 py-1" style="font-size: 0.72rem;">
                                                    <i class="fas fa-clock mr-1"></i> Perlu Diisi
                                                </span>
                                            @endif
                                        </div>
                                        <h6 class="font-weight-bold text-dark mb-1" style="font-size: 0.95rem;">
                                            {{ $p->training->nama_training ?? 'Nama Pelatihan' }}
                                        </h6>
                                        <p class="text-muted small mb-2 text-truncate" style="max-width: 100%;">
                                            {{ $p->training->deskripsi ?? 'Pengembangan kompetensi dosen & tendik TSU.' }}
                                        </p>
                                        <div class="d-flex align-items-center justify-content-between text-muted small" style="font-size: 0.78rem;">
                                            <span>
                                                <i class="far fa-calendar-alt mr-1"></i>
                                                {{ $p->training->tanggal_mulai ? $p->training->tanggal_mulai->format('d M Y') : '-' }}
                                            </span>
                                            <span>
                                                <i class="fas fa-user-check mr-1 text-success"></i> Hadir
                                            </span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-5 text-muted">
                                        <i class="fas fa-clipboard-list fa-3x mb-3 text-muted" style="opacity: 0.4;"></i>
                                        <p class="font-weight-bold mb-1">Belum ada riwayat pelatihan untuk akun Anda.</p>
                                        <small>Pelatihan yang Anda ikuti akan muncul di sini setelah didaftarkan oleh SDM.</small>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- KOLOM KANAN: Detail & Form Survei Kepuasan --}}
                    <div class="col-lg-7 mb-4">
                        @if($selectedPeserta)
                            <div class="card border-0 shadow-sm" style="border-radius: 14px;">
                                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="badge badge-light border text-primary font-weight-bold mb-1" style="font-size: 0.75rem;">
                                            EVALUASI LEVEL 1: KEPUASAN & SERTIFIKAT
                                        </span>
                                        <h5 class="font-weight-bold text-dark mb-0">{{ $selectedPeserta->training->nama_training }}</h5>
                                    </div>
                                </div>
                                <div class="card-body p-4">
                                    @if($selectedPeserta->is_survey_filled)
                                        <div class="alert alert-success border-0 d-flex align-items-center mb-4" style="border-radius: 10px;">
                                            <i class="fas fa-check-circle fa-2x mr-3"></i>
                                            <div>
                                                <strong>Terima kasih! Anda telah mengisi survei kepuasan pelatihan ini.</strong>
                                                <div class="small text-muted">Terekam pada: {{ $selectedPeserta->survey_filled_at ? $selectedPeserta->survey_filled_at->format('d F Y, H:i') : '-' }} WIB</div>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Form Survei Kepuasan -->
                                    <form action="{{ route('admin.survey.pelatihan.submit', $selectedPeserta->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <h6 class="font-weight-bold text-dark mb-3">
                                            <i class="fas fa-star text-warning mr-1"></i> Penilaian Aspek Pelatihan
                                        </h6>
                                        <div class="table-responsive mb-4">
                                            <table class="table table-bordered table-likert mb-0">
                                                <thead>
                                                    <tr>
                                                        <th style="text-align: left;">Aspek Evaluasi</th>
                                                        <th style="width: 60px;">1<br><small>Sangat Kurang</small></th>
                                                        <th style="width: 60px;">2<br><small>Kurang</small></th>
                                                        <th style="width: 60px;">3<br><small>Cukup</small></th>
                                                        <th style="width: 60px;">4<br><small>Baik</small></th>
                                                        <th style="width: 60px;">5<br><small>Sangat Baik</small></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $resp = $selectedPeserta->surveyResponse;
                                                    @endphp
                                                    <tr>
                                                        <td><strong>Kualitas Materi Pelatihan</strong><br><small class="text-muted">Kelengkapan, kebaruan, dan kejelasan materi</small></td>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <td class="text-center">
                                                                <input type="radio" name="skor_materi" value="{{ $i }}" {{ ($resp->skor_materi ?? 5) == $i ? 'checked' : '' }} required>
                                                            </td>
                                                        @endfor
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Kompetensi Narasumber / Pemateri</strong><br><small class="text-muted">Penguasaan materi, metode penyampaian, interaksi</small></td>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <td class="text-center">
                                                                <input type="radio" name="skor_narasumber" value="{{ $i }}" {{ ($resp->skor_narasumber ?? 5) == $i ? 'checked' : '' }} required>
                                                            </td>
                                                        @endfor
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Sarana, Prasarana & Fasilitas</strong><br><small class="text-muted">Ruangan / platform daring, konsumsi, kelancaran teknis</small></td>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <td class="text-center">
                                                                <input type="radio" name="skor_fasilitas" value="{{ $i }}" {{ ($resp->skor_fasilitas ?? 5) == $i ? 'checked' : '' }} required>
                                                            </td>
                                                        @endfor
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Relevansi Terhadap Tugas Kerja</strong><br><small class="text-muted">Kesesuaian dengan kebutuhan tugas dosen / tendik</small></td>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <td class="text-center">
                                                                <input type="radio" name="skor_relevansi" value="{{ $i }}" {{ ($resp->skor_relevansi ?? 5) == $i ? 'checked' : '' }} required>
                                                            </td>
                                                        @endfor
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="font-weight-bold text-dark">Saran, Masukan & Manfaat Pelatihan</label>
                                            <textarea name="saran_masukan" class="form-control" rows="3" placeholder="Tuliskan masukan konstruktif atau manfaat yang Anda peroleh...">{{ $resp->feedback_manfaat ?? '' }}</textarea>
                                        </div>

                                        <div class="form-group mb-4">
                                            <label class="font-weight-bold text-dark">Unggah Berkas Sertifikat (PDF / JPG / PNG)</label>
                                            @if($selectedPeserta->sertifikat_file)
                                                <div class="mb-2">
                                                    <a href="{{ asset($selectedPeserta->sertifikat_file) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                        <i class="fas fa-file-pdf mr-1 text-danger"></i> Lihat Sertifikat Saat Ini
                                                    </a>
                                                </div>
                                            @endif
                                            <input type="file" name="bukti_file" class="form-control-file border p-2 rounded bg-light" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                            <small class="text-muted">Maksimal ukuran file: 5 MB.</small>
                                        </div>

                                        <div class="text-right">
                                            <button type="submit" name="action_type" value="submit" class="btn btn-primary rounded-pill px-4 font-weight-bold shadow-sm">
                                                <i class="fas fa-paper-plane mr-1"></i> Simpan & Kirim Evaluasi
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 14px;">
                                <div class="card-body">
                                    <i class="fas fa-mouse-pointer fa-3x text-muted mb-3" style="opacity: 0.3;"></i>
                                    <h6 class="font-weight-bold text-dark">Pilih Pelatihan di Panel Kiri</h6>
                                    <p class="text-muted small">Pilih salah satu agenda pelatihan yang Anda ikuti untuk melihat rincian atau mengisi formulir kepuasan.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>

<!-- ======================================================== -->
<!-- MODAL LEVEL 2: INPUT SKOR PEMBELAJARAN (PRE & POST TEST)   -->
<!-- ======================================================== -->
<div class="modal fade" id="modalInputLearning" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <div class="modal-header bg-teal text-white" style="background-color: #0d9488;">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-graduation-cap mr-2"></i>Evaluasi Level 2: Pembelajaran (Pre & Post Test)
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formInputLearning" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-light border small mb-3">
                        Peserta: <strong id="learningPesertaNama" class="text-dark">-</strong>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Nilai Pre-Test (0 - 100)</label>
                            <input type="number" step="0.01" name="nilai_pre_test" id="input_nilai_pre_test" class="form-control" placeholder="e.g. 60.00" min="0" max="100">
                            <small class="text-muted">Skor pemahaman sebelum pelatihan.</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Nilai Post-Test (0 - 100)</label>
                            <input type="number" step="0.01" name="nilai_post_test" id="input_nilai_post_test" class="form-control" placeholder="e.g. 85.00" min="0" max="100">
                            <small class="text-muted">Skor pemahaman sesudah pelatihan.</small>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="p-2 rounded bg-light border d-flex align-items-center justify-content-between">
                                <span class="small font-weight-bold text-muted">Estimasi Peningkatan (Gain):</span>
                                <span id="labelLearningGain" class="font-weight-bold text-teal" style="color: #0d9488;">- Poin</span>
                            </div>
                        </div>
                        <div class="col-12 mb-0">
                            <label class="form-label font-weight-bold">Catatan Penguasaan Materi / Ketercapaian</label>
                            <textarea name="catatan_pembelajaran" id="input_catatan_pembelajaran" class="form-control" rows="2" placeholder="Catatan evaluasi pemahaman kompetensi peserta..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 font-weight-bold shadow-sm" style="background-color: #0d9488; border-color: #0d9488;">
                        <i class="fas fa-save mr-1"></i> Simpan Nilai Pembelajaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL LEVEL 3: EVALUASI PENERAPAN 30-90 HARI OLEH ATASAN  -->
<!-- ======================================================== -->
<div class="modal fade" id="modalEvaluasiAtasan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <div class="modal-header bg-purple text-white" style="background-color: #7c3aed;">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-user-tie mr-2"></i>Evaluasi Level 3: Penerapan Kerja 30–90 Hari (Atasan Langsung)
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formEvaluasiAtasan" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-light border small mb-3">
                        Pegawai yang Dinilai: <strong id="atasanPesertaNama" class="text-dark">-</strong> (<span id="atasanPesertaUnit">-</span>)
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6 mb-2">
                            <label class="form-label font-weight-bold">Nama Atasan Penilai <span class="text-danger">*</span></label>
                            <input type="text" name="nama_atasan" id="atasan_nama_atasan" class="form-control" placeholder="Nama Lengkap Atasan Langsung" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label font-weight-bold">Jabatan Atasan Penilai</label>
                            <input type="text" name="jabatan_atasan" id="atasan_jabatan_atasan" class="form-control" placeholder="Contoh: Dekan, Kaprodi, Kepala Biro...">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label font-weight-bold">Periode Evaluasi <span class="text-danger">*</span></label>
                            <select name="periode_evaluasi" id="atasan_periode_evaluasi" class="form-control" required>
                                <option value="30 Hari">30 Hari Pasca Pelatihan (Bulan ke-1)</option>
                                <option value="60 Hari">60 Hari Pasca Pelatihan (Bulan ke-2)</option>
                                <option value="90 Hari">90 Hari Pasca Pelatihan (Bulan ke-3)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label font-weight-bold">Tanggal Evaluasi <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_evaluasi" id="atasan_tanggal_evaluasi" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                    <!-- 4 Indikator Penilaian Likert -->
                    <h6 class="font-weight-bold text-dark mb-2">
                        <i class="fas fa-tasks text-purple mr-1" style="color: #7c3aed;"></i> Indikator Penilaian Penerapan di Tempat Kerja (Skala 1 s/d 5)
                    </h6>
                    <div class="table-responsive mb-3">
                        <table class="table table-bordered table-likert mb-0">
                            <thead>
                                <tr>
                                    <th style="text-align: left;">Indikator Perilaku & Kinerja</th>
                                    <th style="width: 55px;">1<br><small>Sgt Kurang</small></th>
                                    <th style="width: 55px;">2<br><small>Kurang</small></th>
                                    <th style="width: 55px;">3<br><small>Cukup</small></th>
                                    <th style="width: 55px;">4<br><small>Baik</small></th>
                                    <th style="width: 55px;">5<br><small>Sgt Baik</small></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>1. Penerapan Materi dalam Tugas Kerja Rutin</strong><br><small class="text-muted">Pegawai mengimplementasikan pengetahuan/keterampilan yang didapat ke dalam SOP pekerjaan.</small></td>
                                    @for($i = 1; $i <= 5; $i++)
                                        <td class="text-center">
                                            <input type="radio" name="skor_penerapan_materi" value="{{ $i }}" class="radio-atasan-likert" {{ $i == 5 ? 'checked' : '' }} required>
                                        </td>
                                    @endfor
                                </tr>
                                <tr>
                                    <td><strong>2. Peningkatan Produktivitas & Kualitas Kerja</strong><br><small class="text-muted">Terdapat perbaikan nyata pada kecepatan, akurasi, dan kualitas luaran kerja unit.</small></td>
                                    @for($i = 1; $i <= 5; $i++)
                                        <td class="text-center">
                                            <input type="radio" name="skor_peningkatan_kinerja" value="{{ $i }}" class="radio-atasan-likert" {{ $i == 5 ? 'checked' : '' }} required>
                                        </td>
                                    @endfor
                                </tr>
                                <tr>
                                    <td><strong>3. Inisiatif Penyelesaian Masalah Baru</strong><br><small class="text-muted">Mampu menyelesaikan tantangan kerja baru secara mandiri tanpa banyak instruksi berulang.</small></td>
                                    @for($i = 1; $i <= 5; $i++)
                                        <td class="text-center">
                                            <input type="radio" name="skor_inisiatif_solusi" value="{{ $i }}" class="radio-atasan-likert" {{ $i == 5 ? 'checked' : '' }} required>
                                        </td>
                                    @endfor
                                </tr>
                                <tr>
                                    <td><strong>4. Berbagi Pengetahuan (Knowledge Sharing)</strong><br><small class="text-muted">Aktif mendiseminasikan atau membagikan ilmu pelatihan kepada rekan kerja di satu unit.</small></td>
                                    @for($i = 1; $i <= 5; $i++)
                                        <td class="text-center">
                                            <input type="radio" name="skor_berbagi_pengetahuan" value="{{ $i }}" class="radio-atasan-likert" {{ $i == 5 ? 'checked' : '' }} required>
                                        </td>
                                    @endfor
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Kategori Dampak Pelatihan <span class="text-danger">*</span></label>
                            <select name="kategori_dampak" id="atasan_kategori_dampak" class="form-control" required>
                                <option value="Sangat Berdampak" selected>Sangat Berdampak (Peningkatan signifikan)</option>
                                <option value="Cukup Berdampak">Cukup Berdampak (Ada perbaikan wajar)</option>
                                <option value="Kurang Berdampak">Kurang Berdampak (Belum terlihat perubahan nyata)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Catatan Evaluasi Atasan</label>
                            <input type="text" name="catatan_atasan" id="atasan_catatan_atasan" class="form-control" placeholder="Catatan perilaku atau kinerja di unit...">
                        </div>
                        <div class="col-12 mb-0">
                            <label class="form-label font-weight-bold">Rekomendasi Tindak Lanjut Atasan</label>
                            <textarea name="rekomendasi_tindak_lanjut" id="atasan_rekomendasi_tindak_lanjut" class="form-control" rows="2" placeholder="Contoh: Diberikan penugasan proyek lebih luas, diusulkan ke level sertifikasi lanjutan..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 font-weight-bold shadow-sm" style="background-color: #7c3aed; border-color: #7c3aed;">
                        <i class="fas fa-check mr-1"></i> Simpan Penilaian Atasan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
@parent
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Tab preservation: check if hash is #pane-survei-mandiri
        if (window.location.hash === '#pane-survei-mandiri') {
            $('#evaluasiMainTabs a[href="#pane-survei-mandiri"]').tab('show');
        }

        // Live calculation on Learning Score Modal
        const preInput = document.getElementById('input_nilai_pre_test');
        const postInput = document.getElementById('input_nilai_post_test');
        const labelGain = document.getElementById('labelLearningGain');

        function calcGain() {
            if (preInput && postInput && labelGain) {
                const pre = parseFloat(preInput.value);
                const post = parseFloat(postInput.value);
                if (!isNaN(pre) && !isNaN(post)) {
                    const diff = (post - pre).toFixed(1);
                    labelGain.textContent = (diff >= 0 ? '+' : '') + diff + ' Poin';
                    labelGain.className = diff >= 0 ? 'font-weight-bold text-success' : 'font-weight-bold text-danger';
                } else {
                    labelGain.textContent = '- Poin';
                    labelGain.className = 'font-weight-bold text-teal';
                }
            }
        }

        if (preInput && postInput) {
            preInput.addEventListener('input', calcGain);
            postInput.addEventListener('input', calcGain);
        }

        // Trigger Modal Input Learning Score
        const btnLearnings = document.querySelectorAll('.btn-input-learning');
        btnLearnings.forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                const pre = this.getAttribute('data-pre');
                const post = this.getAttribute('data-post');
                const catatan = this.getAttribute('data-catatan');

                document.getElementById('learningPesertaNama').textContent = nama || '-';
                document.getElementById('input_nilai_pre_test').value = pre || '';
                document.getElementById('input_nilai_post_test').value = post || '';
                document.getElementById('input_catatan_pembelajaran').value = catatan || '';

                calcGain();

                const form = document.getElementById('formInputLearning');
                form.action = "{{ url('admin/evaluation-survey/pelatihan/peserta') }}/" + id + "/learning-score";

                $('#modalInputLearning').modal('show');
            });
        });

        // Trigger Modal Evaluasi Atasan
        const btnAtasans = document.querySelectorAll('.btn-evaluasi-atasan');
        btnAtasans.forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                const unit = this.getAttribute('data-unit');

                document.getElementById('atasanPesertaNama').textContent = nama || '-';
                document.getElementById('atasanPesertaUnit').textContent = unit || '-';

                const form = document.getElementById('formEvaluasiAtasan');
                form.action = "{{ url('admin/evaluation-survey/pelatihan/peserta') }}/" + id + "/evaluasi-atasan";

                // Fetch existing evaluasi atasan if already saved
                const getUrl = "{{ url('admin/evaluation-survey/pelatihan/peserta') }}/" + id + "/evaluasi-atasan";
                fetch(getUrl)
                    .then(res => res.json())
                    .then(res => {
                        if (res.status === 'success' && res.data && res.data.evaluasi_atasan) {
                            const d = res.data.evaluasi_atasan;
                            document.getElementById('atasan_nama_atasan').value = d.nama_atasan || '';
                            document.getElementById('atasan_jabatan_atasan').value = d.jabatan_atasan || '';
                            document.getElementById('atasan_periode_evaluasi').value = d.periode_evaluasi || '30 Hari';
                            document.getElementById('atasan_tanggal_evaluasi').value = d.tanggal_evaluasi || "{{ date('Y-m-d') }}";
                            document.getElementById('atasan_kategori_dampak').value = d.kategori_dampak || 'Sangat Berdampak';
                            document.getElementById('atasan_catatan_atasan').value = d.catatan_atasan || '';
                            document.getElementById('atasan_rekomendasi_tindak_lanjut').value = d.rekomendasi_tindak_lanjut || '';

                            // set radio likert
                            const radios1 = document.querySelectorAll('input[name="skor_penerapan_materi"]');
                            radios1.forEach(r => { if (r.value == d.skor_penerapan_materi) r.checked = true; });

                            const radios2 = document.querySelectorAll('input[name="skor_peningkatan_kinerja"]');
                            radios2.forEach(r => { if (r.value == d.skor_peningkatan_kinerja) r.checked = true; });

                            const radios3 = document.querySelectorAll('input[name="skor_inisiatif_solusi"]');
                            radios3.forEach(r => { if (r.value == d.skor_inisiatif_solusi) r.checked = true; });

                            const radios4 = document.querySelectorAll('input[name="skor_berbagi_pengetahuan"]');
                            radios4.forEach(r => { if (r.value == d.skor_berbagi_pengetahuan) r.checked = true; });
                        }
                    })
                    .catch(err => console.log('No prior evaluation', err));

                $('#modalEvaluasiAtasan').modal('show');
            });
        });

        // Filter pills di tab mandiri (all / filled / unfilled)
        const filterPills = document.querySelectorAll('#statusFilterPills .nav-link');
        filterPills.forEach(function(pill) {
            pill.addEventListener('click', function(e) {
                e.preventDefault();
                filterPills.forEach(p => p.classList.remove('active'));
                this.classList.add('active');

                const filter = this.getAttribute('data-filter');
                const items = document.querySelectorAll('.training-item');
                items.forEach(function(item) {
                    if (filter === 'all' || item.getAttribute('data-status') === filter) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    });
</script>
@endsection
