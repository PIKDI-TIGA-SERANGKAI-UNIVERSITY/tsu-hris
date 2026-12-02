@extends('system::template.admin.header')

@section('title', 'Perencanaan KPI & Balanced Scorecard')

@section('link_href')
    <link rel="stylesheet" href="{{ asset('assets/adminlte/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/adminlte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <style>
        :root {
            --tsu-primary: #094b54;
            --tsu-primary-dark: #063339;
            --tsu-primary-light: #cce6e9;
            --tsu-teal-accent: #0ea5e9;
            --tsu-surface: #ffffff;
            --tsu-bg-subtle: #f8fafc;
            --tsu-border: #e2e8f0;
            --tsu-text-main: #0f172a;
            --tsu-text-muted: #64748b;
        }

        /* 4 Stat Cards Grid */
        .tsu-kpi-stat-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        @media (max-width: 992px) {
            .tsu-kpi-stat-grid-4 {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 576px) {
            .tsu-kpi-stat-grid-4 {
                grid-template-columns: 1fr;
            }
        }

        .tsu-kpi-stat-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 1.15rem 1.25rem;
            border: 1px solid var(--tsu-border);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            position: relative;
            overflow: hidden;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .tsu-kpi-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.07);
        }

        .tsu-kpi-stat-card__icon-box {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            margin-bottom: 0.65rem;
        }

        .tsu-kpi-stat-card__val {
            font-size: 1.6rem;
            font-weight: 800;
            line-height: 1.15;
            color: var(--tsu-text-main);
            margin-bottom: 0.2rem;
        }

        .tsu-kpi-stat-card__label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--tsu-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .c-plan-1 .tsu-kpi-stat-card__icon-box { background: rgba(9, 75, 84, 0.1); color: #094b54; }
        .c-plan-2 .tsu-kpi-stat-card__icon-box { background: rgba(16, 185, 129, 0.1); color: #10b981; }
        .c-plan-3 .tsu-kpi-stat-card__icon-box { background: rgba(2, 132, 199, 0.1); color: #0284c7; }
        .c-plan-4 .tsu-kpi-stat-card__icon-box { background: rgba(99, 102, 241, 0.1); color: #6366f1; }

        /* BSC Distribution Stack Bar */
        .bsc-stack-card {
            background: #ffffff;
            border-radius: 10px;
            border: 1px solid var(--tsu-border);
            padding: 1rem 1.25rem;
            margin-bottom: 1.25rem;
        }

        .progress-stacked-bsc {
            height: 12px;
            border-radius: 6px;
            overflow: hidden;
            background-color: #e2e8f0;
            display: flex;
        }

        /* Nav Tabs Modern Style */
        .tsu-custom-tabs .nav-link {
            border: none;
            color: #64748b;
            font-weight: 600;
            padding: 0.75rem 1.25rem;
            border-radius: 8px 8px 0 0;
            transition: all 0.2s;
        }

        .tsu-custom-tabs .nav-link.active {
            color: var(--tsu-primary);
            background: #ffffff;
            border-bottom: 3px solid var(--tsu-primary);
            font-weight: 700;
        }

        .tsu-kpi-table th {
            background-color: #f8fafc;
            color: #475569;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-top: none !important;
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 0.8rem;
        }

        .tsu-kpi-table td {
            font-size: 0.82rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            padding: 0.8rem;
        }

        /* Stepper Modal Wizard (Mockup Image 4) */
        .wizard-steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin-bottom: 2rem;
        }
        .wizard-steps::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 10%;
            right: 10%;
            height: 3px;
            background: #e2e8f0;
            z-index: 1;
        }
        .wizard-step-item {
            position: relative;
            z-index: 2;
            text-align: center;
            flex: 1;
        }
        .wizard-step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f1f5f9;
            color: #64748b;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
            border: 3px solid #ffffff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        .wizard-step-item.active .wizard-step-circle {
            background: var(--tsu-primary);
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(9, 75, 84, 0.35);
        }
        .wizard-step-item.completed .wizard-step-circle {
            background: #10b981;
            color: #ffffff;
        }
        .wizard-step-title {
            font-size: 0.78rem;
            font-weight: 600;
            color: #64748b;
        }
        .wizard-step-item.active .wizard-step-title {
            color: var(--tsu-primary);
            font-weight: 700;
        }
    </style>
@endsection

@section('content')
<div class="content-header p-0 mb-3">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 font-weight-bold" style="color: var(--tsu-primary); font-size: 1.45rem;">
                    <i class="fas fa-tasks mr-2"></i>Perencanaan KPI
                </h1>
                <small class="text-muted">Penyusunan target tahunan, sasaran strategis, dan cascading indikator</small>
            </div>
            <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
                <button type="button" class="btn btn-sm btn-outline-secondary mr-1" onclick="window.location.reload();" style="border-radius: 6px;">
                    <i class="fas fa-sync-alt mr-1"></i> Refresh
                </button>
                <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#wizardPerencanaanModal" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary); border-radius: 6px; font-weight: 600;">
                    <i class="fas fa-plus-circle mr-1"></i> Susun Rencana Baru
                </button>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <!-- Filter Bar -->
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('admin.kpi.perencanaan.index') }}" id="filterPerencanaanForm" class="row align-items-center">
                    <div class="col-lg-2 col-md-4 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-calendar-alt mr-1"></i> Tahun</label>
                        <select name="periode_id" class="form-control form-control-sm select2" onchange="document.getElementById('filterPerencanaanForm').submit();">
                            @foreach($periodes as $p)
                                <option value="{{ $p->id }}" {{ $currentPeriode && $currentPeriode->id == $p->id ? 'selected' : '' }}>
                                    Tahun {{ $p->tahun }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-layer-group mr-1"></i> Level KPI</label>
                        <select name="level_kpi" class="form-control form-control-sm select2" onchange="document.getElementById('filterPerencanaanForm').submit();">
                            <option value="all" {{ $selectedLevel == 'all' || !$selectedLevel ? 'selected' : '' }}>Semua Level</option>
                            <option value="rektor" {{ $selectedLevel == 'rektor' ? 'selected' : '' }}>Level Rektor</option>
                            <option value="unit" {{ $selectedLevel == 'unit' ? 'selected' : '' }}>Level Unit Kerja</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-chart-pie mr-1"></i> Perspektif BSC</label>
                        <select name="perspektif_id" class="form-control form-control-sm select2" onchange="document.getElementById('filterPerencanaanForm').submit();">
                            <option value="all" {{ $selectedPerspektifId == 'all' || !$selectedPerspektifId ? 'selected' : '' }}>Semua Perspektif</option>
                            @foreach($perspektifs as $persp)
                                <option value="{{ $persp->id }}" {{ $selectedPerspektifId == $persp->id ? 'selected' : '' }}>
                                    {{ $persp->kode }} - {{ $persp->nama_perspektif }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-building mr-1"></i> Unit Kerja</label>
                        <select name="unit_id" class="form-control form-control-sm select2" onchange="document.getElementById('filterPerencanaanForm').submit();">
                            <option value="all" {{ $selectedUnitId == 'all' || !$selectedUnitId ? 'selected' : '' }}>Semua Unit Kerja</option>
                            @foreach($units as $u)
                                <option value="{{ $u->id }}" {{ $selectedUnitId == $u->id ? 'selected' : '' }}>
                                    {{ $u->nama_unit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6 text-lg-right align-self-end">
                        <a href="{{ route('admin.kpi.perencanaan.index') }}" class="btn btn-sm btn-light border btn-block" style="border-radius: 6px;">
                            <i class="fas fa-undo mr-1 text-muted"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- 4 Stat Cards Perencanaan (Mockup Image 3) -->
        <div class="tsu-kpi-stat-grid-4">
            <!-- 1. Total Indikator -->
            <div class="tsu-kpi-stat-card c-plan-1">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <span class="badge badge-light border text-muted" style="font-size: 0.72rem;">Tahun {{ optional($currentPeriode)->tahun ?? '2026' }}</span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val">{{ $totalIndikator }}</div>
                    <div class="tsu-kpi-stat-card__label">Total Rencana Indikator</div>
                </div>
            </div>

            <!-- 2. Total Bobot Terdistribusi -->
            <div class="tsu-kpi-stat-card c-plan-2">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-weight-hanging"></i>
                    </div>
                    <span class="badge {{ $totalBobot >= 100 ? 'badge-success' : 'badge-warning text-dark' }}" style="font-size: 0.72rem;">
                        {{ $totalBobot >= 100 ? 'Valid 100%' : 'Sisa ' . (100 - $totalBobot) . '%' }}
                    </span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val" style="color: #059669;">{{ $totalBobot }}%</div>
                    <div class="tsu-kpi-stat-card__label">Total Bobot Terdistribusi</div>
                </div>
            </div>

            <!-- 3. KPI Level Rektor -->
            <div class="tsu-kpi-stat-card c-plan-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-university"></i>
                    </div>
                    <span class="badge badge-info" style="font-size: 0.72rem;">Universitas</span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val" style="color: #0284c7;">{{ $totalRektor }}</div>
                    <div class="tsu-kpi-stat-card__label">KPI Level Rektor</div>
                </div>
            </div>

            <!-- 4. KPI Level Unit Kerja -->
            <div class="tsu-kpi-stat-card c-plan-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-sitemap"></i>
                    </div>
                    <span class="badge badge-primary" style="font-size: 0.72rem;">Cascaded</span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val" style="color: #4f46e5;">{{ $totalUnit }}</div>
                    <div class="tsu-kpi-stat-card__label">KPI Level Unit Kerja</div>
                </div>
            </div>
        </div>

        <!-- BSC Distribution Progress Stack Bar (Mockup Image 3) -->
        <div class="bsc-stack-card shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="font-weight-bold small text-dark">
                    <i class="fas fa-chart-pie mr-1 text-primary"></i> Distribusi Bobot per Perspektif Balanced Scorecard
                </span>
                <small class="text-muted">Target Alokasi: 100%</small>
            </div>
            <div class="progress-stacked-bsc mb-2">
                @foreach($bscDistribution as $b)
                    <div class="progress-bar" role="progressbar" style="width: {{ $b['pct'] }}%; background-color: {{ $b['color'] }};" 
                         title="{{ $b['label'] }}: {{ $b['bobot'] }}%"></div>
                @endforeach
            </div>
            <div class="d-flex flex-wrap" style="gap: 12px;">
                @foreach($bscDistribution as $b)
                    <div class="small d-flex align-items-center">
                        <span class="mr-1" style="width: 8px; height: 8px; border-radius: 50%; background-color: {{ $b['color'] }}; display: inline-block;"></span>
                        <span class="text-muted">{{ $b['label'] }}:</span> 
                        <strong class="ml-1 text-dark">{{ $b['bobot'] }}%</strong>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Main Card with Tabs & Table (Mockup Image 3) -->
        <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-white p-0 border-bottom">
                <ul class="nav nav-tabs tsu-custom-tabs px-3 pt-2" id="kpiPlanTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="tab-all-link" data-toggle="tab" href="#tab-all" role="tab">
                            <i class="fas fa-list mr-1"></i> Semua Indikator ({{ $totalIndikator }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-rektor-link" data-toggle="tab" href="#tab-rektor" role="tab">
                            <i class="fas fa-university mr-1"></i> KPI Rektor ({{ $totalRektor }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-unit-link" data-toggle="tab" href="#tab-unit" role="tab">
                            <i class="fas fa-sitemap mr-1"></i> KPI Unit Kerja ({{ $totalUnit }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-cascading-link" data-toggle="tab" href="#tab-cascading" role="tab">
                            <i class="fas fa-project-diagram mr-1"></i> Pohon Cascading
                        </a>
                    </li>
                </ul>
            </div>

            <div class="card-body p-0">
                <div class="tab-content" id="kpiPlanTabsContent">
                    
                    <!-- Tab 1: Semua Indikator -->
                    <div class="tab-pane fade show active" id="tab-all" role="tabpanel">
                        @include('admin::kpi.perencanaan._table_kpi', ['items' => $allKpis])
                    </div>

                    <!-- Tab 2: KPI Rektor -->
                    <div class="tab-pane fade" id="tab-rektor" role="tabpanel">
                        @include('admin::kpi.perencanaan._table_kpi', ['items' => $kpiRektorList])
                    </div>

                    <!-- Tab 3: KPI Unit Kerja -->
                    <div class="tab-pane fade" id="tab-unit" role="tabpanel">
                        @include('admin::kpi.perencanaan._table_kpi', ['items' => $kpiUnitList])
                    </div>

                    <!-- Tab 4: Pohon Cascading -->
                    <div class="tab-pane fade p-3" id="tab-cascading" role="tabpanel">
                        <div class="alert alert-light border">
                            <i class="fas fa-info-circle text-primary mr-1"></i>
                            Pohon Cascading menampilkan hubungan hierarkis dari target level Universitas (Rektor) yang diturunkan ke Unit Kerja pelaksana.
                        </div>

                        <div class="table-responsive">
                            <table class="table tsu-kpi-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Indikator Rektor (Induk)</th>
                                        <th>Unit Pelaksana (Cascaded)</th>
                                        <th class="text-center">Jenis Hubungan</th>
                                        <th class="text-right">Target Unit</th>
                                        <th class="text-right">Bobot Unit</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($kpiRektorList as $rek)
                                        @php $children = $rek->childUnitIndikators; @endphp
                                        @if($children->count() > 0)
                                            @foreach($children as $idx => $child)
                                                <tr>
                                                    @if($idx === 0)
                                                        <td rowspan="{{ $children->count() }}" style="vertical-align: top; background: #fafafa;">
                                                            <span class="badge badge-light border text-primary font-weight-bold" style="font-family: monospace;">
                                                                {{ optional($rek->masterIndikator)->kode_indikator }}
                                                            </span>
                                                            <div class="font-weight-bold text-dark mt-1">
                                                                {{ optional($rek->masterIndikator)->nama_indikator }}
                                                            </div>
                                                            <small class="text-muted d-block mt-1">Target Rektor: <strong>{{ $rek->target_angka }} {{ $rek->satuan }}</strong> (Bobot {{ $rek->bobot }}%)</small>
                                                        </td>
                                                    @endif
                                                    <td>
                                                        <div class="font-weight-bold text-dark">
                                                            <i class="fas fa-angle-right text-muted mr-1"></i>
                                                            {{ optional($child->unit)->nama_unit ?? 'Unit Kerja' }}
                                                        </div>
                                                        <small class="text-muted">{{ $child->sasaran_strategis }}</small>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge badge-light border text-info px-2 py-1 font-weight-bold">
                                                            {{ $child->jenis_cascading ?? 'Direct' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-right font-weight-bold">{{ $child->target_angka }} {{ $child->satuan }}</td>
                                                    <td class="text-right font-weight-bold">{{ $child->bobot }}%</td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-xs btn-outline-danger" onclick="deleteKpi({{ $child->id }})" title="Hapus Cascading">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td style="background: #fafafa;">
                                                    <span class="badge badge-light border text-primary font-weight-bold" style="font-family: monospace;">
                                                        {{ optional($rek->masterIndikator)->kode_indikator }}
                                                    </span>
                                                    <div class="font-weight-bold text-dark mt-1">
                                                        {{ optional($rek->masterIndikator)->nama_indikator }}
                                                    </div>
                                                    <small class="text-muted">Target: {{ $rek->target_angka }} {{ $rek->satuan }}</small>
                                                </td>
                                                <td colspan="4" class="text-muted font-italic">
                                                    Belum diturunkan ke Unit Kerja (Belum di-cascading)
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-xs btn-outline-primary" onclick="openCascadeModal({{ $rek->id }}, '{{ addslashes(optional($rek->masterIndikator)->nama_indikator) }}')">
                                                        <i class="fas fa-sitemap mr-1"></i> Turunkan
                                                    </button>
                                                </td>
                                            </tr>
                                        @endif
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data indikator level rektor.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- MODAL WIZARD 4 LANGKAH PERENCANAAN KPI (Mockup Image 4)                    -->
<!-- ========================================================================= -->
<div class="modal fade" id="wizardPerencanaanModal" tabindex="-1" role="dialog" aria-labelledby="wizardTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header" style="background-color: var(--tsu-primary); color: #ffffff; border-radius: 14px 14px 0 0;">
                <h5 class="modal-title font-weight-bold" id="wizardTitle">
                    <i class="fas fa-magic mr-2"></i>Wizard Penyusunan Rencana KPI
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="wizardForm" onsubmit="submitWizard(event)">
                @csrf
                <div class="modal-body p-4">
                    <!-- Stepper Bar (Image 4) -->
                    <div class="wizard-steps mb-4">
                        <div class="wizard-step-item active" id="stepIndicator-1">
                            <div class="wizard-step-circle">1</div>
                            <div class="wizard-step-title">Informasi Rencana</div>
                        </div>
                        <div class="wizard-step-item" id="stepIndicator-2">
                            <div class="wizard-step-circle">2</div>
                            <div class="wizard-step-title">Susun Indikator & Target</div>
                        </div>
                        <div class="wizard-step-item" id="stepIndicator-3">
                            <div class="wizard-step-circle">3</div>
                            <div class="wizard-step-title">Review Rencana</div>
                        </div>
                        <div class="wizard-step-item" id="stepIndicator-4">
                            <div class="wizard-step-circle">4</div>
                            <div class="wizard-step-title">Finalisasi</div>
                        </div>
                    </div>

                    <!-- STEP 1: Informasi Perencanaan -->
                    <div class="wizard-step-content" id="stepContent-1">
                        <div class="alert alert-light border mb-3">
                            <i class="fas fa-info-circle text-primary mr-1"></i> Tentukan tahun kalender, tingkat wewenang (Rektor / Unit), dan sasaran strategis institusi.
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold text-dark small">Tahun Periode <span class="text-danger">*</span></label>
                                <select name="periode_id" id="wiz_periode_id" class="form-control form-control-sm" required>
                                    @foreach($periodes as $p)
                                        <option value="{{ $p->id }}" {{ $currentPeriode && $currentPeriode->id == $p->id ? 'selected' : '' }}>
                                            Tahun {{ $p->tahun }} - {{ $p->nama_periode }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold text-dark small">Tingkat Level KPI <span class="text-danger">*</span></label>
                                <select name="level_kpi" id="wiz_level_kpi" class="form-control form-control-sm" onchange="toggleUnitSelect(this.value)" required>
                                    <option value="rektor">Level Rektor / Universitas (Induk)</option>
                                    <option value="unit">Level Unit Kerja / Fakultas (Pelaksana)</option>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3" id="wiz_unit_group" style="display: none;">
                                <label class="font-weight-bold text-dark small">Unit Kerja Penanggung Jawab <span class="text-danger">*</span></label>
                                <select name="master_unit_id" id="wiz_unit_id" class="form-control form-control-sm">
                                    <option value="">-- Pilih Unit Kerja --</option>
                                    @foreach($units as $u)
                                        <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="font-weight-bold text-dark small">Sasaran Strategis Institusi / Renstra</label>
                                <textarea name="sasaran_strategis" id="wiz_sasaran" class="form-control form-control-sm" rows="2" placeholder="Contoh: Peningkatan Mutu Tata Kelola Keuangan dan Akuntabilitas Institusi..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2: Susun Indikator & Target -->
                    <div class="wizard-step-content" id="stepContent-2" style="display: none;">
                        <div class="alert alert-light border mb-3">
                            <i class="fas fa-bullseye text-primary mr-1"></i> Pilih indikator dari Kamus Master Indikator atau buat indikator kustom, tentukan target kuantitatif dan bobotnya.
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark small">Pilih dari Kamus Master Indikator</label>
                            <select name="master_indikator_id" id="wiz_master_indikator" class="form-control form-control-sm select2" onchange="onSelectMasterIndikator(this)" style="width: 100%;">
                                <option value="">-- Gunakan Kamus Indikator (Atau ketik kustom di bawah) --</option>
                                @foreach($masterIndikators as $mind)
                                    <option value="{{ $mind->id }}" 
                                            data-nama="{{ $mind->nama_indikator }}" 
                                            data-satuan="{{ $mind->satuan }}" 
                                            data-formula="{{ $mind->formula_penghitungan }}"
                                            data-perspektif="{{ optional($mind->perspektif)->nama_perspektif }}">
                                        [{{ $mind->kode_indikator }}] {{ $mind->nama_indikator }} ({{ $mind->satuan }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="font-weight-bold text-dark small">Definisi / Nama Indikator Kinerja <span class="text-danger">*</span></label>
                                <input type="text" name="definisi_indikator" id="wiz_nama_indikator" class="form-control form-control-sm" placeholder="Nama indikator kinerja..." required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold text-dark small">Satuan Pengukuran <span class="text-danger">*</span></label>
                                <input type="text" name="satuan" id="wiz_satuan" class="form-control form-control-sm" placeholder="Contoh: %, Dokumen, Skor" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold text-dark small">Target Kuantitatif Tahunan <span class="text-danger">*</span></label>
                                <input type="number" step="any" name="target_angka" id="wiz_target" class="form-control form-control-sm" placeholder="Contoh: 100" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold text-dark small">Bobot Indikator (%) <span class="text-danger">*</span></label>
                                <input type="number" step="any" min="1" max="100" name="bobot" id="wiz_bobot" class="form-control form-control-sm" placeholder="Contoh: 15" oninput="updateRemainingWeight()" required>
                                <small class="text-muted d-block mt-1" id="remainingWeightHelp">
                                    Total bobot saat ini: <strong>{{ $totalBobot }}%</strong>
                                </small>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="font-weight-bold text-dark small">Formula / Metode Pengukuran</label>
                                <input type="text" name="formula_pengukuran" id="wiz_formula" class="form-control form-control-sm" placeholder="Contoh: (Realisasi Anggaran / Target Pagu) * 100%">
                            </div>
                        </div>
                    </div>

                    <!-- STEP 3: Review Rencana KPI -->
                    <div class="wizard-step-content" id="stepContent-3" style="display: none;">
                        <div class="alert alert-info border mb-3">
                            <i class="fas fa-check-circle mr-1"></i> Periksa kembali data rencana indikator sebelum difinalisasi dan diajukan.
                        </div>

                        <div class="card bg-light border p-3 mb-3">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <th width="35%" class="text-muted">Tahun Periode:</th>
                                    <td id="rev_periode" class="font-weight-bold text-dark">-</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Level KPI:</th>
                                    <td id="rev_level" class="font-weight-bold text-dark">-</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Unit Penanggung Jawab:</th>
                                    <td id="rev_unit" class="font-weight-bold text-dark">-</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Sasaran Strategis:</th>
                                    <td id="rev_sasaran" class="text-dark">-</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Nama Indikator:</th>
                                    <td id="rev_indikator" class="font-weight-bold text-primary">-</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Target Tahunan:</th>
                                    <td id="rev_target" class="font-weight-bold text-dark">-</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Alokasi Bobot:</th>
                                    <td id="rev_bobot" class="font-weight-bold text-success">-</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Formula:</th>
                                    <td id="rev_formula" class="text-dark font-italic">-</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- STEP 4: Finalisasi & Submit -->
                    <div class="wizard-step-content" id="stepContent-4" style="display: none;">
                        <div class="alert alert-success border mb-3">
                            <i class="fas fa-flag-checkered mr-1"></i> Rencana indikator siap disimpan. Pilih untuk menyimpan sebagai <strong>Draft</strong> atau langsung <strong>Ajukan ke Verifikator SDM</strong>.
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark small">Tindakan Penyimpanan <span class="text-danger">*</span></label>
                            <div class="custom-control custom-radio mb-2">
                                <input type="radio" id="actionDraft" name="action_type" value="draft" class="custom-control-input" checked>
                                <label class="custom-control-label" for="actionDraft">
                                    <strong>Simpan sebagai Draft</strong>
                                    <small class="d-block text-muted">Dapat diubah kembali sebelum diajukan resmi.</small>
                                </label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" id="actionSubmit" name="action_type" value="submit" class="custom-control-input">
                                <label class="custom-control-label" for="actionSubmit">
                                    <strong>Ajukan untuk Validasi & Persetujuan</strong>
                                    <small class="d-block text-muted">Diteruskan ke verifikator SDM dan Rektor untuk disahkan.</small>
                                </label>
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <label class="font-weight-bold text-dark small">Catatan Pengusulan (Opsional)</label>
                            <textarea name="catatan" class="form-control form-control-sm" rows="2" placeholder="Tuliskan catatan pendukung pengusulan indikator..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light d-flex justify-content-between">
                    <button type="button" class="btn btn-sm btn-secondary" id="btnPrevStep" onclick="prevWizardStep()" style="display: none;">
                        <i class="fas fa-arrow-left mr-1"></i> Sebelumnya
                    </button>
                    <div>
                        <button type="button" class="btn btn-sm btn-light border mr-1" data-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-sm btn-primary" id="btnNextStep" onclick="nextWizardStep()" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary);">
                            Lanjut <i class="fas fa-arrow-right ml-1"></i>
                        </button>
                        <button type="submit" class="btn btn-sm btn-success" id="btnSubmitWizard" style="display: none;">
                            <i class="fas fa-save mr-1"></i> Simpan Rencana KPI
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL CASCADING DOWN KE UNIT (Hierarki)                                   -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalCascadeDown" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            <div class="modal-header" style="background-color: var(--tsu-primary); color: #ffffff;">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-sitemap mr-2"></i>Turunkan (Cascade) ke Unit</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form id="formCascadeDown" onsubmit="submitCascadeDown(event)">
                @csrf
                <input type="hidden" name="parent_kpi_id" id="cascade_parent_id">
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-muted">Indikator Induk (Rektor):</label>
                        <div id="cascade_parent_name" class="font-weight-bold text-primary">-</div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small">Pilih Unit Pelaksana <span class="text-danger">*</span></label>
                        <select name="target_unit_ids[]" id="cascade_unit_ids" class="form-control select2" multiple required style="width: 100%;">
                            @foreach($units as $u)
                                <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="font-weight-bold text-dark small">Jenis Cascading <span class="text-danger">*</span></label>
                            <select name="jenis_cascading" class="form-control form-control-sm" required>
                                <option value="Direct">Direct (Langsung)</option>
                                <option value="Contribution">Contribution (Kontribusi)</option>
                                <option value="Enabler">Enabler (Fasilitator)</option>
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="font-weight-bold text-dark small">Bobot di Unit (%) <span class="text-danger">*</span></label>
                            <input type="number" step="any" name="bobot" class="form-control form-control-sm" value="15" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-light border" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary);">
                        <i class="fas fa-check mr-1"></i> Simpan Cascading
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL CASCADING KE PEGAWAI (Mockup Halaman 1 Screen 2)                    -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalCascadePegawai" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, var(--tsu-primary), #0d6efd);">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-users-cog mr-2"></i>Cascading Indikator ke Pegawai
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body p-4">
                <!-- Info Indikator -->
                <div class="p-3 mb-3 rounded" style="background: #f8fafc; border: 1px solid var(--tsu-border);">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge badge-light border font-weight-bold text-dark px-2 py-1" id="cp_indikator_kode" style="font-family: monospace;">-</span>
                        <span class="badge badge-info" id="cp_unit_nama">-</span>
                    </div>
                    <h6 class="font-weight-bold text-dark mb-1" id="cp_indikator_nama">-</h6>
                    <div class="small text-muted">
                        Target Unit: <strong class="text-dark" id="cp_target_unit">-</strong> &bull; Satuan: <strong id="cp_satuan_unit">-</strong> &bull; Bobot: <strong id="cp_bobot_unit">-</strong>%
                    </div>
                </div>

                <!-- Form Tambah Pegawai -->
                <div class="card border mb-3">
                    <div class="card-header bg-white py-2 font-weight-bold text-dark small">
                        <i class="fas fa-user-plus mr-1 text-primary"></i> Tambah Penugasan Pegawai
                    </div>
                    <div class="card-body py-2">
                        <div class="row align-items-end">
                            <div class="col-md-5 mb-2">
                                <label class="small font-weight-bold text-muted mb-1">Pilih Pegawai (Dosen / Tendik)</label>
                                <select id="cp_select_pegawai" class="form-control form-control-sm select2" style="width: 100%;">
                                    <option value="">-- Pilih Pegawai --</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="small font-weight-bold text-muted mb-1">Target Individu</label>
                                <input type="number" step="any" id="cp_input_target" class="form-control form-control-sm font-weight-bold text-center" placeholder="Target">
                            </div>
                            <div class="col-md-2 mb-2">
                                <label class="small font-weight-bold text-muted mb-1">Bobot (%)</label>
                                <input type="number" step="any" id="cp_input_bobot" class="form-control form-control-sm text-center" placeholder="10">
                            </div>
                            <div class="col-md-2 mb-2">
                                <button type="button" class="btn btn-sm btn-primary btn-block" onclick="addAssignmentRow()" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary);">
                                    <i class="fas fa-plus mr-1"></i> Tambah
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Daftar Pegawai Yang Ditugaskan -->
                <h6 class="font-weight-bold text-dark small mb-2">
                    <i class="fas fa-list mr-1 text-muted"></i> Daftar Pegawai Pelaksana (<span id="cp_assigned_count">0</span>)
                </h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered tsu-kpi-table mb-0" id="cp_table_assignments">
                        <thead>
                            <tr class="bg-light">
                                <th width="35" class="text-center">No</th>
                                <th>Nama Pegawai & Posisi</th>
                                <th width="130" class="text-center">Target Individu</th>
                                <th width="100" class="text-center">Bobot (%)</th>
                                <th width="120" class="text-center">Status</th>
                                <th width="60" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cp_assigned_tbody">
                            <tr>
                                <td colspan="6" class="text-center py-3 text-muted">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light justify-content-between">
                <span class="small text-muted"><i class="fas fa-info-circle mr-1"></i> Pegawai yang ditugaskan akan melihat indikator ini di menu <strong>KPI Saya</strong>.</span>
                <div>
                    <button type="button" class="btn btn-sm btn-light border" data-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-sm btn-success" onclick="saveAllAssignments()">
                        <i class="fas fa-save mr-1"></i> Simpan Penugasan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('assets/adminlte/plugins/select2/js/select2.full.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let currentStep = 1;
const totalSteps = 4;

$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap4'
    });
});

function toggleUnitSelect(val) {
    if (val === 'unit') {
        $('#wiz_unit_group').slideDown();
        $('#wiz_unit_id').prop('required', true);
    } else {
        $('#wiz_unit_group').slideUp();
        $('#wiz_unit_id').prop('required', false);
    }
}

function onSelectMasterIndikator(select) {
    const selected = $(select).find(':selected');
    if (selected.val()) {
        $('#wiz_nama_indikator').val(selected.data('nama'));
        $('#wiz_satuan').val(selected.data('satuan'));
        $('#wiz_formula').val(selected.data('formula'));
    }
}

function updateRemainingWeight() {
    const entered = parseFloat($('#wiz_bobot').val()) || 0;
    const currentTotal = {{ $totalBobot }};
    const newTotal = currentTotal + entered;
    const help = $('#remainingWeightHelp');
    
    if (newTotal > 100) {
        help.html('<span class="text-danger font-weight-bold"><i class="fas fa-exclamation-triangle mr-1"></i>Total bobot melebihi 100% (' + newTotal.toFixed(1) + '%)</span>');
    } else {
        help.html('<span class="text-success"><i class="fas fa-check-circle mr-1"></i>Total estimasi: ' + newTotal.toFixed(1) + '% (Sisa ' + (100 - newTotal).toFixed(1) + '%)</span>');
    }
}

function showStep(step) {
    for (let i = 1; i <= totalSteps; i++) {
        $('#stepContent-' + i).hide();
        $('#stepIndicator-' + i).removeClass('active');
        if (i < step) {
            $('#stepIndicator-' + i).addClass('completed');
        } else {
            $('#stepIndicator-' + i).removeClass('completed');
        }
    }
    $('#stepContent-' + step).fadeIn(200);
    $('#stepIndicator-' + step).addClass('active');

    $('#btnPrevStep').toggle(step > 1);
    $('#btnNextStep').toggle(step < totalSteps);
    $('#btnSubmitWizard').toggle(step === totalSteps);
}

function nextWizardStep() {
    if (currentStep === 1) {
        if (!$('#wiz_level_kpi').val()) return;
        if ($('#wiz_level_kpi').val() === 'unit' && !$('#wiz_unit_id').val()) {
            Swal.fire('Perhatian', 'Silakan pilih Unit Kerja penanggung jawab.', 'warning');
            return;
        }
    } else if (currentStep === 2) {
        if (!$('#wiz_nama_indikator').val() || !$('#wiz_satuan').val() || !$('#wiz_target').val() || !$('#wiz_bobot').val()) {
            Swal.fire('Perhatian', 'Lengkapi nama indikator, satuan, target kuantitatif, dan bobot.', 'warning');
            return;
        }

        // Populate review step
        $('#rev_periode').text($('#wiz_periode_id option:selected').text());
        $('#rev_level').text($('#wiz_level_kpi option:selected').text());
        $('#rev_unit').text($('#wiz_level_kpi').val() === 'rektor' ? 'Universitas (Rektorat)' : $('#wiz_unit_id option:selected').text());
        $('#rev_sasaran').text($('#wiz_sasaran').val() || '-');
        $('#rev_indikator').text($('#wiz_nama_indikator').val());
        $('#rev_target').text($('#wiz_target').val() + ' ' + $('#wiz_satuan').val());
        $('#rev_bobot').text($('#wiz_bobot').val() + '%');
        $('#rev_formula').text($('#wiz_formula').val() || '-');
    }

    if (currentStep < totalSteps) {
        currentStep++;
        showStep(currentStep);
    }
}

function prevWizardStep() {
    if (currentStep > 1) {
        currentStep--;
        showStep(currentStep);
    }
}

function submitWizard(e) {
    e.preventDefault();
    const formData = new FormData(document.getElementById('wizardForm'));

    $.ajax({
        url: "{{ route('admin.kpi.perencanaan.store') }}",
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
            $('#wizardPerencanaanModal').modal('hide');
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: res.message || 'Rencana KPI berhasil disimpan.',
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                window.location.reload();
            });
        },
        error: function(err) {
            const msg = err.responseJSON ? (err.responseJSON.message || err.responseJSON.error) : 'Terjadi kesalahan sistem.';
            Swal.fire('Gagal Menyimpan', msg, 'error');
        }
    });
}

function toggleLock(id) {
    $.post("{{ url('admin/kpi/perencanaan') }}/" + id + "/toggle-lock", {
        _token: '{{ csrf_token() }}'
    }, function(res) {
        Swal.fire({
            icon: 'success',
            title: 'Kunci Status Berubah',
            text: res.message,
            timer: 1200,
            showConfirmButton: false
        }).then(() => {
            window.location.reload();
        });
    }).fail(function(err) {
        Swal.fire('Gagal', err.responseJSON ? err.responseJSON.message : 'Gagal mengubah status kunci', 'error');
    });
}

function deleteKpi(id) {
    Swal.fire({
        title: 'Hapus Rencana Indikator?',
        text: "Data indikator KPI ini akan dihapus permanen.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ url('admin/kpi/perencanaan') }}/" + id,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(res) {
                    Swal.fire('Terhapus!', res.message, 'success').then(() => {
                        window.location.reload();
                    });
                },
                error: function(err) {
                    Swal.fire('Gagal', err.responseJSON ? err.responseJSON.message : 'Gagal menghapus indikator', 'error');
                }
            });
        }
    });
}

function openCascadeModal(parentId, name) {
    $('#cascade_parent_id').val(parentId);
    $('#cascade_parent_name').text(name);
    $('#modalCascadeDown').modal('show');
}

function submitCascadeDown(e) {
    e.preventDefault();
    const data = $('#formCascadeDown').serialize();
    $.post("{{ route('admin.kpi.perencanaan.cascade-down') }}", data, function(res) {
        $('#modalCascadeDown').modal('hide');
        Swal.fire('Berhasil!', res.message, 'success').then(() => {
            window.location.reload();
        });
    }).fail(function(err) {
        Swal.fire('Gagal', err.responseJSON ? err.responseJSON.message : 'Gagal cascading', 'error');
    });
}

// ==========================================
// CASCADING KE PEGAWAI (INDIVIDU)
// ==========================================
let currentUnitIndikatorId = null;
let currentUnitSatuan = 'Dokumen';
let activeEligiblePegawai = [];
let localAssignments = [];

function openCascadePegawaiModal(id) {
    currentUnitIndikatorId = id;
    $('#modalCascadePegawai').modal('show');
    $('#cp_assigned_tbody').html('<tr><td colspan="6" class="text-center py-3 text-muted"><i class="fas fa-spinner fa-spin mr-1"></i> Memuat data...</td></tr>');

    $.get("{{ url('admin/kpi/perencanaan') }}/" + id + "/cascading-pegawai", function(res) {
        if (res.success && res.data) {
            const ind = res.data.indikator;
            const code = ind.master_indikator ? (ind.master_indikator.kode_indikator || ('IND-' + ind.id)) : ('IND-' + ind.id);
            const name = ind.master_indikator ? ind.master_indikator.nama_indikator : 'Indikator';
            const unitName = ind.unit ? ind.unit.nama_unit : 'Semua Unit';

            currentUnitSatuan = ind.satuan || 'Dokumen';

            $('#cp_indikator_kode').text(code);
            $('#cp_unit_nama').text(unitName);
            $('#cp_indikator_nama').text(name);
            $('#cp_target_unit').text(ind.target_angka);
            $('#cp_satuan_unit').text(currentUnitSatuan);
            $('#cp_bobot_unit').text(ind.bobot);

            $('#cp_input_target').val(ind.target_angka);
            $('#cp_input_bobot').val(ind.bobot);

            activeEligiblePegawai = res.data.eligible || [];
            let optHtml = '<option value="">-- Pilih Pegawai --</option>';
            activeEligiblePegawai.forEach(p => {
                const nipStr = p.nip ? ` (${p.nip})` : '';
                const posStr = p.posisi ? ` - ${p.posisi}` : '';
                optHtml += `<option value="${p.id}">${p.nama}${nipStr}${posStr}</option>`;
            });
            $('#cp_select_pegawai').html(optHtml);

            localAssignments = [];
            (res.data.assigned || []).forEach(item => {
                localAssignments.push({
                    id: item.id,
                    pegawai_id: item.pegawai_id,
                    nama: item.pegawai ? item.pegawai.nama : 'Pegawai',
                    posisi: item.pegawai ? item.pegawai.posisi : '',
                    nip: item.pegawai ? item.pegawai.nip : '',
                    target_angka: item.target_angka,
                    bobot: item.bobot,
                    status_approval: item.status_approval || 'draft',
                    status_badge: item.status_badge || '<span class="badge badge-secondary">Draft</span>'
                });
            });

            renderAssignmentsTable();
        }
    }).fail(function(err) {
        Swal.fire('Gagal', err.responseJSON ? err.responseJSON.message : 'Gagal memuat data cascading.', 'error');
    });
}

function renderAssignmentsTable() {
    $('#cp_assigned_count').text(localAssignments.length);

    if (localAssignments.length === 0) {
        $('#cp_assigned_tbody').html('<tr><td colspan="6" class="text-center py-4 text-muted"><i class="fas fa-info-circle mr-1"></i> Belum ada pegawai yang ditugaskan pada indikator ini.</td></tr>');
        return;
    }

    let html = '';
    localAssignments.forEach((item, idx) => {
        const nipPos = [item.nip, item.posisi].filter(Boolean).join(' &bull; ');
        html += `<tr>
            <td class="text-center font-weight-bold text-muted">${idx + 1}</td>
            <td>
                <div class="font-weight-bold text-dark">${item.nama}</div>
                <small class="text-muted">${nipPos}</small>
            </td>
            <td class="text-center">
                <input type="number" step="any" class="form-control form-control-sm text-center font-weight-bold cp-inline-target" 
                       data-idx="${idx}" value="${item.target_angka}">
            </td>
            <td class="text-center">
                <input type="number" step="any" class="form-control form-control-sm text-center cp-inline-bobot" 
                       data-idx="${idx}" value="${item.bobot}">
            </td>
            <td class="text-center">
                ${item.status_badge || '<span class="badge badge-secondary">Draft</span>'}
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-xs btn-outline-danger" onclick="removeAssignmentRow(${idx})" title="Hapus Penugasan">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </td>
        </tr>`;
    });

    $('#cp_assigned_tbody').html(html);
}

function addAssignmentRow() {
    const pegawaiId = $('#cp_select_pegawai').val();
    const targetVal = parseFloat($('#cp_input_target').val());
    const bobotVal = parseFloat($('#cp_input_bobot').val()) || 0;

    if (!pegawaiId) {
        Swal.fire('Pilih Pegawai', 'Silakan pilih pegawai terlebih dahulu.', 'warning');
        return;
    }

    if (isNaN(targetVal) || targetVal <= 0) {
        Swal.fire('Target Wajib Diisi', 'Silakan masukkan target angka yang valid.', 'warning');
        return;
    }

    const existing = localAssignments.find(a => a.pegawai_id == pegawaiId);
    if (existing) {
        Swal.fire('Sudah Ada', 'Pegawai tersebut sudah masuk dalam daftar penugasan.', 'warning');
        return;
    }

    const pegObj = activeEligiblePegawai.find(p => p.id == pegawaiId);
    localAssignments.push({
        id: null,
        pegawai_id: pegawaiId,
        nama: pegObj ? pegObj.nama : 'Pegawai',
        posisi: pegObj ? pegObj.posisi : '',
        nip: pegObj ? pegObj.nip : '',
        target_angka: targetVal,
        bobot: bobotVal,
        status_approval: 'draft',
        status_badge: '<span class="badge badge-secondary">Draft</span>'
    });

    renderAssignmentsTable();
    $('#cp_select_pegawai').val('').trigger('change');
}

function removeAssignmentRow(idx) {
    const item = localAssignments[idx];
    if (item.id) {
        Swal.fire({
            title: 'Hapus Penugasan Pegawai?',
            text: 'Data indikator pegawai ini akan dihapus dari sistem.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('admin/kpi/perencanaan/cascading-pegawai') }}/" + item.id,
                    type: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        localAssignments.splice(idx, 1);
                        renderAssignmentsTable();
                        Swal.fire('Terhapus!', res.message, 'success');
                    },
                    error: function(err) {
                        Swal.fire('Gagal', err.responseJSON ? err.responseJSON.message : 'Gagal menghapus penugasan.', 'error');
                    }
                });
            }
        });
    } else {
        localAssignments.splice(idx, 1);
        renderAssignmentsTable();
    }
}

function saveAllAssignments() {
    if (!currentUnitIndikatorId) return;

    if (localAssignments.length === 0) {
        Swal.fire('Perhatian', 'Tambahkan minimal satu pegawai untuk disimpan.', 'warning');
        return;
    }

    $('.cp-inline-target').each(function() {
        const idx = $(this).data('idx');
        localAssignments[idx].target_angka = parseFloat($(this).val()) || 0;
    });
    $('.cp-inline-bobot').each(function() {
        const idx = $(this).data('idx');
        localAssignments[idx].bobot = parseFloat($(this).val()) || 0;
    });

    const payload = {
        _token: '{{ csrf_token() }}',
        assignments: localAssignments.map(a => ({
            pegawai_id: a.pegawai_id,
            target_angka: a.target_angka,
            bobot: a.bobot,
            satuan: currentUnitSatuan,
            triwulan: 'TW3'
        }))
    };

    $.post("{{ url('admin/kpi/perencanaan') }}/" + currentUnitIndikatorId + "/cascading-pegawai", payload, function(res) {
        $('#modalCascadePegawai').modal('hide');
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: res.message,
            timer: 1500,
            showConfirmButton: false
        }).then(() => {
            window.location.reload();
        });
    }).fail(function(err) {
        Swal.fire('Gagal Menyimpan', err.responseJSON ? err.responseJSON.message : 'Gagal menyimpan penugasan.', 'error');
    });
}
</script>
@endsection
