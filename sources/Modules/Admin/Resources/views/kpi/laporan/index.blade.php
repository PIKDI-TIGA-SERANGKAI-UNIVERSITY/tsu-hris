@extends('system::template.admin.header')

@section('title', 'Laporan KPI')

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

        /* 4 Stat Summary Cards (Mockup Image 10) */
        .tsu-kpi-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        @media (max-width: 992px) {
            .tsu-kpi-summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 576px) {
            .tsu-kpi-summary-grid {
                grid-template-columns: 1fr;
            }
        }

        .tsu-report-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 1.2rem 1.4rem;
            border: 1px solid var(--tsu-border);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            display: flex;
            align-items: center;
            gap: 1.1rem;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .tsu-report-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.07);
        }

        .tsu-report-card__icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .tsu-report-card__val {
            font-size: 1.7rem;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 0.15rem;
        }

        .tsu-report-card__label {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--tsu-text-muted);
            margin-bottom: 0;
        }

        /* Report Navigation Tabs (Mockup Image 10) */
        .tsu-report-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 1.25rem;
            flex-wrap: wrap;
        }

        .report-tab-btn {
            border: 1px solid var(--tsu-border);
            background: #ffffff;
            color: #475569;
            padding: 0.6rem 1.25rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.84rem;
            transition: all 0.15s ease;
            text-decoration: none !important;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .report-tab-btn:hover {
            background: #f1f5f9;
            color: var(--tsu-primary);
        }

        .report-tab-btn.active {
            background: var(--tsu-primary);
            color: #ffffff;
            border-color: var(--tsu-primary);
            box-shadow: 0 4px 10px rgba(9, 75, 84, 0.25);
        }

        /* Table modern styles */
        .tsu-report-table thead th {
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

        .tsu-report-table tbody td {
            padding: 0.75rem 0.85rem;
            vertical-align: middle;
            font-size: 0.85rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .tsu-report-table tfoot td {
            background: #f0fdf4;
            font-weight: 800;
            padding: 0.85rem 1rem;
            border-top: 2px solid #bbf7d0;
            color: #166534;
        }

        /* Right Panel: Unit Work Performance (Mockup Image 10) */
        .unit-perf-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 1rem;
        }

        .unit-perf-item:last-child {
            margin-bottom: 0;
        }

        .unit-perf-badge {
            width: 44px;
            height: 28px;
            border-radius: 6px;
            font-weight: 800;
            font-size: 0.78rem;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .unit-perf-info {
            flex-grow: 1;
        }

        .unit-perf-bar-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .unit-perf-bar {
            flex-grow: 1;
            height: 8px;
            background: #f1f5f9;
            border-radius: 10px;
            overflow: hidden;
        }

        .unit-perf-bar__fill {
            height: 100%;
            border-radius: 10px;
            background: linear-gradient(90deg, #094b54 0%, #0ea5e9 100%);
        }

        .unit-perf-val {
            font-weight: 800;
            font-size: 0.84rem;
            color: var(--tsu-text-main);
            width: 45px;
            text-align: right;
            flex-shrink: 0;
        }

        /* Printable Mode Styling */
        @media print {
            .main-sidebar, .main-header, .content-header, .tsu-report-tabs, #filterReportCard, .no-print, .btn, .main-footer {
                display: none !important;
            }
            .content-wrapper {
                margin: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
            .print-only-header {
                display: block !important;
                text-align: center;
                margin-bottom: 20px;
                border-bottom: 2px solid #333;
                padding-bottom: 10px;
            }
            .tsu-report-table {
                font-size: 10pt !important;
            }
        }

        .print-only-header {
            display: none;
        }
    </style>
@endsection

@section('content')
<!-- Printable Official Header -->
<div class="print-only-header">
    <h3 style="margin-bottom: 2px; font-weight: bold;">UNIVERSITAS TIGA SERANGKAI</h3>
    <h5 style="margin-bottom: 4px;">LAPORAN REKAPITULASI CAPAIAN KEY PERFORMANCE INDICATORS (KPI)</h5>
    <small>Periode: Triwulan {{ strtoupper($triwulan) }} - Tahun {{ optional($currentPeriode)->tahun ?? '2027' }}</small>
</div>

<section class="content-header pb-2 no-print">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
            <div>
                <h4 class="font-weight-bold mb-1" style="color: var(--tsu-primary);">
                    <i class="fas fa-file-invoice mr-2"></i>Laporan KPI
                </h4>
                <p class="text-muted small mb-0">Rekapitulasi, capaian, dan evaluasi kinerja KPI universitas dan unit kerja</p>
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

        <!-- Filter Laporan Bar (Mockup Image 10) -->
        <div class="card border-0 shadow-sm mb-3 no-print" id="filterReportCard" style="border-radius: 12px;">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('admin.kpi.laporan.index') }}" id="filterReportForm" class="row align-items-center">
                    <input type="hidden" name="periode_id" value="{{ optional($currentPeriode)->id }}">
                    <input type="hidden" name="tab" value="{{ $activeTab }}">

                    <div class="col-lg-3 col-md-6 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-file-alt mr-1"></i> Jenis Laporan</label>
                        <select name="tab" class="form-control form-control-sm select2" onchange="document.getElementById('filterReportForm').submit();">
                            <option value="capaian" {{ $activeTab === 'capaian' ? 'selected' : '' }}>Laporan Capaian KPI</option>
                            <option value="monev" {{ $activeTab === 'monev' ? 'selected' : '' }}>Laporan Evaluasi (Monev)</option>
                            <option value="unit" {{ $activeTab === 'unit' ? 'selected' : '' }}>Laporan Per Unit</option>
                            <option value="tahunan" {{ $activeTab === 'tahunan' ? 'selected' : '' }}>Laporan Tahunan</option>
                            <option value="arsip" {{ $activeTab === 'arsip' ? 'selected' : '' }}>Unduh Arsip</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-calendar-check mr-1"></i> Periode Laporan</label>
                        <select name="triwulan" class="form-control form-control-sm select2" onchange="document.getElementById('filterReportForm').submit();">
                            <option value="q1" {{ $triwulan === 'q1' ? 'selected' : '' }}>Triwulan I (Q1) {{ optional($currentPeriode)->tahun ?? '2027' }}</option>
                            <option value="q2" {{ $triwulan === 'q2' ? 'selected' : '' }}>Triwulan II (Q2) {{ optional($currentPeriode)->tahun ?? '2027' }}</option>
                            <option value="q3" {{ $triwulan === 'q3' ? 'selected' : '' }}>Triwulan III (Q3) {{ optional($currentPeriode)->tahun ?? '2027' }}</option>
                            <option value="q4" {{ $triwulan === 'q4' ? 'selected' : '' }}>Triwulan IV (Q4) {{ optional($currentPeriode)->tahun ?? '2027' }}</option>
                            <option value="tahunan" {{ $triwulan === 'tahunan' ? 'selected' : '' }}>Tahunan {{ optional($currentPeriode)->tahun ?? '2027' }}</option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-building mr-1"></i> Unit</label>
                        <select name="unit_id" class="form-control form-control-sm select2" onchange="document.getElementById('filterReportForm').submit();">
                            <option value="rektor" {{ $selectedUnitId === 'rektor' ? 'selected' : '' }}>Universitas (Rektor)</option>
                            <option value="all" {{ $selectedUnitId === 'all' ? 'selected' : '' }}>Semua Unit</option>
                            @foreach($units as $u)
                                <option value="{{ $u->id }}" {{ $selectedUnitId == $u->id ? 'selected' : '' }}>
                                    {{ $u->nama_unit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-sitemap mr-1"></i> Perspektif BSC</label>
                        <select name="perspektif_id" class="form-control form-control-sm select2" onchange="document.getElementById('filterReportForm').submit();">
                            <option value="all" {{ $selectedPerspektifId === 'all' ? 'selected' : '' }}>Semua Perspektif</option>
                            @foreach($perspektifs as $p)
                                <option value="{{ $p->id }}" {{ $selectedPerspektifId == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama_perspektif }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 align-self-end">
                        <button type="submit" class="btn btn-sm btn-primary btn-block font-weight-bold" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary);">
                            <i class="fas fa-chart-bar mr-1"></i> Tampilkan Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- 4 Metric Cards (Mockup Image 10) -->
        <div class="tsu-kpi-summary-grid no-print">
            
            <!-- Card 1: Target Tahunan -->
            <div class="tsu-report-card">
                <div class="tsu-report-card__icon" style="background: rgba(14, 165, 233, 0.12); color: #0284c7;">
                    <i class="fas fa-bullseye"></i>
                </div>
                <div>
                    <div class="tsu-report-card__label">Target Tahunan</div>
                    <div class="tsu-report-card__val" style="color: #0f172a;">100%</div>
                </div>
            </div>

            <!-- Card 2: Capaian s.d. Q3 -->
            <div class="tsu-report-card">
                <div class="tsu-report-card__icon" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <div class="tsu-report-card__label">Capaian s.d. {{ strtoupper($triwulan) }}</div>
                    <div class="tsu-report-card__val" style="color: #0f172a;">{{ number_format($avgCapaian, 1, ',', '.') }}%</div>
                </div>
            </div>

            <!-- Card 3: Delta Capaian vs Q2 -->
            <div class="tsu-report-card">
                <div class="tsu-report-card__icon" style="background: rgba(16, 185, 129, 0.12); color: #059669;">
                    <i class="fas fa-arrow-up"></i>
                </div>
                <div>
                    <div class="tsu-report-card__label">&Delta; Capaian (vs. Q2)</div>
                    <div class="tsu-report-card__val" style="color: #059669;">{{ $deltaFormatted }}</div>
                </div>
            </div>

            <!-- Card 4: Status Kinerja -->
            <div class="tsu-report-card">
                <div class="tsu-report-card__icon" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                    <i class="fas fa-award"></i>
                </div>
                <div>
                    <div class="tsu-report-card__label">Status Kinerja</div>
                    <div class="tsu-report-card__val" style="color: #10b981; font-size: 1.45rem;">{{ $statusKinerjaOverall }}</div>
                </div>
            </div>

        </div>

        <!-- Pill Navigation Tabs (Mockup Image 10) -->
        <div class="tsu-report-tabs no-print">
            <a href="{{ route('admin.kpi.laporan.index', array_merge(request()->query(), ['tab' => 'capaian'])) }}" 
               class="report-tab-btn {{ $activeTab === 'capaian' ? 'active' : '' }}">
                <i class="fas fa-file-invoice mr-1"></i> Laporan Capaian KPI
            </a>
            <a href="{{ route('admin.kpi.laporan.index', array_merge(request()->query(), ['tab' => 'monev'])) }}" 
               class="report-tab-btn {{ $activeTab === 'monev' ? 'active' : '' }}">
                <i class="fas fa-file-alt mr-1"></i> Laporan Evaluasi (Monev)
            </a>
            <a href="{{ route('admin.kpi.laporan.index', array_merge(request()->query(), ['tab' => 'unit'])) }}" 
               class="report-tab-btn {{ $activeTab === 'unit' ? 'active' : '' }}">
                <i class="fas fa-building mr-1"></i> Laporan Per Unit
            </a>
            <a href="{{ route('admin.kpi.laporan.index', array_merge(request()->query(), ['tab' => 'tahunan'])) }}" 
               class="report-tab-btn {{ $activeTab === 'tahunan' ? 'active' : '' }}">
                <i class="fas fa-calendar mr-1"></i> Laporan Tahunan
            </a>
            <a href="{{ route('admin.kpi.laporan.index', array_merge(request()->query(), ['tab' => 'arsip'])) }}" 
               class="report-tab-btn {{ $activeTab === 'arsip' ? 'active' : '' }}">
                <i class="fas fa-cloud-download-alt mr-1"></i> Unduh Arsip
            </a>
        </div>

        <!-- Main Content Split: Left Table + Right Charts (Mockup Image 10) -->
        <div class="row">
            
            <!-- KOLOM KIRI: Rekap Capaian KPI Table (Col-lg-8) -->
            <div class="col-lg-8 mb-3">
                <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                    
                    <!-- Card Header Table -->
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px;">
                        <h6 class="font-weight-bold text-dark mb-0">
                            <i class="fas fa-chart-bar text-primary mr-2"></i>
                            Rekap Capaian KPI &ndash; {{ $selectedUnitId === 'rektor' ? 'Universitas' : ($selectedUnitId !== 'all' ? optional(App\Models\MasterUnit::find($selectedUnitId))->nama_unit : 'Semua Unit') }} (Triwulan {{ strtoupper($triwulan) }} {{ optional($currentPeriode)->tahun ?? '2027' }})
                        </h6>
                        <div class="d-flex align-items-center no-print" style="gap: 6px;">
                            <button type="button" class="btn btn-xs btn-outline-secondary px-2 font-weight-bold" onclick="window.print()">
                                <i class="fas fa-print mr-1"></i> Cetak
                            </button>
                            <button type="button" class="btn btn-xs btn-outline-danger px-2 font-weight-bold" onclick="window.print()">
                                <i class="fas fa-file-pdf mr-1"></i> Unduh PDF
                            </button>
                            <div class="btn-group">
                                <button type="button" class="btn btn-xs btn-primary dropdown-toggle font-weight-bold px-2" data-toggle="dropdown" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary);">
                                    <i class="fas fa-download mr-1"></i> Ekspor
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item small" href="{{ route('admin.kpi.laporan.export-excel', request()->query()) }}">
                                        <i class="fas fa-file-excel text-success mr-2"></i>Ekspor Excel
                                    </a>
                                    <a class="dropdown-item small" href="{{ route('admin.kpi.laporan.export-csv', request()->query()) }}">
                                        <i class="fas fa-file-csv text-info mr-2"></i>Ekspor CSV
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Table Content -->
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table tsu-report-table mb-0">
                                <thead>
                                    <tr>
                                        <th width="40" class="text-center">No.</th>
                                        <th>Sasaran Strategis</th>
                                        <th>Indikator Kinerja (IK)</th>
                                        <th width="100" class="text-center">Target Tahun</th>
                                        <th width="100" class="text-center">Realisasi s.d. {{ strtoupper($triwulan) }}</th>
                                        <th width="90" class="text-center">Capaian</th>
                                        <th width="70" class="text-center">Bobot</th>
                                        <th width="100" class="text-center">Nilai Tertimbang</th>
                                        <th width="130" class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($computedItems as $idx => $row)
                                        <tr>
                                            <td class="text-center font-weight-bold text-muted">{{ $idx + 1 }}.</td>
                                            <td>
                                                <div class="font-weight-bold text-dark">{{ $row->sasaran_strategis }}</div>
                                            </td>
                                            <td>
                                                <div class="font-weight-bold text-dark">{{ $row->nama_indikator }}</div>
                                                <small class="text-muted font-weight-bold" style="color: var(--tsu-primary) !important;">
                                                    [{{ $row->kode_indikator }}]
                                                </small>
                                            </td>
                                            <td class="text-center font-weight-bold text-dark">{{ $row->target_tahunan }}</td>
                                            <td class="text-center font-weight-bold text-primary">{{ $row->realisasi_quarter }}</td>
                                            <td class="text-center font-weight-bold text-dark">
                                                {{ number_format($row->capaian_persen, 1, ',', '.') }}%
                                            </td>
                                            <td class="text-center text-muted">{{ number_format($row->bobot, 1, ',', '.') }}%</td>
                                            <td class="text-center font-weight-bold text-dark">
                                                {{ number_format($row->nilai_tertimbang, 1, ',', '.') }}%
                                            </td>
                                            <td class="text-center">
                                                <span class="badge {{ $row->status_class }} px-2 py-1 font-weight-bold">
                                                    <i class="{{ $row->status_icon }} mr-1"></i> {{ $row->status_label }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-4 text-muted">
                                                <i class="fas fa-info-circle mr-1"></i> Belum ada data indikator pada filter laporan ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="5" class="text-right text-dark font-weight-bold">
                                            Total / Rata-rata Capaian :
                                        </td>
                                        <td class="text-center font-weight-bold text-success" style="font-size: 1.05rem;">
                                            {{ number_format($avgCapaian, 1, ',', '.') }}%
                                        </td>
                                        <td class="text-center font-weight-bold text-dark">
                                            {{ number_format($totalBobot, 1, ',', '.') }}%
                                        </td>
                                        <td class="text-center font-weight-bold text-success" style="font-size: 1.05rem;">
                                            {{ number_format($totalNilaiTertimbang, 1, ',', '.') }}%
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-success px-2 py-1 font-weight-bold">
                                                <i class="fas fa-check mr-1"></i> {{ $statusKinerjaOverall }}
                                            </span>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

            <!-- KOLOM KANAN: Charts Tren Kumulatif & Capaian per Unit Kerja (Col-lg-4) -->
            <div class="col-lg-4 mb-3 no-print">
                
                <!-- Card 1: Tren Capaian Kinerja Kumulatif (Mockup Image 10) -->
                <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="font-weight-bold text-dark mb-0">
                            <i class="fas fa-chart-line text-info mr-2"></i>Tren Capaian Kinerja (Kumulatif)
                        </h6>
                    </div>
                    <div class="card-body p-3">
                        <div style="height: 190px; position: relative;">
                            <canvas id="trenKumulatifChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Capaian per Unit Kerja (Mockup Image 10) -->
                <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="font-weight-bold text-dark mb-0">
                            <i class="fas fa-sitemap text-primary mr-2"></i>Capaian per Unit Kerja
                        </h6>
                        <small class="text-muted font-weight-bold">Capaian s.d. {{ strtoupper($triwulan) }}</small>
                    </div>
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between text-muted small font-weight-bold mb-2 pb-1 border-bottom">
                            <span>Unit</span>
                            <span>Capaian s.d. {{ strtoupper($triwulan) }}</span>
                        </div>

                        @foreach($unitPerformances as $up)
                            <div class="unit-perf-item">
                                <div class="unit-perf-badge" style="background-color: {{ $up['color'] }};">
                                    {{ $up['code'] }}
                                </div>
                                <div class="unit-perf-info">
                                    <div class="font-weight-bold text-dark small mb-1">{{ $up['name'] }}</div>
                                    <div class="unit-perf-bar-wrapper">
                                        <div class="unit-perf-bar">
                                            <div class="unit-perf-bar__fill" style="width: {{ min($up['capaian'], 100) }}%;"></div>
                                        </div>
                                        <div class="unit-perf-val">{{ number_format($up['capaian'], 1, ',', '.') }}%</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>
@endsection

@section('script')
<script src="{{ asset('assets/adminlte/plugins/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/adminlte/plugins/chart.js/Chart.min.js') }}"></script>

<script>
$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap4'
    });

    initTrenKumulatifChart();
});

// Line Chart: Tren Capaian Kinerja Kumulatif (Mockup Image 10)
function initTrenKumulatifChart() {
    const ctx = document.getElementById('trenKumulatifChart');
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
                tension: 0.25,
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
                        callback: function(val) { return val + '%'; }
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
</script>
@endsection
