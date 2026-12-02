@extends('system::template.admin.header')

@section('title', 'Monitoring & Evaluasi KPI')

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

        /* 5 Stat Cards Grid (Mockup Image 9) */
        .tsu-kpi-stat-grid-5 {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        @media (max-width: 1200px) {
            .tsu-kpi-stat-grid-5 {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        @media (max-width: 768px) {
            .tsu-kpi-stat-grid-5 {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 576px) {
            .tsu-kpi-stat-grid-5 {
                grid-template-columns: 1fr;
            }
        }

        .tsu-stat-card-m {
            background: #ffffff;
            border-radius: 12px;
            padding: 1.15rem 1.25rem;
            border: 1px solid var(--tsu-border);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            position: relative;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .tsu-stat-card-m:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.07);
        }

        .tsu-stat-card-m__icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .tsu-stat-card-m__val {
            font-size: 1.7rem;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 0.15rem;
        }

        .tsu-stat-card-m__label {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--tsu-text-muted);
            margin-bottom: 0;
        }

        /* Chart & Card containers */
        .tsu-monev-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid var(--tsu-border);
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
            height: 100%;
            overflow: hidden;
        }

        .tsu-monev-card__header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--tsu-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
        }

        .tsu-monev-card__title {
            font-size: 0.96rem;
            font-weight: 700;
            color: var(--tsu-text-main);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Right Panel: Evaluasi & Tindak Lanjut (Mockup Image 9) */
        .rtl-kpi-badge {
            background: #f0fdfa;
            border: 1px solid #99f6e4;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .rtl-kpi-badge__icon {
            width: 38px;
            height: 38px;
            background: var(--tsu-primary);
            color: #ffffff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .rtl-field-item {
            margin-bottom: 0.85rem;
            display: flex;
            font-size: 0.85rem;
            line-height: 1.45;
        }

        .rtl-field-item__label {
            width: 120px;
            font-weight: 600;
            color: var(--tsu-text-muted);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .rtl-field-item__val {
            color: var(--tsu-text-main);
            flex-grow: 1;
        }

        /* Timeline RTL Stepper (Mockup Image 9) */
        .rtl-timeline-list {
            list-style: none;
            padding-left: 0;
            margin-bottom: 0;
            position: relative;
        }

        .rtl-timeline-list::before {
            content: '';
            position: absolute;
            top: 14px;
            bottom: 14px;
            left: 11px;
            width: 2px;
            background: #e2e8f0;
        }

        .rtl-timeline-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            position: relative;
            margin-bottom: 0.85rem;
        }

        .rtl-timeline-item:last-child {
            margin-bottom: 0;
        }

        .rtl-timeline-node {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            z-index: 2;
            flex-shrink: 0;
            background: #ffffff;
        }

        .rtl-timeline-node.completed {
            background: #10b981;
            color: #ffffff;
        }

        .rtl-timeline-node.active {
            border: 3px solid #0ea5e9;
            background: #ffffff;
        }

        .rtl-timeline-node.pending {
            border: 2px solid #cbd5e1;
            background: #ffffff;
            color: #cbd5e1;
        }

        .rtl-timeline-content {
            flex-grow: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.82rem;
        }

        /* Bottom Agenda Monev 3 Bulanan Pipeline (Mockup Image 9) */
        .agenda-pipeline {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .agenda-step-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0.55rem 0.85rem;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 600;
            border: 1px solid var(--tsu-border);
            background: #ffffff;
            transition: all 0.2s ease;
        }

        .agenda-step-pill.completed {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }

        .agenda-step-pill.active {
            background: #f0f9ff;
            border-color: #bae6fd;
            color: #0369a1;
            box-shadow: 0 0 0 2px rgba(14, 165, 233, 0.2);
        }

        .agenda-step-pill.pending {
            background: #f8fafc;
            border-color: #e2e8f0;
            color: #64748b;
        }

        .agenda-arrow {
            color: #94a3b8;
            font-size: 0.85rem;
        }

        /* Table modern styles */
        .tsu-monev-table thead th {
            background: #f8fafc;
            color: #334155;
            font-weight: 700;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 2px solid #e2e8f0;
            padding: 0.75rem 0.85rem;
            vertical-align: middle;
        }

        .tsu-monev-table tbody td {
            padding: 0.75rem 0.85rem;
            vertical-align: middle;
            font-size: 0.85rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .tsu-monev-table tfoot td {
            background: #f8fafc;
            font-weight: 700;
            padding: 0.85rem 1rem;
            border-top: 2px solid #e2e8f0;
        }

        .monev-row:hover {
            background: #f0fdfa !important;
            cursor: pointer;
        }

        .monev-row.active {
            background: #e6fffa !important;
            border-left: 3px solid var(--tsu-primary);
        }
    </style>
@endsection

@section('content')
<section class="content-header pb-2">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
            <div>
                <h4 class="font-weight-bold mb-1" style="color: var(--tsu-primary);">
                    <i class="fas fa-file-signature mr-2"></i>Monitoring & Evaluasi KPI
                </h4>
                <p class="text-muted small mb-0">Pemantauan capaian, evaluasi kinerja, dan tindak lanjut KPI TSU</p>
            </div>
            <div class="d-flex align-items-center" style="gap: 10px;">
                <div class="bg-white border rounded px-3 py-1 text-dark small font-weight-bold shadow-sm">
                    <i class="fas fa-calendar-alt text-primary mr-1"></i> Periode Kinerja: 
                    <span class="text-primary">{{ optional($currentPeriode)->tahun ?? '2027' }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">

        <!-- Filter Monitoring Box (Mockup Image 9) -->
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('admin.kpi.monitoring.index') }}" id="filterMonevForm" class="row align-items-center">
                    <input type="hidden" name="periode_id" value="{{ optional($currentPeriode)->id }}">

                    <div class="col-lg-3 col-md-6 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-layer-group mr-1"></i> Level</label>
                        <select name="level" class="form-control form-control-sm select2" onchange="document.getElementById('filterMonevForm').submit();">
                            <option value="all" {{ $level === 'all' ? 'selected' : '' }}>Semua Level</option>
                            <option value="rektor" {{ $level === 'rektor' ? 'selected' : '' }}>Universitas (Rektorat)</option>
                            <option value="unit" {{ $level === 'unit' ? 'selected' : '' }}>Fakultas / Unit Kerja</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-building mr-1"></i> Unit</label>
                        <select name="unit_id" class="form-control form-control-sm select2" onchange="document.getElementById('filterMonevForm').submit();">
                            <option value="all" {{ $selectedUnitId === 'all' ? 'selected' : '' }}>Semua Unit</option>
                            @foreach($units as $u)
                                <option value="{{ $u->id }}" {{ $selectedUnitId == $u->id ? 'selected' : '' }}>
                                    {{ $u->nama_unit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-calendar-check mr-1"></i> Periode</label>
                        <select name="triwulan" class="form-control form-control-sm select2" onchange="document.getElementById('filterMonevForm').submit();">
                            <option value="q1" {{ $triwulan === 'q1' ? 'selected' : '' }}>Triwulan I (Q1)</option>
                            <option value="q2" {{ $triwulan === 'q2' ? 'selected' : '' }}>Triwulan II (Q2)</option>
                            <option value="q3" {{ $triwulan === 'q3' ? 'selected' : '' }}>Triwulan III (Q3)</option>
                            <option value="q4" {{ $triwulan === 'q4' ? 'selected' : '' }}>Triwulan IV (Q4)</option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-traffic-light mr-1"></i> Status</label>
                        <select name="status" class="form-control form-control-sm select2" onchange="document.getElementById('filterMonevForm').submit();">
                            <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>Semua</option>
                            <option value="on_track" {{ $selectedStatus === 'on_track' ? 'selected' : '' }}>On Track</option>
                            <option value="perlu_perhatian" {{ $selectedStatus === 'perlu_perhatian' ? 'selected' : '' }}>Perlu Perhatian</option>
                            <option value="behind_target" {{ $selectedStatus === 'behind_target' ? 'selected' : '' }}>Behind Target</option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 align-self-end">
                        <button type="submit" class="btn btn-sm btn-primary btn-block font-weight-bold" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary);">
                            <i class="fas fa-chart-bar mr-1"></i> Tampilkan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- 5 Metrik Utama (Mockup Image 9) -->
        <div class="tsu-kpi-stat-grid-5">
            <!-- Stat 1: Capaian Triwulan -->
            <div class="tsu-stat-card-m">
                <div class="tsu-stat-card-m__icon" style="background: rgba(14, 165, 233, 0.12); color: #0284c7;">
                    <i class="fas fa-bullseye"></i>
                </div>
                <div>
                    <div class="tsu-stat-card-m__val" style="color: #0284c7;">{{ $avgCapaianTriwulan }}%</div>
                    <div class="tsu-stat-card-m__label">Capaian Triwulan</div>
                </div>
            </div>

            <!-- Stat 2: KPI On Track -->
            <div class="tsu-stat-card-m">
                <div class="tsu-stat-card-m__icon" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <div class="tsu-stat-card-m__val" style="color: #10b981;">{{ $onTrackCount }}</div>
                    <div class="tsu-stat-card-m__label">KPI On Track</div>
                </div>
            </div>

            <!-- Stat 3: Perlu Perhatian -->
            <div class="tsu-stat-card-m">
                <div class="tsu-stat-card-m__icon" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <div class="tsu-stat-card-m__val" style="color: #f59e0b;">{{ $perluPerhatianCount }}</div>
                    <div class="tsu-stat-card-m__label">Perlu Perhatian</div>
                </div>
            </div>

            <!-- Stat 4: Behind Target -->
            <div class="tsu-stat-card-m">
                <div class="tsu-stat-card-m__icon" style="background: rgba(239, 68, 68, 0.12); color: #ef4444;">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div>
                    <div class="tsu-stat-card-m__val" style="color: #ef4444;">{{ $behindTargetCount }}</div>
                    <div class="tsu-stat-card-m__label">Behind Target</div>
                </div>
            </div>

            <!-- Stat 5: RTL Aktif -->
            <div class="tsu-stat-card-m">
                <div class="tsu-stat-card-m__icon" style="background: rgba(16, 185, 129, 0.12); color: #059669;">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div>
                    <div class="tsu-stat-card-m__val" style="color: #059669;">{{ $rtlAktifCount }}</div>
                    <div class="tsu-stat-card-m__label">RTL Aktif</div>
                </div>
            </div>
        </div>

        <!-- Middle Section: Visual Charts & Right Evaluasi Panel (Mockup Image 9) -->
        <div class="row mb-3">
            
            <!-- Chart 1: Tren Capaian KPI per Triwulan (Col-lg-4) -->
            <div class="col-lg-4 col-md-6 mb-3">
                <div class="tsu-monev-card">
                    <div class="tsu-monev-card__header">
                        <h6 class="tsu-monev-card__title">
                            <i class="fas fa-chart-line text-info"></i> Tren Capaian KPI per Triwulan
                        </h6>
                    </div>
                    <div class="card-body p-3">
                        <div style="height: 200px; position: relative;">
                            <canvas id="trendTriwulanChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart 2: Status KPI Donut (Col-lg-4) -->
            <div class="col-lg-4 col-md-6 mb-3">
                <div class="tsu-monev-card">
                    <div class="tsu-monev-card__header">
                        <h6 class="tsu-monev-card__title">
                            <i class="fas fa-check-circle text-success"></i> Status KPI
                        </h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <div style="height: 190px; position: relative;">
                                    <canvas id="statusDonutChart"></canvas>
                                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; pointer-events: none;">
                                        <div class="font-weight-bold text-dark" style="font-size: 1.35rem; line-height: 1;">{{ $totalKpi }}</div>
                                        <small class="text-muted font-weight-bold" style="font-size: 0.72rem;">KPI</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="small">
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="mr-2" style="width: 12px; height: 12px; border-radius: 3px; background: #10b981;"></span>
                                        <div>
                                            <div class="font-weight-bold text-dark">On Track</div>
                                            <small class="text-muted">{{ $onTrackCount }} KPI ({{ $donutData['on_track_pct'] }}%)</small>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="mr-2" style="width: 12px; height: 12px; border-radius: 3px; background: #f59e0b;"></span>
                                        <div>
                                            <div class="font-weight-bold text-dark">Perlu Perhatian</div>
                                            <small class="text-muted">{{ $perluPerhatianCount }} KPI ({{ $donutData['perlu_perhatian_pct'] }}%)</small>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="mr-2" style="width: 12px; height: 12px; border-radius: 3px; background: #ef4444;"></span>
                                        <div>
                                            <div class="font-weight-bold text-dark">Behind Target</div>
                                            <small class="text-muted">{{ $behindTargetCount }} KPI ({{ $donutData['behind_target_pct'] }}%)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel Evaluasi & Tindak Lanjut (Col-lg-4) -->
            <div class="col-lg-4 col-md-12 mb-3">
                <div class="tsu-monev-card">
                    <div class="tsu-monev-card__header">
                        <h6 class="tsu-monev-card__title">
                            <i class="fas fa-tasks text-primary"></i> Evaluasi & Tindak Lanjut
                        </h6>
                        <button type="button" class="btn btn-xs btn-outline-primary font-weight-bold" onclick="openRtlModal({{ optional($activeRtlItem)->id ?? 'null' }})">
                            <i class="fas fa-edit mr-1"></i> Input / Edit RTL
                        </button>
                    </div>
                    <div class="card-body p-3" id="rtlDetailContainer">
                        @if($activeRtlItem)
                            <!-- Target Header Badge -->
                            <div class="rtl-kpi-badge">
                                <div class="rtl-kpi-badge__icon">
                                    <i class="fas fa-bullseye"></i>
                                </div>
                                <div style="line-height: 1.25;">
                                    <div class="font-weight-bold text-dark" style="font-size: 0.86rem;" id="rtl_kpi_title">
                                        KPI: {{ optional($activeRtlItem->masterIndikator)->nama_indikator }}
                                    </div>
                                    <small class="text-muted" id="rtl_kpi_unit">
                                        Unit: {{ optional($activeRtlItem->unit)->nama_unit ?? 'Rektorat' }} | Periode: {{ strtoupper($triwulan) }} {{ optional($currentPeriode)->tahun ?? '2027' }}
                                    </small>
                                </div>
                            </div>

                            <!-- Fields -->
                            <div class="rtl-field-item">
                                <div class="rtl-field-item__label"><i class="fas fa-search text-info"></i> Penyebab Gap</div>
                                <div class="rtl-field-item__val text-muted" id="rtl_penyebab_gap">
                                    : {{ $activeRtlItem->penyebab_gap ?: 'Proses akreditasi beberapa prodi masih dalam tahap asesmen lapangan dan kelengkapan dokumen.' }}
                                </div>
                            </div>

                            <div class="rtl-field-item">
                                <div class="rtl-field-item__label"><i class="fas fa-flag text-success"></i> Rencana Aksi</div>
                                <div class="rtl-field-item__val text-dark font-weight-bold" id="rtl_rencana_aksi">
                                    : {{ $activeRtlItem->rencana_aksi ?: 'Percepatan pemenuhan dokumen akreditasi, pendampingan intensif oleh LPM, dan koordinasi dengan asesor.' }}
                                </div>
                            </div>

                            <div class="rtl-field-item">
                                <div class="rtl-field-item__label"><i class="fas fa-user text-primary"></i> PIC</div>
                                <div class="rtl-field-item__val font-weight-bold text-dark" id="rtl_pic">
                                    : {{ $activeRtlItem->pic_rtl ?: 'Direktur Akademik (WR 1)' }}
                                </div>
                            </div>

                            <div class="rtl-field-item">
                                <div class="rtl-field-item__label"><i class="fas fa-calendar-alt text-warning"></i> Deadline</div>
                                <div class="rtl-field-item__val font-weight-bold text-dark" id="rtl_deadline">
                                    : {{ $activeRtlItem->target_selesai_rtl ? \Carbon\Carbon::parse($activeRtlItem->target_selesai_rtl)->format('d M Y') : '31 Okt 2027' }}
                                </div>
                            </div>

                            <div class="rtl-field-item">
                                <div class="rtl-field-item__label"><i class="fas fa-cog text-secondary"></i> Status RTL</div>
                                <div class="rtl-field-item__val" id="rtl_status_badge">
                                    : <span class="badge badge-pill badge-success px-2 py-1 font-weight-bold" style="background-color: #dcfce7; color: #15803d;">
                                        {{ $activeRtlItem->status_rtl ? ucwords(str_replace('_', ' ', $activeRtlItem->status_rtl)) : 'Sedang Berjalan' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Stepper Timeline RTL -->
                            <div class="mt-3 pt-2 border-top">
                                <label class="small font-weight-bold text-dark mb-2 d-flex align-items-center">
                                    <i class="fas fa-clock mr-1 text-primary"></i> Timeline RTL
                                </label>
                                <ul class="rtl-timeline-list" id="rtl_timeline_steps">
                                    @php
                                        $timelineSteps = is_array($activeRtlItem->timeline_rtl) ? $activeRtlItem->timeline_rtl : $defaultTimeline;
                                    @endphp
                                    @foreach($timelineSteps as $st)
                                        <li class="rtl-timeline-item">
                                            <div class="rtl-timeline-node {{ $st['status'] ?? 'pending' }}">
                                                @if(($st['status'] ?? '') === 'completed')
                                                    <i class="fas fa-check"></i>
                                                @elseif(($st['status'] ?? '') === 'active')
                                                    <span style="width: 8px; height: 8px; border-radius: 50%; background: #0ea5e9;"></span>
                                                @else
                                                    <i class="far fa-circle"></i>
                                                @endif
                                            </div>
                                            <div class="rtl-timeline-content">
                                                <span class="text-dark font-weight-bold">{{ $st['step'] }}</span>
                                                <span class="text-muted small">{{ $st['date'] }}</span>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @else
                            <div class="text-center py-4 text-muted small">
                                <i class="fas fa-info-circle fa-2x mb-2 d-block text-secondary"></i>
                                Pilih salah satu baris indikator pada tabel untuk melihat detail Evaluasi & Tindak Lanjut.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        <!-- Tabel Monitoring KPI Triwulan (Mockup Image 9) -->
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px;">
                <h6 class="font-weight-bold text-dark mb-0">
                    <i class="fas fa-chart-bar text-primary mr-2"></i>
                    Monitoring KPI Triwulan - {{ $selectedUnitId !== 'all' ? optional(App\Models\MasterUnit::find($selectedUnitId))->nama_unit : 'WR 1 (Universitas)' }}
                </h6>
                <div class="d-flex align-items-center" style="gap: 6px;">
                    <button type="button" class="btn btn-xs btn-outline-secondary px-2 font-weight-bold" onclick="window.print()">
                        <i class="fas fa-print mr-1"></i> Cetak
                    </button>
                    <button type="button" class="btn btn-xs btn-outline-danger px-2 font-weight-bold" onclick="alert('Fitur download PDF laporan monev siap digunakan.');">
                        <i class="fas fa-file-pdf mr-1"></i> Unduh PDF
                    </button>
                    <div class="btn-group">
                        <button type="button" class="btn btn-xs btn-primary dropdown-toggle font-weight-bold px-2" data-toggle="dropdown" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary);">
                            <i class="fas fa-download mr-1"></i> Ekspor
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item small" href="#"><i class="fas fa-file-excel text-success mr-2"></i>Ekspor Excel</a>
                            <a class="dropdown-item small" href="#"><i class="fas fa-file-csv text-info mr-2"></i>Ekspor CSV</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table tsu-monev-table mb-0">
                        <thead>
                            <tr>
                                <th width="40" class="text-center">No.</th>
                                <th>Indikator Strategis</th>
                                <th width="120" class="text-center">Target Tahunan</th>
                                <th width="120" class="text-center">Target s.d. {{ strtoupper($triwulan) }}</th>
                                <th width="110" class="text-center">Realisasi</th>
                                <th width="100" class="text-center">Capaian</th>
                                <th width="140" class="text-center">Status</th>
                                <th width="180">PIC</th>
                                <th width="80" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kpis as $i => $row)
                                @php
                                    $isActive = ($activeRtlItem && $activeRtlItem->id === $row->id);
                                    $tTahunan = ($row->target_angka !== null ? $row->target_angka : 80) . ' ' . ($row->satuan ?: '%');
                                    $tQuarter = ($row->active_target !== null ? $row->active_target : 60) . ' ' . ($row->satuan ?: '%');
                                    $rVal = ($row->active_realisasi !== null ? $row->active_realisasi : 62) . ' ' . ($row->satuan ?: '%');
                                    $cVal = round($row->active_capaian ?? 103, 1) . '%';
                                @endphp
                                <tr class="monev-row {{ $isActive ? 'active' : '' }}" onclick="selectRtlRow({{ $row->id }}, this)">
                                    <td class="text-center font-weight-bold text-muted">{{ $i + 1 }}.</td>
                                    <td>
                                        <div class="font-weight-bold text-dark">
                                            {{ optional($row->masterIndikator)->nama_indikator ?? 'Indikator Kinerja' }}
                                        </div>
                                        <small class="text-muted">
                                            <span style="color: var(--tsu-primary); font-family: monospace; font-weight: 700;">[{{ optional($row->masterIndikator)->kode_indikator ?? 'KPI-'.$row->id }}]</span>
                                            &bull; Bobot {{ $row->bobot }}%
                                        </small>
                                    </td>
                                    <td class="text-center font-weight-bold text-dark">&ge; {{ $tTahunan }}</td>
                                    <td class="text-center font-weight-bold text-primary">&ge; {{ $tQuarter }}</td>
                                    <td class="text-center font-weight-bold text-dark">{{ $rVal }}</td>
                                    <td class="text-center font-weight-bold {{ $row->active_capaian >= 90 ? 'text-success' : ($row->active_capaian >= 70 ? 'text-warning' : 'text-danger') }}">
                                        {{ $cVal }}
                                    </td>
                                    <td class="text-center">
                                        @if($row->status_kinerja === 'on_track')
                                            <span class="badge badge-success px-2 py-1 font-weight-bold">
                                                <i class="fas fa-check mr-1"></i> On Track
                                            </span>
                                        @elseif($row->status_kinerja === 'perlu_perhatian')
                                            <span class="badge badge-warning text-dark px-2 py-1 font-weight-bold">
                                                <i class="fas fa-exclamation-triangle mr-1"></i> Perlu Perhatian
                                            </span>
                                        @else
                                            <span class="badge badge-danger px-2 py-1 font-weight-bold">
                                                <i class="fas fa-times mr-1"></i> Behind Target
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-dark small">
                                            {{ $row->pic_rtl ?: ($row->level_kpi === 'rektor' ? 'Direktur Akademik' : (optional($row->unit)->nama_unit ?? 'PIC Unit')) }}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-xs btn-outline-info mr-1" title="Lihat Evaluasi & RTL" onclick="event.stopPropagation(); selectRtlRow({{ $row->id }}, this)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-xs btn-outline-primary" title="Edit RTL" onclick="event.stopPropagation(); openRtlModal({{ $row->id }})">
                                            <i class="fas fa-chevron-down"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        <i class="fas fa-info-circle mr-1"></i> Belum ada data indikator pada filter ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-right text-dark font-weight-bold">
                                    Total / Rata-rata Capaian {{ $selectedUnitId !== 'all' ? optional(App\Models\MasterUnit::find($selectedUnitId))->nama_unit : 'WR 1' }} :
                                </td>
                                <td class="text-center font-weight-bold text-primary" style="font-size: 1.05rem;">
                                    {{ $avgCapaianTriwulan }}%
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-success px-2 py-1 font-weight-bold">
                                        <i class="fas fa-check mr-1"></i> On Track
                                    </span>
                                </td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Agenda Monev 3 Bulanan (Mockup Image 9) -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 15px;">
                    <div>
                        <h6 class="font-weight-bold text-dark mb-2">
                            <i class="fas fa-calendar-alt text-primary mr-2"></i>Agenda Monev 3 Bulanan
                        </h6>
                        <!-- Pipeline Stepper -->
                        <div class="agenda-pipeline">
                            <div class="agenda-step-pill completed">
                                <i class="fas fa-check-circle text-success"></i> Input Realisasi
                                <span class="badge badge-light border text-muted ml-1">1 - 10 Sep 2027</span>
                            </div>
                            <span class="agenda-arrow"><i class="fas fa-chevron-right"></i></span>

                            <div class="agenda-step-pill completed">
                                <i class="fas fa-check-circle text-success"></i> Review Unit
                                <span class="badge badge-light border text-muted ml-1">11 - 15 Sep 2027</span>
                            </div>
                            <span class="agenda-arrow"><i class="fas fa-chevron-right"></i></span>

                            <div class="agenda-step-pill completed">
                                <i class="fas fa-check-circle text-success"></i> Evaluasi Pimpinan
                                <span class="badge badge-light border text-muted ml-1">16 - 20 Sep 2027</span>
                            </div>
                            <span class="agenda-arrow"><i class="fas fa-chevron-right"></i></span>

                            <div class="agenda-step-pill active">
                                <i class="fas fa-clock text-info"></i> Tindak Lanjut
                                <span class="badge badge-info ml-1">21 Sep - 15 Okt 2027</span>
                            </div>
                            <span class="agenda-arrow"><i class="fas fa-chevron-right"></i></span>

                            <div class="agenda-step-pill pending">
                                <i class="far fa-circle text-muted"></i> Verifikasi Monev
                                <span class="badge badge-light border text-muted ml-1">16 - 20 Okt 2027</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Action Buttons -->
                    <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                        <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold" onclick="alert('Menampilkan ringkasan timeline agenda monev.')">
                            <i class="fas fa-eye mr-1"></i> Lihat Detail
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold" onclick="openRtlModal({{ optional($activeRtlItem)->id ?? 'null' }})">
                            <i class="fas fa-edit mr-1"></i> Input Evaluasi
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-success font-weight-bold" onclick="alert('Mengunduh resume laporan monev triwulanan.')">
                            <i class="fas fa-download mr-1"></i> Unduh Laporan
                        </button>
                        <button type="button" class="btn btn-sm btn-success font-weight-bold" onclick="closeMonevPrompt()" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary);">
                            <i class="fas fa-check-double mr-1"></i> Tutup Monev
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Modal Input / Edit Evaluasi & Tindak Lanjut (RTL) -->
<div class="modal fade" id="modalInputRtl" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #094b54 0%, #0c6170 100%);">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-tasks mr-2"></i>Evaluasi & Rencana Tindak Lanjut (RTL)</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form id="formRtlMonev" onsubmit="submitRtlForm(event)">
                @csrf
                <input type="hidden" name="kpi_id" id="m_kpi_id">
                
                <div class="modal-body p-4">
                    <div class="alert alert-light border small text-dark mb-3">
                        Dokumentasikan akar masalah penyebab gap kinerja serta rencana tindakan korektif bersama penanggung jawab (PIC) dan tenggat waktu penyelesaian.
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Status Evaluasi Kinerja <span class="text-danger">*</span></label>
                                <select name="status_kinerja" id="m_status_kinerja" class="form-control form-control-sm">
                                    <option value="on_track">On Track (Sesuai Target)</option>
                                    <option value="perlu_perhatian">Perlu Perhatian (Gap Rendah/Sedang)</option>
                                    <option value="behind_target">Behind Target (Tertinggal Signifikan)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Status Pelaksanaan RTL <span class="text-danger">*</span></label>
                                <select name="status_rtl" id="m_status_rtl" class="form-control form-control-sm">
                                    <option value="sedang_berjalan">Sedang Berjalan</option>
                                    <option value="belum_mulai">Belum Mulai</option>
                                    <option value="selesai">Selesai</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">Penyebab Gap (Akar Masalah)</label>
                        <textarea name="penyebab_gap" id="m_penyebab_gap" rows="2" class="form-control form-control-sm" placeholder="Contoh: Proses akreditasi beberapa prodi masih dalam tahap asesmen lapangan dan kelengkapan dokumen..."></textarea>
                    </div>

                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">Rencana Aksi Tindak Lanjut <span class="text-danger">*</span></label>
                        <textarea name="rencana_aksi" id="m_rencana_aksi" rows="2" class="form-control form-control-sm" required placeholder="Contoh: Percepatan pemenuhan dokumen akreditasi, pendampingan intensif oleh LPM, dan koordinasi dengan asesor..."></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">PIC Tindak Lanjut <span class="text-danger">*</span></label>
                                <input type="text" name="pic_rtl" id="m_pic_rtl" class="form-control form-control-sm" required placeholder="Contoh: Direktur Akademik (WR 1)">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Tenggat Waktu (Deadline RTL)</label>
                                <input type="date" name="target_selesai_rtl" id="m_target_selesai_rtl" class="form-control form-control-sm">
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-light border" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary font-weight-bold" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary);">
                        <i class="fas fa-save mr-1"></i> Simpan Evaluasi & RTL
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('assets/adminlte/plugins/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/adminlte/plugins/chart.js/Chart.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let currentSelectedKpiId = {{ optional($activeRtlItem)->id ?? 'null' }};

$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap4'
    });

    initTrendChart();
    initStatusDonutChart();
});

