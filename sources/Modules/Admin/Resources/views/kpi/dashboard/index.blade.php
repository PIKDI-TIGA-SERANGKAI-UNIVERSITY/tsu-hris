@extends('system::template.admin.header')

@section('title', 'Dashboard KPI & Balanced Scorecard')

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

        /* Top 5 Stat Cards Grid */
        .tsu-kpi-stat-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        @media (max-width: 1200px) {
            .tsu-kpi-stat-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        @media (max-width: 768px) {
            .tsu-kpi-stat-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 576px) {
            .tsu-kpi-stat-grid {
                grid-template-columns: 1fr;
            }
        }

        .tsu-kpi-stat-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 1.2rem 1.25rem;
            border: 1px solid var(--tsu-border);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            position: relative;
            overflow: hidden;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .tsu-kpi-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.07);
        }

        .tsu-kpi-stat-card__icon-box {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 0.75rem;
        }

        .tsu-kpi-stat-card__val {
            font-size: 1.65rem;
            font-weight: 800;
            line-height: 1.15;
            color: var(--tsu-text-main);
            margin-bottom: 0.25rem;
        }

        .tsu-kpi-stat-card__label {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--tsu-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.35rem;
        }

        .tsu-kpi-stat-card__sub {
            font-size: 0.75rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Specific card colorings */
        .card-c1 .tsu-kpi-stat-card__icon-box { background: rgba(9, 75, 84, 0.1); color: #094b54; }
        .card-c2 .tsu-kpi-stat-card__icon-box { background: rgba(16, 185, 129, 0.1); color: #10b981; }
        .card-c3 .tsu-kpi-stat-card__icon-box { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
        .card-c4 .tsu-kpi-stat-card__icon-box { background: rgba(2, 132, 199, 0.1); color: #0284c7; }
        .card-c5 .tsu-kpi-stat-card__icon-box { background: rgba(99, 102, 241, 0.1); color: #6366f1; }

        .dashboard-section-card {
            border-radius: 12px;
            border: 1px solid var(--tsu-border);
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            margin-bottom: 1.25rem;
            overflow: hidden;
        }

        .dashboard-section-header {
            padding: 1rem 1.25rem;
            background: #ffffff;
            border-bottom: 1px solid var(--tsu-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .dashboard-section-title {
            font-size: 0.98rem;
            font-weight: 700;
            color: var(--tsu-text-main);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dashboard-section-subtitle {
            font-size: 0.76rem;
            color: var(--tsu-text-muted);
            margin: 0;
        }

        .chart-box-container {
            position: relative;
            width: 100%;
            height: 270px;
        }

        /* Custom Mini Table in Dashboard */
        .tsu-kpi-table th {
            background-color: #f8fafc;
            color: #475569;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-top: none !important;
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 0.75rem 0.85rem;
        }

        .tsu-kpi-table td {
            font-size: 0.82rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            padding: 0.75rem 0.85rem;
        }

        .tsu-progress-thin {
            height: 6px;
            border-radius: 4px;
            background: #e2e8f0;
            overflow: hidden;
            margin-top: 4px;
        }

        .executive-summary-box {
            background: linear-gradient(135deg, rgba(9, 75, 84, 0.04) 0%, rgba(14, 165, 233, 0.04) 100%);
            border: 1px solid rgba(9, 75, 84, 0.15);
            border-radius: 10px;
            padding: 1.1rem;
        }
    </style>
@endsection

@section('content')
<div class="content-header p-0 mb-3">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 font-weight-bold" style="color: var(--tsu-primary); font-size: 1.45rem;">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard KPI
                </h1>
                <small class="text-muted">Universitas Tiga Serangkai &bull; Balanced Scorecard & Cascading Performance</small>
            </div>
            <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
                <a href="{{ route('admin.kpi.laporan.index') }}" class="btn btn-sm btn-outline-primary mr-1" style="border-radius: 6px; font-weight: 600;">
                    <i class="fas fa-file-pdf mr-1"></i> Unduh Ringkasan
                </a>
                <button type="button" class="btn btn-sm btn-primary" onclick="window.location.reload();" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary); border-radius: 6px; font-weight: 600;">
                    <i class="fas fa-sync-alt mr-1"></i> Refresh
                </button>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <!-- Top Filter Bar -->
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('admin.kpi.dashboard.index') }}" id="filterForm" class="row align-items-center">
                    <div class="col-lg-3 col-md-4 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-calendar-alt mr-1"></i> Tahun Periode</label>
                        <select name="periode_id" class="form-control form-control-sm select2" onchange="document.getElementById('filterForm').submit();">
                            @foreach($periodes as $p)
                                <option value="{{ $p->id }}" {{ $currentPeriode && $currentPeriode->id == $p->id ? 'selected' : '' }}>
                                    Tahun {{ $p->tahun }} - {{ $p->nama_periode }} {{ $p->is_active ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-4 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-clock mr-1"></i> Triwulan Kinerja</label>
                        <select name="quarter" class="form-control form-control-sm select2" onchange="document.getElementById('filterForm').submit();">
                            <option value="all" {{ $selectedQuarter == 'all' ? 'selected' : '' }}>Semua (Kumulatif Tahunan)</option>
                            <option value="q1" {{ $selectedQuarter == 'q1' ? 'selected' : '' }}>Triwulan 1 (Q1)</option>
                            <option value="q2" {{ $selectedQuarter == 'q2' ? 'selected' : '' }}>Triwulan 2 (Q2)</option>
                            <option value="q3" {{ $selectedQuarter == 'q3' ? 'selected' : '' }}>Triwulan 3 (Q3 - Berjalan)</option>
                            <option value="q4" {{ $selectedQuarter == 'q4' ? 'selected' : '' }}>Triwulan 4 (Q4)</option>
                        </select>
                    </div>

                    <div class="col-lg-4 col-md-4 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-building mr-1"></i> Unit Kerja / Fakultas</label>
                        <select name="unit_id" class="form-control form-control-sm select2" onchange="document.getElementById('filterForm').submit();">
                            <option value="all" {{ $selectedUnitId == 'all' ? 'selected' : '' }}>Semua Unit Kerja (Universitas)</option>
                            @foreach($units as $u)
                                <option value="{{ $u->id }}" {{ $selectedUnitId == $u->id ? 'selected' : '' }}>
                                    {{ $u->nama_unit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-12 text-md-right mt-2 mt-lg-0 align-self-end">
                        <a href="{{ route('admin.kpi.dashboard.index') }}" class="btn btn-sm btn-light border btn-block" style="border-radius: 6px;">
                            <i class="fas fa-undo mr-1 text-muted"></i> Reset Filter
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- 5 Metrik Ringkasan Eksekutif (Mockup Image 1) -->
        <div class="tsu-kpi-stat-grid">
            <!-- 1. Total Indikator -->
            <div class="tsu-kpi-stat-card card-c1">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <span class="badge badge-light border text-muted" style="font-size: 0.72rem;">BSC Active</span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val">{{ $totalAllIndikator }}</div>
                    <div class="tsu-kpi-stat-card__label">Total Indikator</div>
                    <div class="tsu-kpi-stat-card__sub">
                        <i class="fas fa-chart-pie text-info"></i> Terdistribusi di 4 Pilar BSC
                    </div>
                </div>
            </div>

            <!-- 2. Target Tercapai -->
            <div class="tsu-kpi-stat-card card-c2">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <span class="badge badge-success" style="font-size: 0.72rem;">
                        {{ $totalAllIndikator > 0 ? round(($totalTercapai / $totalAllIndikator) * 100, 1) : 0 }}%
                    </span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val" style="color: #059669;">{{ $totalTercapai }}</div>
                    <div class="tsu-kpi-stat-card__label">Target Tercapai</div>
                    <div class="tsu-kpi-stat-card__sub text-success">
                        <i class="fas fa-arrow-up"></i> Capaian &ge; 100% target
                    </div>
                </div>
            </div>

            <!-- 3. Perlu Perhatian -->
            <div class="tsu-kpi-stat-card card-c3">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <span class="badge badge-warning text-dark" style="font-size: 0.72rem;">Prioritas</span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val" style="color: #d97706;">{{ $totalPerluPerhatian }}</div>
                    <div class="tsu-kpi-stat-card__label">Perlu Perhatian</div>
                    <div class="tsu-kpi-stat-card__sub text-warning">
                        <i class="fas fa-clock"></i> Memerlukan akselerasi RTL
                    </div>
                </div>
            </div>

            <!-- 4. Rata-rata Capaian -->
            <div class="tsu-kpi-stat-card card-c4">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <span class="badge badge-info" style="font-size: 0.72rem;">Agregat</span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val" style="color: #0284c7;">{{ $overallAvgCapaian }}%</div>
                    <div class="tsu-kpi-stat-card__label">Rata-rata Capaian</div>
                    <div class="tsu-progress-thin">
                        <div class="progress-bar bg-info" style="width: {{ min($overallAvgCapaian, 100) }}%;"></div>
                    </div>
                </div>
            </div>

            <!-- 5. Unit Kerja Terlibat -->
            <div class="tsu-kpi-stat-card card-c5">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-building"></i>
                    </div>
                    <span class="badge badge-light border text-muted" style="font-size: 0.72rem;">Fakultas & Biro</span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val" style="color: #4f46e5;">{{ $totalUnitsCount }}</div>
                    <div class="tsu-kpi-stat-card__label">Unit Kerja Terlibat</div>
                    <div class="tsu-kpi-stat-card__sub">
                        <i class="fas fa-sitemap text-primary"></i> Cascading Berjalan
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris 1: Distribusi BSC Donut Chart & Tren Kumulatif Line Chart (Image 1) -->
        <div class="row">
            <!-- Left: Donut Chart Distribusi Bobot per Perspektif BSC -->
            <div class="col-lg-5 col-md-12 mb-3">
                <div class="dashboard-section-card h-100">
                    <div class="dashboard-section-header">
                        <div>
                            <h6 class="dashboard-section-title">
                                <i class="fas fa-chart-pie" style="color: #094b54;"></i> Distribusi Bobot per Perspektif BSC
                            </h6>
                            <p class="dashboard-section-subtitle">Komposisi 4 pilar Balanced Scorecard universitas</p>
                        </div>
                        <span class="badge badge-light border text-muted">Bobot 100%</span>
                    </div>
                    <div class="card-body p-3">
                        <div class="chart-box-container mb-3">
                            <canvas id="bscDonutCanvas"></canvas>
                        </div>

                        <!-- Mini Legend & Stats per BSC -->
                        <div class="row pt-2 border-top" style="gap: 4px 0;">
                            @foreach($perspektifStats as $pStat)
                                <div class="col-6 mb-2">
                                    <div class="d-flex align-items-center mb-1">
                                        <span class="mr-2" style="width: 10px; height: 10px; border-radius: 50%; background-color: {{ $pStat['color'] }}; display: inline-block;"></span>
                                        <span class="small font-weight-bold text-dark text-truncate" title="{{ $pStat['perspektif']->nama_perspektif }}">
                                            {{ $pStat['perspektif']->kode }} - {{ Str::limit($pStat['perspektif']->nama_perspektif, 18) }}
                                        </span>
                                    </div>
                                    <div class="small text-muted d-flex justify-content-between px-3">
                                        <span>Bobot: <strong>{{ $pStat['total_bobot'] }}%</strong></span>
                                        <span class="text-success font-weight-bold">{{ $pStat['avg_capaian'] }}%</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Tren Kumulatif Capaian Kinerja Q1 - Q4 Line Chart -->
            <div class="col-lg-7 col-md-12 mb-3">
                <div class="dashboard-section-card h-100">
                    <div class="dashboard-section-header">
                        <div>
                            <h6 class="dashboard-section-title">
                                <i class="fas fa-chart-line" style="color: #0284c7;"></i> Tren Kumulatif Capaian Kinerja (Q1 - Q4)
                            </h6>
                            <p class="dashboard-section-subtitle">Perbandingan trajectory target kumulatif vs realisasi aktual triwulanan</p>
                        </div>
                        <div class="badge badge-light border text-muted">
                            <i class="fas fa-calendar-check mr-1 text-success"></i> Q3 Aktif
                        </div>
                    </div>
                    <div class="card-body p-3">
                        <div class="chart-box-container mb-3">
                            <canvas id="kumulatifLineCanvas"></canvas>
                        </div>

                        <!-- Checkpoint Cards Q1 - Q4 -->
                        <div class="row text-center pt-2 border-top">
                            <div class="col-3 border-right">
                                <small class="text-muted d-block font-weight-bold">Q1 (Mar)</small>
                                <span class="badge badge-success px-2 py-1 mt-1 font-weight-bold">82.5% On Track</span>
                            </div>
                            <div class="col-3 border-right">
                                <small class="text-muted d-block font-weight-bold">Q2 (Jun)</small>
                                <span class="badge badge-success px-2 py-1 mt-1 font-weight-bold">79.0% On Track</span>
                            </div>
                            <div class="col-3 border-right">
                                <small class="text-muted d-block font-weight-bold">Q3 (Sep - YTD)</small>
                                <span class="badge badge-primary px-2 py-1 mt-1 font-weight-bold">78.4% Berjalan</span>
                            </div>
                            <div class="col-3">
                                <small class="text-muted d-block font-weight-bold">Q4 (Des - Target)</small>
                                <span class="badge badge-light border text-muted px-2 py-1 mt-1 font-weight-bold">100.0% Target</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris 2: Tabel Capaian per Unit & Realisasi vs Target YTD Bar Chart (Image 1) -->
        <div class="row">
            <!-- Left: Capaian KPI per Unit Kerja Table -->
            <div class="col-lg-7 col-md-12 mb-3">
                <div class="dashboard-section-card h-100">
                    <div class="dashboard-section-header">
                        <div>
                            <h6 class="dashboard-section-title">
                                <i class="fas fa-sitemap" style="color: var(--tsu-primary);"></i> Capaian KPI per Unit Kerja
                            </h6>
                            <p class="dashboard-section-subtitle">Monitoring capaian dan skor kinerja agregat unit kerja</p>
                        </div>
                        <a href="{{ route('admin.kpi.perencanaan.index') }}" class="btn btn-xs btn-outline-secondary" style="border-radius: 4px;">
                            Lihat Rencana <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table tsu-kpi-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Unit Kerja</th>
                                        <th class="text-center">Indikator</th>
                                        <th class="text-right">Target Rata-rata</th>
                                        <th class="text-right">Realisasi Rata-rata</th>
                                        <th style="min-width: 130px;">Capaian (%)</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($unitKpiStats as $stat)
                                        <tr>
                                            <td>
                                                <div class="font-weight-bold text-dark">{{ $stat['unit']->nama_unit }}</div>
                                                <small class="text-muted">Kode: {{ $stat['unit']->kode_unit ?? 'UNIT-'.$stat['unit']->id }}</small>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-light border font-weight-bold px-2 py-1">{{ $stat['total_kpi'] }} KPI</span>
                                            </td>
                                            <td class="text-right font-weight-bold">{{ number_format($stat['avg_target'], 1) }}</td>
                                            <td class="text-right font-weight-bold text-primary">{{ number_format($stat['avg_realisasi'], 1) }}</td>
                                            <td>
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span class="font-weight-bold small text-dark">{{ $stat['avg_capaian'] }}%</span>
                                                </div>
                                                <div class="tsu-progress-thin">
                                                    <div class="progress-bar {{ $stat['avg_capaian'] >= 90 ? 'bg-success' : ($stat['avg_capaian'] >= 70 ? 'bg-info' : 'bg-danger') }}" 
                                                         style="width: {{ min($stat['avg_capaian'], 100) }}%;"></div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge {{ $stat['status_class'] }} px-2 py-1" style="font-size: 0.75rem;">
                                                    {{ $stat['status_text'] }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('admin.kpi.monitoring.index', ['unit_id' => $stat['unit']->id]) }}" class="btn btn-xs btn-light border text-primary" title="Detail Monev">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">
                                                <i class="fas fa-info-circle mr-1"></i> Belum ada data transaksi KPI untuk unit kerja pada periode ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Realisasi vs Target YTD Bar Chart -->
            <div class="col-lg-5 col-md-12 mb-3">
                <div class="dashboard-section-card h-100">
                    <div class="dashboard-section-header">
                        <div>
                            <h6 class="dashboard-section-title">
                                <i class="fas fa-chart-bar" style="color: #6366f1;"></i> Realisasi vs Target YTD
                            </h6>
                            <p class="dashboard-section-subtitle">Komparasi nilai rata-rata per perspektif Balanced Scorecard</p>
                        </div>
                        <span class="badge badge-light border text-muted">Skor Relatif</span>
                    </div>
                    <div class="card-body p-3">
                        <div class="chart-box-container mb-2">
                            <canvas id="ytdBarCanvas"></canvas>
                        </div>
                        <div class="small text-muted text-center mt-2">
                            <span class="mr-3"><i class="fas fa-square mr-1" style="color: #094b54;"></i> Realisasi YTD</span>
                            <span><i class="fas fa-square mr-1" style="color: #cbd5e1;"></i> Target Tahunan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris 3: Ringkasan Eksekutif & Sorotan Utama (Image 1) -->
        <div class="row">
            <!-- Left: Ringkasan Eksekutif Q3 2026 -->
            <div class="col-lg-7 col-md-12 mb-3">
                <div class="dashboard-section-card h-100">
                    <div class="dashboard-section-header">
                        <div>
                            <h6 class="dashboard-section-title">
                                <i class="fas fa-file-alt" style="color: #094b54;"></i> Ringkasan Eksekutif Kinerja (Q3 {{ optional($currentPeriode)->tahun ?? '2026' }})
                            </h6>
                            <p class="dashboard-section-subtitle">Laporan analisis kinerja komprehensif bagi Pimpinan Universitas</p>
                        </div>
                        <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Status: BAIK</span>
                    </div>
                    <div class="card-body p-3">
                        <div class="executive-summary-box mb-3">
                            <div class="d-flex align-items-start">
                                <div class="mr-3 mt-1 text-primary">
                                    <i class="fas fa-quote-left fa-2x" style="opacity: 0.35;"></i>
                                </div>
                                <div class="small" style="color: #1e293b; line-height: 1.6;">
                                    Secara keseluruhan capaian kinerja Universitas Tiga Serangkai pada Triwulan 3 mencapai <strong>{{ $overallAvgCapaian }}%</strong>. Perspektif <strong>Financial</strong> dan <strong>Customer</strong> mencatat pertumbuhan konsisten dengan serapan anggaran dan kepuasan mahasiswa yang optimal. Percepatan difokuskan pada pemenuhan jabatan fungsional dosen dan percepatan akreditasi internasional di Triwulan 4.
                                </div>
                            </div>
                        </div>

                        <div class="row text-center">
                            <div class="col-4 border-right">
                                <div class="font-weight-bold text-success" style="font-size: 1.15rem;">{{ $totalTercapai }} Indikator</div>
                                <small class="text-muted">Melampaui Target (&ge; 100%)</small>
                            </div>
                            <div class="col-4 border-right">
                                <div class="font-weight-bold text-warning" style="font-size: 1.15rem;">{{ $totalPerluPerhatian }} Indikator</div>
                                <small class="text-muted">Perlu Percepatan (RTL)</small>
                            </div>
                            <div class="col-4">
                                <div class="font-weight-bold text-primary" style="font-size: 1.15rem;">{{ $totalSkorTercapai }} Poin</div>
                                <small class="text-muted">Total Skor Kinerja BSC</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Sorotan Utama & Butuh Tindak Lanjut Segera -->
            <div class="col-lg-5 col-md-12 mb-3">
                <div class="dashboard-section-card h-100">
                    <div class="dashboard-section-header">
                        <div>
                            <h6 class="dashboard-section-title text-danger">
                                <i class="fas fa-bell"></i> Sorotan Utama & Butuh Tindak Lanjut
                            </h6>
                            <p class="dashboard-section-subtitle">Indikator dengan gap capaian yang membutuhkan mitigasi</p>
                        </div>
                        <a href="{{ route('admin.kpi.monitoring.index') }}" class="btn btn-xs btn-outline-danger" style="border-radius: 4px;">
                            Kelola RTL <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <div class="card-body p-3">
                        <div class="list-group list-group-flush">
                            @forelse($needAttention as $att)
                                <div class="list-group-item px-0 py-2 border-bottom">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <div class="pr-2">
                                            <span class="badge badge-light border text-danger font-weight-bold px-2 py-0" style="font-size: 0.72rem; font-family: monospace;">
                                                {{ optional($att->masterIndikator)->kode_indikator ?? 'KPI-'.$att->id }}
                                            </span>
                                            <span class="font-weight-bold small text-dark ml-1">
                                                {{ Str::limit(optional($att->masterIndikator)->nama_indikator ?? $att->sasaran_strategis ?? 'Indikator Kinerja', 36) }}
                                            </span>
                                            <div class="small text-muted">
                                                <i class="fas fa-building mr-1"></i> {{ optional($att->unit)->nama_unit ?? 'Rektorat' }}
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="badge badge-pill badge-warning text-dark font-weight-bold px-2 py-1" style="font-size: 0.78rem;">
                                                {{ number_format($att->capaian_persen ?? 0, 1) }}%
                                            </span>
                                        </div>
                                    </div>
                                    <div class="tsu-progress-thin">
                                        <div class="progress-bar bg-warning" style="width: {{ min($att->capaian_persen ?? 0, 100) }}%;"></div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4 text-muted small">
                                    <i class="fas fa-check-circle text-success mr-1"></i> Seluruh indikator berada pada rentang on-track.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

@section('script')
<script src="{{ asset('assets/adminlte/plugins/select2/js/select2.full.min.js') }}"></script>
<script>
$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap4'
    });

    // 1. BSC Donut Chart (Chart.js)
    var bscCtx = document.getElementById('bscDonutCanvas');
    if (bscCtx && typeof Chart !== 'undefined') {
        new Chart(bscCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: @json($bscChartLabels),
                datasets: [{
                    data: @json($bscChartData),
                    backgroundColor: @json($bscChartColors),
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutoutPercentage: 68,
                legend: {
                    display: false
                },
                tooltips: {
                    callbacks: {
                        label: function(tooltipItem, data) {
                            var label = data.labels[tooltipItem.index] || '';
                            var value = data.datasets[0].data[tooltipItem.index] || 0;
                            return ' ' + label + ': ' + value + '%';
                        }
                    }
                }
            }
        });
    }

    // 2. Tren Kumulatif Capaian Line Chart (Chart.js)
    var lineCtx = document.getElementById('kumulatifLineCanvas');
    if (lineCtx && typeof Chart !== 'undefined') {
        new Chart(lineCtx.getContext('2d'), {
            type: 'line',
            data: {
                labels: @json($trenLabels),
                datasets: [
                    {
                        label: 'Target Kumulatif (%)',
                        data: @json($trenTargetKumulatif),
                        borderColor: '#94a3b8',
                        borderWidth: 2,
                        borderDash: [5, 5],
                        pointRadius: 4,
                        pointBackgroundColor: '#94a3b8',
                        fill: false,
                        lineTension: 0.2
                    },
                    {
                        label: 'Realisasi Kumulatif (%)',
                        data: @json($trenRealisasiKumulatif),
                        borderColor: '#094b54',
                        backgroundColor: 'rgba(9, 75, 84, 0.08)',
                        borderWidth: 3,
                        pointRadius: 5,
                        pointBackgroundColor: '#0ea5e9',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        fill: true,
                        lineTension: 0.2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: {
                    position: 'top',
                    labels: {
                        boxWidth: 12,
                        fontSize: 11,
                        usePointStyle: true
                    }
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            max: 110,
                            callback: function(val) { return val + '%'; }
                        },
                        gridLines: {
                            color: '#f1f5f9'
                        }
                    }],
                    xAxes: [{
                        gridLines: {
                            display: false
                        }
                    }]
                },
                tooltips: {
                    callbacks: {
                        label: function(tooltipItem, data) {
                            var datasetLabel = data.datasets[tooltipItem.datasetIndex].label || '';
                            return ' ' + datasetLabel + ': ' + tooltipItem.yLabel + '%';
                        }
                    }
                }
            }
        });
    }

    // 3. Realisasi vs Target YTD Bar Chart (Chart.js)
    var barCtx = document.getElementById('ytdBarCanvas');
    if (barCtx && typeof Chart !== 'undefined') {
        var perspLabels = @json(array_map(function($p) { return $p['perspektif']->kode; }, $perspektifStats));
        new Chart(barCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: perspLabels,
                datasets: [
                    {
                        label: 'Target Tahunan',
                        data: @json($perspTargetYtd),
                        backgroundColor: '#e2e8f0',
                        barPercentage: 0.6,
                        categoryPercentage: 0.7
                    },
                    {
                        label: 'Realisasi YTD',
                        data: @json($perspRealisasiYtd),
                        backgroundColor: '#094b54',
                        barPercentage: 0.6,
                        categoryPercentage: 0.7
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: {
                    display: false
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            max: 120
                        },
                        gridLines: {
                            color: '#f1f5f9'
                        }
                    }],
                    xAxes: [{
                        gridLines: {
                            display: false
                        }
                    }]
                }
            }
        });
    }
});
</script>
@endsection