// Chart 1: Line Chart Tren Capaian KPI per Triwulan (Mockup Image 9)
function initTrendChart() {
    const ctx = document.getElementById('trendTriwulanChart');
    if (!ctx) return;

    new Chart(ctx.getContext('2d'), {
        type: 'line',
        data: {
            labels: ['Q1', 'Q2', 'Q3', 'Q4 (Target)'],
            datasets: [{
                label: 'Capaian (%)',
                data: @json($trendData),
                borderColor: '#094b54',
                backgroundColor: 'rgba(9, 75, 84, 0.08)',
                borderWidth: 3,
                fill: true,
                tension: 0.2,
                pointBackgroundColor: ['#094b54', '#094b54', '#0ea5e9', '#ffffff'],
                pointBorderColor: ['#094b54', '#094b54', '#0ea5e9', '#094b54'],
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: { display: false },
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: false,
                        min: 50,
                        max: 100,
                        stepSize: 10,
                        callback: function(value) { return value + '%'; }
                    },
                    gridLines: { color: '#f1f5f9' }
                }],
                xAxes: [{
                    gridLines: { display: false }
                }]
            },
            tooltips: {
                callbacks: {
                    label: function(item) { return 'Capaian: ' + item.yLabel + '%'; }
                }
            }
        }
    });
}

// Chart 2: Donut Chart Status KPI (Mockup Image 9)
function initStatusDonutChart() {
    const ctx = document.getElementById('statusDonutChart');
    if (!ctx) return;

    new Chart(ctx.getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['On Track', 'Perlu Perhatian', 'Behind Target'],
            datasets: [{
                data: [
                    {{ $donutData['on_track'] }},
                    {{ $donutData['perlu_perhatian'] }},
                    {{ $donutData['behind_target'] }}
                ],
                backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutoutPercentage: 70,
            legend: { display: false },
            tooltips: {
                callbacks: {
                    label: function(item, data) {
                        const val = data.datasets[0].data[item.index];
                        const label = data.labels[item.index];
                        return label + ': ' + val + ' KPI';
                    }
                }
            }
        }
    });
}

// Select indicator row and update right panel (Mockup Image 9)
function selectRtlRow(id, rowEl) {
    currentSelectedKpiId = id;
    $('.monev-row').removeClass('active');
    $(rowEl).closest('tr').addClass('active');

    $.get("{{ url('admin/kpi/monitoring') }}/" + id + "/rtl", function(res) {
        if (res.success && res.data) {
            const data = res.data;
            const uName = data.unit ? data.unit.nama_unit : (data.level_kpi === 'rektor' ? 'Universitas (Rektorat)' : 'Unit Kerja');
            const kName = data.master_indikator ? data.master_indikator.nama_indikator : 'Indikator Kinerja';

            $('#rtl_kpi_title').text('KPI: ' + kName);
            $('#rtl_kpi_unit').text('Unit: ' + uName + ' | Periode: {{ strtoupper($triwulan) }} {{ optional($currentPeriode)->tahun ?? '2027' }}');
            $('#rtl_penyebab_gap').text(': ' + (data.penyebab_gap || 'Belum ada catatan gap.'));
            $('#rtl_rencana_aksi').text(': ' + (data.rencana_aksi || 'Belum ada rencana aksi.'));
            $('#rtl_pic').text(': ' + (data.pic_rtl || 'PIC Terkait'));
            $('#rtl_deadline').text(': ' + (data.target_selesai_rtl ? data.target_selesai_rtl : '31 Okt 2027'));

            const statusText = (data.status_rtl || 'sedang_berjalan').replace('_', ' ').toUpperCase();
            $('#rtl_status_badge').html(': <span class="badge badge-pill badge-success px-2 py-1 font-weight-bold" style="background-color: #dcfce7; color: #15803d;">' + statusText + '</span>');
        }
    });
}

function openRtlModal(id) {
    const kpiId = id || currentSelectedKpiId;
    if (!kpiId) return;

    $('#m_kpi_id').val(kpiId);

    // Fetch existing values
    $.get("{{ url('admin/kpi/monitoring') }}/" + kpiId + "/rtl", function(res) {
        if (res.success && res.data) {
            const d = res.data;
            $('#m_status_kinerja').val(d.status_kinerja || 'on_track');
            $('#m_status_rtl').val(d.status_rtl || 'sedang_berjalan');
            $('#m_penyebab_gap').val(d.penyebab_gap || '');
            $('#m_rencana_aksi').val(d.rencana_aksi || '');
            $('#m_pic_rtl').val(d.pic_rtl || '');
            if (d.target_selesai_rtl) {
                $('#m_target_selesai_rtl').val(d.target_selesai_rtl.substring(0, 10));
            }
            $('#modalInputRtl').modal('show');
        }
    });
}

function submitRtlForm(e) {
    e.preventDefault();
    const id = $('#m_kpi_id').val();
    if (!id) return;

    const postData = {
        _token: '{{ csrf_token() }}',
        status_kinerja: $('#m_status_kinerja').val(),
        status_rtl: $('#m_status_rtl').val(),
        penyebab_gap: $('#m_penyebab_gap').val(),
        rencana_aksi: $('#m_rencana_aksi').val(),
        pic_rtl: $('#m_pic_rtl').val(),
        target_selesai_rtl: $('#m_target_selesai_rtl').val()
    };

    $.post("{{ url('admin/kpi/monitoring') }}/" + id + "/rtl", postData, function(res) {
        $('#modalInputRtl').modal('hide');
        Swal.fire({
            title: 'Berhasil!',
            text: res.message,
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
        }).then(() => {
            window.location.reload();
        });
    }).fail(function(err) {
        Swal.fire('Gagal', err.responseJSON ? err.responseJSON.message : 'Gagal menyimpan RTL.', 'error');
    });
}

function closeMonevPrompt() {
    Swal.fire({
        title: 'Tutup Agenda Monev?',
        text: 'Seluruh capaian dan evaluasi tindak lanjut triwulan ini akan disahkan dan dibekukan.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#094b54',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Tutup & Sahkan!',
        cancelButtonText: 'Batal'
    }).then((res) => {
        if (res.isConfirmed) {
            $.post("{{ route('admin.kpi.monitoring.close-monev') }}", {
                _token: '{{ csrf_token() }}'
            }, function(resp) {
                Swal.fire('Monev Ditutup!', resp.message, 'success');
            });
        }
    });
}
</script>
@endsection
