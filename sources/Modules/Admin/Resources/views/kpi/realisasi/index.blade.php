@extends('system::template.admin.header')

@section('title', 'Input dan Realisasi KPI')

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

        .c-stat-1 .tsu-kpi-stat-card__icon-box { background: rgba(9, 75, 84, 0.1); color: #094b54; }
        .c-stat-2 .tsu-kpi-stat-card__icon-box { background: rgba(16, 185, 129, 0.1); color: #10b981; }
        .c-stat-3 .tsu-kpi-stat-card__icon-box { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
        .c-stat-4 .tsu-kpi-stat-card__icon-box { background: rgba(2, 132, 199, 0.1); color: #0284c7; }

        /* Custom Tabs Style for Quarters (Image 5) */
        .quarter-pills {
            display: flex;
            gap: 8px;
            margin-bottom: 1.25rem;
            flex-wrap: wrap;
        }

        .quarter-pill-btn {
            border: 1px solid var(--tsu-border);
            background: #ffffff;
            color: #475569;
            padding: 0.55rem 1.15rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.84rem;
            transition: all 0.15s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            text-decoration: none !important;
        }

        .quarter-pill-btn:hover {
            background: #f1f5f9;
            color: var(--tsu-primary);
        }

        .quarter-pill-btn.active {
            background: var(--tsu-primary);
            color: #ffffff;
            border-color: var(--tsu-primary);
            box-shadow: 0 4px 10px rgba(9, 75, 84, 0.25);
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

        .tsu-progress-thin {
            height: 6px;
            border-radius: 4px;
            background: #e2e8f0;
            overflow: hidden;
            margin-top: 4px;
        }

        /* Active Period Alert Header */
        .period-active-banner {
            background: linear-gradient(135deg, rgba(9, 75, 84, 0.05) 0%, rgba(14, 165, 233, 0.08) 100%);
            border: 1px solid rgba(9, 75, 84, 0.15);
            border-radius: 10px;
            padding: 0.85rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
        }
    </style>
@endsection

@section('content')
<div class="content-header p-0 mb-3">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 font-weight-bold" style="color: var(--tsu-primary); font-size: 1.45rem;">
                    <i class="fas fa-edit mr-2"></i>Input dan Realisasi KPI
                </h1>
                <small class="text-muted">Pencatatan realisasi triwulan, perhitungan skor, dan unggah bukti dukung</small>
            </div>
            <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
                <button type="button" class="btn btn-sm btn-outline-secondary mr-1" onclick="window.location.reload();" style="border-radius: 6px;">
                    <i class="fas fa-sync-alt mr-1"></i> Refresh
                </button>
                <button type="button" class="btn btn-sm btn-success mr-1" onclick="saveBatchRealisasi()" style="border-radius: 6px; font-weight: 600;">
                    <i class="fas fa-save mr-1"></i> Simpan Semua Perubahan
                </button>
                <a href="{{ route('admin.kpi.realisasi.create', ['quarter' => $activeQuarter]) }}" class="btn btn-sm btn-primary" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary); border-radius: 6px; font-weight: 600;">
                    <i class="fas fa-plus-circle mr-1"></i> Input KPI Baru
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <!-- Active Period Banner (Mockup Image 5) -->
        <div class="period-active-banner">
            <div class="d-flex align-items-center">
                <div class="mr-3 text-primary">
                    <i class="fas fa-calendar-check fa-2x"></i>
                </div>
                <div>
                    <strong class="text-dark d-block">
                        Periode Input Aktif: {{ strtoupper($activeQuarter === 'all' ? 'Tahunan' : $activeQuarter) }} - Tahun {{ optional($currentPeriode)->tahun ?? '2026' }}
                    </strong>
                    <small class="text-muted">
                        Batas akhir penginputan realisasi dan bukti dukung: 
                        <span class="text-danger font-weight-bold">
                            {{ $activeQuarter === 'q1' ? '15 April' : ($activeQuarter === 'q2' ? '15 Juli' : ($activeQuarter === 'q3' ? '15 Oktober' : '15 Januari')) }} {{ optional($currentPeriode)->tahun ?? '2026' }}
                        </span>
                    </small>
                </div>
            </div>
            <div>
                <span class="badge badge-success px-3 py-2 font-weight-bold" style="font-size: 0.82rem;">
                    <i class="fas fa-lock-open mr-1"></i> Pengisian Terbuka
                </span>
            </div>
        </div>

        <!-- Quarter Navigation Pills (Mockup Image 5) -->
        <div class="quarter-pills">
            <a href="{{ route('admin.kpi.realisasi.index', array_merge(request()->query(), ['quarter' => 'all'])) }}" 
               class="quarter-pill-btn {{ $activeQuarter === 'all' ? 'active' : '' }}">
                <i class="fas fa-calendar mr-1"></i> Semua (Tahunan)
            </a>
            <a href="{{ route('admin.kpi.realisasi.index', array_merge(request()->query(), ['quarter' => 'q1'])) }}" 
               class="quarter-pill-btn {{ $activeQuarter === 'q1' ? 'active' : '' }}">
                <i class="fas fa-clock mr-1"></i> Triwulan 1 (Q1)
            </a>
            <a href="{{ route('admin.kpi.realisasi.index', array_merge(request()->query(), ['quarter' => 'q2'])) }}" 
               class="quarter-pill-btn {{ $activeQuarter === 'q2' ? 'active' : '' }}">
                <i class="fas fa-clock mr-1"></i> Triwulan 2 (Q2)
            </a>
            <a href="{{ route('admin.kpi.realisasi.index', array_merge(request()->query(), ['quarter' => 'q3'])) }}" 
               class="quarter-pill-btn {{ $activeQuarter === 'q3' ? 'active' : '' }}">
                <i class="fas fa-clock mr-1"></i> Triwulan 3 (Q3) <span class="badge badge-warning text-dark ml-1" style="font-size: 0.68rem;">Berjalan</span>
            </a>
            <a href="{{ route('admin.kpi.realisasi.index', array_merge(request()->query(), ['quarter' => 'q4'])) }}" 
               class="quarter-pill-btn {{ $activeQuarter === 'q4' ? 'active' : '' }}">
                <i class="fas fa-clock mr-1"></i> Triwulan 4 (Q4)
            </a>
        </div>

        <!-- 4 Stat Cards Realisasi (Mockup Image 5) -->
        <div class="tsu-kpi-stat-grid-4">
            <!-- 1. Total Indikator -->
            <div class="tsu-kpi-stat-card c-stat-1">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <span class="badge badge-light border text-muted" style="font-size: 0.72rem;">Periode {{ strtoupper($activeQuarter) }}</span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val">{{ $totalIndikator }}</div>
                    <div class="tsu-kpi-stat-card__label">Total Indikator</div>
                </div>
            </div>

            <!-- 2. Sudah Diinput -->
            <div class="tsu-kpi-stat-card c-stat-2">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <span class="badge badge-success" style="font-size: 0.72rem;">
                        {{ $totalIndikator > 0 ? round(($sudahDiinput / $totalIndikator) * 100, 1) : 0 }}%
                    </span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val" style="color: #059669;">{{ $sudahDiinput }}</div>
                    <div class="tsu-kpi-stat-card__label">Sudah Diinput</div>
                </div>
            </div>

            <!-- 3. Belum Diinput -->
            <div class="tsu-kpi-stat-card c-stat-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <span class="badge badge-warning text-dark" style="font-size: 0.72rem;">Pending</span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val" style="color: #d97706;">{{ $belumDiinput }}</div>
                    <div class="tsu-kpi-stat-card__label">Belum Diinput</div>
                </div>
            </div>

            <!-- 4. Progres Input Periode -->
            <div class="tsu-kpi-stat-card c-stat-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <span class="badge badge-info" style="font-size: 0.72rem;">Kelengkapan</span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val" style="color: #0284c7;">{{ $progresInput }}%</div>
                    <div class="tsu-kpi-stat-card__label">Progres Input Periode</div>
                    <div class="tsu-progress-thin">
                        <div class="progress-bar bg-info" style="width: {{ $progresInput }}%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('admin.kpi.realisasi.index') }}" id="filterRealisasiForm" class="row align-items-center">
                    <input type="hidden" name="quarter" value="{{ $activeQuarter }}">

                    <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-calendar-alt mr-1"></i> Tahun Periode</label>
                        <select name="periode_id" class="form-control form-control-sm select2" onchange="document.getElementById('filterRealisasiForm').submit();">
                            @foreach($periodes as $p)
                                <option value="{{ $p->id }}" {{ $currentPeriode && $currentPeriode->id == $p->id ? 'selected' : '' }}>
                                    Tahun {{ $p->tahun }} - {{ $p->nama_periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-building mr-1"></i> Unit Kerja</label>
                        <select name="unit_id" class="form-control form-control-sm select2" onchange="document.getElementById('filterRealisasiForm').submit();">
                            <option value="all" {{ $selectedUnitId == 'all' || !$selectedUnitId ? 'selected' : '' }}>Semua Unit Kerja</option>
                            @foreach($units as $u)
                                <option value="{{ $u->id }}" {{ $selectedUnitId == $u->id ? 'selected' : '' }}>
                                    {{ $u->nama_unit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-check-circle mr-1"></i> Status Input</label>
                        <select name="status" class="form-control form-control-sm select2" onchange="document.getElementById('filterRealisasiForm').submit();">
                            <option value="all" {{ $selectedStatus == 'all' || !$selectedStatus ? 'selected' : '' }}>Semua Status</option>
                            <option value="sudah" {{ $selectedStatus == 'sudah' ? 'selected' : '' }}>Sudah Diinput</option>
                            <option value="belum" {{ $selectedStatus == 'belum' ? 'selected' : '' }}>Belum Diinput</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-8 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-search mr-1"></i> Cari Indikator</label>
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Kode atau nama indikator..." value="{{ $search }}">
                    </div>

                    <div class="col-lg-1 col-md-4 align-self-end">
                        <button type="submit" class="btn btn-sm btn-primary btn-block" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary);">
                            <i class="fas fa-filter"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Input Realisasi (Mockup Image 5) -->
        <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table tsu-kpi-table mb-0" id="tableRealisasi">
                        <thead>
                            <tr>
                                <th width="40" class="text-center">No</th>
                                <th width="100">Kode KPI</th>
                                <th>Indikator Kinerja & Satuan</th>
                                <th width="140">PIC Unit</th>
                                <th width="100" class="text-right">Target</th>
                                <th width="140" class="text-center">Kontributor Pegawai</th>
                                <th width="150" class="text-center">Input Realisasi</th>
                                <th width="120" class="text-center">Capaian (%)</th>
                                <th width="80" class="text-center">Skor</th>
                                <th width="130" class="text-center">Bukti Dukung</th>
                                <th width="100" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($filteredKpis as $idx => $kpi)
                                @php
                                    // Target & Realisasi based on active quarter
                                    $targetVal = $activeQuarter === 'all' ? $kpi->target_angka : ($kpi->{'target_'.$activeQuarter} ?? $kpi->target_angka);
                                    $realVal = $activeQuarter === 'all' ? $kpi->realisasi_angka : $kpi->{'realisasi_'.$activeQuarter};
                                    $capVal = $activeQuarter === 'all' ? $kpi->capaian_persen : $kpi->{'capaian_'.$activeQuarter};
                                    $skorVal = $activeQuarter === 'all' ? $kpi->skor : $kpi->{'skor_'.$activeQuarter};
                                    $fileVal = $activeQuarter === 'all' ? $kpi->file_bukti : ($kpi->{'file_bukti_'.$activeQuarter} ?? $kpi->file_bukti);

                                    $isFilled = $realVal !== null;
                                @endphp
                                <tr data-id="{{ $kpi->id }}">
                                    <td class="text-center font-weight-bold text-muted">{{ $idx + 1 }}</td>
                                    <td>
                                        <span class="badge badge-light border font-weight-bold text-dark px-2 py-1" style="font-family: monospace;">
                                            {{ optional($kpi->masterIndikator)->kode_indikator ?? 'KPI-'.$kpi->id }}
                                        </span>
                                        @if($kpi->level_kpi === 'rektor')
                                            <span class="badge badge-info px-1 py-0 ml-1" style="font-size: 0.65rem;">Rektor</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-dark" style="font-size: 0.85rem;">
                                            {{ optional($kpi->masterIndikator)->nama_indikator ?? 'Indikator Kinerja' }}
                                        </div>
                                        <small class="text-muted">
                                            Satuan: <strong>{{ $kpi->satuan }}</strong> &bull; Bobot: <strong>{{ $kpi->bobot }}%</strong>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="small font-weight-bold text-dark">
                                            <i class="fas fa-building text-muted mr-1"></i>
                                            {{ $kpi->level_kpi === 'rektor' ? 'Universitas (Rektorat)' : (optional($kpi->unit)->nama_unit ?? 'Unit Kerja') }}
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <strong class="text-dark">{{ $targetVal !== null ? number_format($targetVal, 1) : '-' }}</strong>
                                        <small class="text-muted">{{ $kpi->satuan }}</small>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $kpiPegawais = $kpi->kpiPegawaiIndikators;
                                            $pegCount = $kpiPegawais ? $kpiPegawais->count() : 0;
                                            $verifiedCount = $kpiPegawais ? $kpiPegawais->whereIn('status_approval', ['verified', 'approved'])->count() : 0;
                                            $konsolidasiVal = $kpi->realisasi_konsolidasi_pegawai;
                                        @endphp
                                        @if($pegCount > 0)
                                            <button type="button" class="btn btn-xs btn-outline-info font-weight-bold px-2" 
                                                    onclick="openKontributorModal({{ $kpi->id }})" 
                                                    title="Lihat rincian kontribusi pegawai" style="border-radius: 4px;">
                                                <i class="fas fa-users mr-1"></i> {{ $verifiedCount }}/{{ $pegCount }} Pegawai
                                            </button>
                                            @if($verifiedCount > 0)
                                                <small class="d-block text-success font-weight-bold mt-1" style="font-size: 0.72rem;">
                                                    <i class="fas fa-layer-group mr-1"></i>{{ $konsolidasiVal }} {{ $kpi->satuan }}
                                                </small>
                                            @endif
                                        @else
                                            <span class="text-muted small font-italic">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center justify-content-center" style="gap: 4px;">
                                            <div class="input-group input-group-sm" style="max-width: 105px;">
                                                <input type="number" step="any" class="form-control text-center font-weight-bold realisasi-inline-input {{ $isFilled ? 'text-primary' : '' }}" 
                                                       data-id="{{ $kpi->id }}"
                                                       data-target="{{ $targetVal }}"
                                                       data-bobot="{{ $kpi->bobot }}"
                                                       value="{{ $realVal }}" 
                                                       placeholder="0.0"
                                                       {{ $kpi->target_terkunci ? 'disabled' : '' }}>
                                            </div>
                                            @if($pegCount > 0 && $verifiedCount > 0)
                                                <button type="button" class="btn btn-xs btn-outline-success" 
                                                        onclick="syncKonsolidasi({{ $kpi->id }})" 
                                                        title="Sinkronkan nilai konsolidasi ({{ $konsolidasiVal }}) ke realisasi unit" style="border-radius: 4px;">
                                                    <i class="fas fa-sync-alt"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        @if($capVal !== null)
                                            <div class="font-weight-bold {{ $capVal >= 100 ? 'text-success' : ($capVal >= 80 ? 'text-primary' : 'text-danger') }}" style="font-size: 0.85rem;">
                                                {{ number_format($capVal, 1) }}%
                                            </div>
                                            <div class="tsu-progress-thin">
                                                <div class="progress-bar {{ $capVal >= 100 ? 'bg-success' : ($capVal >= 80 ? 'bg-primary' : 'bg-danger') }}" 
                                                     style="width: {{ min($capVal, 100) }}%;"></div>
                                            </div>
                                        @else
                                            <span class="text-muted font-italic small">Belum diinput</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-pill font-weight-bold px-2 py-1" style="background: rgba(9, 75, 84, 0.1); color: #094b54; font-size: 0.8rem;">
                                            {{ $skorVal !== null ? number_format($skorVal, 1) : '-' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if($fileVal)
                                            <a href="{{ asset('storage/' . $fileVal) }}" target="_blank" class="badge badge-light border text-primary px-2 py-1" title="Lihat Bukti Dukung">
                                                <i class="fas fa-file-pdf mr-1 text-danger"></i> Ada Bukti
                                            </a>
                                        @else
                                            <span class="badge badge-light border text-muted px-2 py-1" style="font-size: 0.72rem;">
                                                <i class="fas fa-times-circle mr-1 text-secondary"></i> Belum Ada
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center" style="gap: 4px;">
                                            <a href="{{ route('admin.kpi.realisasi.edit', ['id' => $kpi->id, 'quarter' => $activeQuarter]) }}" class="btn btn-xs btn-outline-primary font-weight-bold" title="Input Detail & Evidence" style="border-radius: 6px; padding: 0.25rem 0.6rem;">
                                                <i class="fas fa-edit mr-1"></i> Input Detail
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center py-4 text-muted">
                                        <i class="fas fa-info-circle mr-1"></i> Tidak ada data indikator KPI untuk filter ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- MODAL DETAIL INPUT REALISASI & EVIDENCE (Mockup Image 6)                  -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalDetailRealisasi" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header" style="background-color: var(--tsu-primary); color: #ffffff; border-radius: 14px 14px 0 0;">
                <div>
                    <h5 class="modal-title font-weight-bold mb-0">
                        <i class="fas fa-pen-square mr-2"></i>Detail Input Realisasi & Bukti Dukung
                    </h5>
                    <small class="text-white-50" id="modalSubTitle">Universitas Tiga Serangkai</small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>

            <form id="formDetailRealisasi" onsubmit="submitDetailRealisasi(event)" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="quarter" value="{{ $activeQuarter }}">
                <input type="hidden" id="modal_kpi_id">

                <div class="modal-body p-4">
                    <!-- Section 1: Ringkasan Indikator -->
                    <div class="card bg-light border p-3 mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <small class="text-muted d-block">Kode & Level:</small>
                                <span class="badge badge-light border font-weight-bold text-dark px-2 py-1" id="m_kode_indikator">-</span>
                            </div>
                            <div class="col-md-9">
                                <small class="text-muted d-block">Nama Indikator Kinerja:</small>
                                <strong class="text-dark" id="m_nama_indikator">-</strong>
                            </div>
                            <div class="col-md-12 mt-2 pt-2 border-top">
                                <small class="text-muted d-block">Sasaran Strategis:</small>
                                <span class="text-dark font-weight-bold small" id="m_sasaran">-</span>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Target, Realisasi & Skor (Auto Calculation) -->
                    <h6 class="font-weight-bold text-dark mb-2" style="font-size: 0.92rem;">
                        <i class="fas fa-calculator text-primary mr-1"></i> Target, Realisasi & Perhitungan Capaian ({{ strtoupper($activeQuarter) }})
                    </h6>

                    <div class="row mb-3">
                        <div class="col-md-3 mb-2">
                            <label class="small font-weight-bold text-muted">Target Periode</label>
                            <input type="number" step="any" name="target_angka" id="m_target_angka" class="form-control form-control-sm font-weight-bold" oninput="calcModalScore()" required>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="small font-weight-bold text-muted">Realisasi Aktual <span class="text-danger">*</span></label>
                            <input type="number" step="any" name="realisasi_angka" id="m_realisasi_angka" class="form-control form-control-sm font-weight-bold text-primary" oninput="calcModalScore()" required>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="small font-weight-bold text-muted">Persentase Capaian</label>
                            <div class="input-group input-group-sm">
                                <input type="text" id="m_capaian_preview" class="form-control font-weight-bold bg-light" readonly>
                                <div class="input-group-append"><span class="input-group-text">%</span></div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="small font-weight-bold text-muted">Skor BSC (Bobot <span id="m_bobot_val">0</span>%)</label>
                            <input type="text" id="m_skor_preview" class="form-control form-control-sm font-weight-bold bg-light text-success" readonly>
                        </div>
                    </div>

                    <!-- Section 3: Unggah Evidence / Bukti Dukung (Mockup Image 6) -->
                    <h6 class="font-weight-bold text-dark mb-2" style="font-size: 0.92rem;">
                        <i class="fas fa-paperclip text-info mr-1"></i> Bukti Dukung Kinerja (Evidence)
                    </h6>
                    <div class="form-group mb-3">
                        <div class="custom-file">
                            <input type="file" name="file_bukti" class="custom-file-input" id="m_file_bukti" onchange="previewFileName(this)">
                            <label class="custom-file-label" for="m_file_bukti" id="m_file_label">Pilih file bukti (PDF, DOCX, XLSX, JPG max 10MB)...</label>
                        </div>
                        <div id="m_existing_file" class="mt-2" style="display: none;">
                            <span class="small text-muted">File terlampir saat ini:</span>
                            <a href="#" id="m_file_link" target="_blank" class="badge badge-light border text-primary ml-1 px-2 py-1">
                                <i class="fas fa-download mr-1 text-danger"></i> Unduh File Bukti
                            </a>
                        </div>
                    </div>

                    <!-- Section 4: Analisis Capaian, Kendala & Rencana Tindak Lanjut -->
                    <h6 class="font-weight-bold text-dark mb-2" style="font-size: 0.92rem;">
                        <i class="fas fa-clipboard-list text-warning mr-1"></i> Analisis Kinerja & Kendala
                    </h6>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="small font-weight-bold text-muted">Analisis Capaian / Faktor Pendukung</label>
                            <textarea name="analisis_capaian" id="m_analisis" class="form-control form-control-sm" rows="3" placeholder="Faktor pendorong tercapainya target..."></textarea>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="small font-weight-bold text-muted">Kendala yang Dihadapi (Jika Ada)</label>
                            <textarea name="kendala" id="m_kendala" class="form-control form-control-sm" rows="3" placeholder="Hambatan operasional atau teknis..."></textarea>
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="small font-weight-bold text-muted">Rencana Tindak Lanjut Segera (RTL)</label>
                            <textarea name="rencana_tindak_lanjut" id="m_rtl" class="form-control form-control-sm" rows="2" placeholder="Langkah korektif / percepatan untuk triwulan berikutnya..."></textarea>
                        </div>
                    </div>

                    <div class="custom-control custom-switch mt-2">
                        <input type="checkbox" class="custom-control-input" id="m_target_terkunci" name="target_terkunci" value="1">
                        <label class="custom-control-label small font-weight-bold text-dark" for="m_target_terkunci">
                            <i class="fas fa-lock text-muted mr-1"></i> Kunci Target & Realisasi (Hanya dapat diubah setelah dibuka pimpinan)
                        </label>
                    </div>
                </div>

                <div class="modal-footer bg-light d-flex justify-content-between">
                    <button type="button" class="btn btn-sm btn-light border" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-sm btn-primary" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary); font-weight: 600;">
                        <i class="fas fa-save mr-1"></i> Simpan Realisasi & Bukti Dukung
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL RINCIAN KONTRIBUTOR PEGAWAI (Mockup Halaman 1 Screen 5)             -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalKontributor" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, var(--tsu-primary), #0284c7);">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-users mr-2"></i>Rincian Kontribusi Pegawai ke KPI Unit
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body p-4">
                <!-- Info Indikator -->
                <div class="p-3 mb-3 rounded" style="background: #f8fafc; border: 1px solid var(--tsu-border);">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge badge-light border font-weight-bold text-dark px-2 py-1" id="km_indikator_kode" style="font-family: monospace;">-</span>
                        <span class="badge badge-info" id="km_unit_nama">-</span>
                    </div>
                    <h6 class="font-weight-bold text-dark mb-1" id="km_indikator_nama">-</h6>
                    <div class="small text-muted">
                        Target Unit: <strong class="text-dark" id="km_target_unit">-</strong> &bull; Realisasi Saat Ini: <strong class="text-primary" id="km_realisasi_unit">-</strong>
                    </div>
                </div>

                <!-- 3 Mini Stats -->
                <div class="row mb-3 text-center">
                    <div class="col-4">
                        <div class="p-2 border rounded bg-white">
                            <div class="small text-muted font-weight-bold">TOTAL KONTRIBUTOR</div>
                            <div class="h5 font-weight-bold text-dark mb-0" id="km_total_pegawai">0</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 border rounded bg-white">
                            <div class="small text-muted font-weight-bold">TERVALIDASI ATASAN</div>
                            <div class="h5 font-weight-bold text-success mb-0" id="km_verified_count">0</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 border rounded bg-white">
                            <div class="small text-muted font-weight-bold">KONSOLIDASI CAPAIAN</div>
                            <div class="h5 font-weight-bold text-primary mb-0" id="km_konsolidasi_val">0</div>
                        </div>
                    </div>
                </div>

                <!-- Tabel Kontributor -->
                <div class="table-responsive">
                    <table class="table table-sm table-bordered tsu-kpi-table mb-0">
                        <thead>
                            <tr class="bg-light">
                                <th width="35" class="text-center">No</th>
                                <th>Nama Pegawai & Posisi</th>
                                <th width="100" class="text-center">Target</th>
                                <th width="100" class="text-center">Realisasi</th>
                                <th width="90" class="text-center">Capaian</th>
                                <th width="120" class="text-center">Status</th>
                                <th width="80" class="text-center">Bukti</th>
                            </tr>
                        </thead>
                        <tbody id="km_kontributor_tbody">
                            <tr>
                                <td colspan="7" class="text-center py-3 text-muted">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light justify-content-between">
                <span class="small text-muted"><i class="fas fa-info-circle mr-1"></i> Data konsolidasi otomatis dihitung dari capaian yang telah disetujui atasan.</span>
                <div>
                    <button type="button" class="btn btn-sm btn-light border" data-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-sm btn-success" id="km_btn_sync" onclick="applySyncFromModal()">
                        <i class="fas fa-sync-alt mr-1"></i> Terapkan ke Realisasi Unit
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
let currentModalKpi = null;

$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap4'
    });
});

function previewFileName(input) {
    if (input.files && input.files[0]) {
        $('#m_file_label').text(input.files[0].name);
    }
}

function openDetailRealisasiModal(id) {
    $.get("{{ url('admin/kpi/realisasi') }}/" + id, function(res) {
        if (res.success && res.data) {
            const data = res.data;
            currentModalKpi = data;
            const quarter = "{{ $activeQuarter }}";

            $('#modal_kpi_id').val(data.id);
            $('#modalSubTitle').text('PIC: ' + (data.unit ? data.unit.nama_unit : 'Universitas'));
            $('#m_kode_indikator').text(data.master_indikator ? data.master_indikator.kode_indikator : 'KPI-' + data.id);
            $('#m_nama_indikator').text(data.master_indikator ? data.master_indikator.nama_indikator : 'Indikator Kinerja');
            $('#m_sasaran').text(data.sasaran_strategis || 'Sasaran Kinerja Strategis');

            // Set Target & Realisasi based on quarter
            let targetVal = (quarter === 'all') ? data.target_angka : (data['target_' + quarter] || data.target_angka);
            let realVal = (quarter === 'all') ? data.realisasi_angka : data['realisasi_' + quarter];

            $('#m_target_angka').val(targetVal);
            $('#m_realisasi_angka').val(realVal !== null ? realVal : '');
            $('#m_bobot_val').text(data.bobot || 0);

            $('#m_analisis').val(data.analisis_capaian || '');
            $('#m_kendala').val(data.kendala || '');
            $('#m_rtl').val(data.rencana_tindak_lanjut || '');
            $('#m_target_terkunci').prop('checked', !!data.target_terkunci);

            // Existing file
            let existingFile = (quarter === 'all') ? data.file_bukti : (data['file_bukti_' + quarter] || data.file_bukti);
            if (existingFile) {
                $('#m_existing_file').show();
                $('#m_file_link').attr('href', "{{ asset('storage') }}/" + existingFile);
            } else {
                $('#m_existing_file').hide();
            }

            calcModalScore();
            $('#modalDetailRealisasi').modal('show');
        }
    }).fail(function(err) {
        Swal.fire('Error', 'Gagal memuat data indikator KPI.', 'error');
    });
}

function calcModalScore() {
    const target = parseFloat($('#m_target_angka').val()) || 0;
    const realisasi = parseFloat($('#m_realisasi_angka').val()) || 0;
    const bobot = parseFloat($('#m_bobot_val').text()) || 0;

    let capaian = 0;
    if (target > 0) {
        capaian = (realisasi / target) * 100.0;
    } else if (realisasi > 0) {
        capaian = 100.0;
    }

    const skor = (capaian * bobot) / 100.0;
    $('#m_capaian_preview').val(capaian.toFixed(1));
    $('#m_skor_preview').val(skor.toFixed(1));
}

function submitDetailRealisasi(e) {
    e.preventDefault();
    const id = $('#modal_kpi_id').val();
    const formData = new FormData(document.getElementById('formDetailRealisasi'));

    $.ajax({
        url: "{{ url('admin/kpi/realisasi') }}/" + id + "/store-realisasi",
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
            $('#modalDetailRealisasi').modal('hide');
            Swal.fire({
                icon: 'success',
                title: 'Tersimpan!',
                text: res.message || 'Realisasi KPI berhasil disimpan.',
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

function saveBatchRealisasi() {
    const items = [];
    $('.realisasi-inline-input').each(function() {
        const val = $(this).val();
        if (val !== '') {
            items.push({
                id: $(this).data('id'),
                realisasi: val
            });
        }
    });

    if (items.length === 0) {
        Swal.fire('Info', 'Tidak ada data realisasi yang diubah.', 'info');
        return;
    }

    $.post("{{ route('admin.kpi.realisasi.batch-save') }}", {
        _token: '{{ csrf_token() }}',
        quarter: "{{ $activeQuarter }}",
        items: items
    }, function(res) {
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
        Swal.fire('Gagal', err.responseJSON ? err.responseJSON.message : 'Gagal menyimpan perubahan batch.', 'error');
    });
}

// ==========================================
// KONTRIBUTOR PEGAWAI & KONSOLIDASI OTOMATIS
// ==========================================
let currentModalUnitIndikatorId = null;

function openKontributorModal(id) {
    currentModalUnitIndikatorId = id;
    $('#modalKontributor').modal('show');
    $('#km_kontributor_tbody').html('<tr><td colspan="7" class="text-center py-3 text-muted"><i class="fas fa-spinner fa-spin mr-1"></i> Memuat data kontributor...</td></tr>');

    $.get("{{ url('admin/kpi/realisasi') }}/" + id + "/kontributor", function(res) {
        if (res.success && res.data) {
            const ind = res.data.indikator;
            const code = ind.master_indikator ? (ind.master_indikator.kode_indikator || ('IND-' + ind.id)) : ('IND-' + ind.id);
            const name = ind.master_indikator ? ind.master_indikator.nama_indikator : 'Indikator';
            const unitName = ind.unit ? ind.unit.nama_unit : 'Unit Kerja';

            $('#km_indikator_kode').text(code);
            $('#km_unit_nama').text(unitName);
            $('#km_indikator_nama').text(name);
            $('#km_target_unit').text(ind.target_angka + ' ' + (ind.satuan || ''));
            $('#km_realisasi_unit').text((ind.realisasi_angka !== null ? ind.realisasi_angka : '-') + ' ' + (ind.satuan || ''));

            $('#km_total_pegawai').text(res.data.total_kontributor);
            $('#km_verified_count').text(res.data.verified_count);
            $('#km_konsolidasi_val').text(res.data.konsolidasi_angka + ' ' + (ind.satuan || ''));

            if (res.data.verified_count === 0) {
                $('#km_btn_sync').prop('disabled', true).addClass('disabled').attr('title', 'Belum ada capaian pegawai yang disetujui atasan.');
            } else {
                $('#km_btn_sync').prop('disabled', false).removeClass('disabled').attr('title', 'Terapkan nilai konsolidasi ke unit');
            }

            const list = res.data.kontributor || [];
            if (list.length === 0) {
                $('#km_kontributor_tbody').html('<tr><td colspan="7" class="text-center py-4 text-muted"><i class="fas fa-info-circle mr-1"></i> Belum ada pegawai yang ditugaskan.</td></tr>');
                return;
            }

            let html = '';
            list.forEach((item, idx) => {
                const nipPos = [item.pegawai_nip, item.pegawai_posisi].filter(Boolean).join(' &bull; ');
                const buktiLink = item.file_bukti 
                    ? `<a href="{{ asset('storage') }}/${item.file_bukti}" target="_blank" class="badge badge-light border text-primary px-2 py-1"><i class="fas fa-file-pdf mr-1 text-danger"></i>Lihat</a>`
                    : '<span class="text-muted small">-</span>';
                
                const realStr = item.realisasi_angka !== null ? `<strong>${item.realisasi_angka}</strong> ${item.satuan || ''}` : '<span class="text-muted font-italic">-</span>';
                const capStr = item.capaian_persen !== null ? `<span class="font-weight-bold ${item.capaian_persen >= 100 ? 'text-success' : 'text-primary'}">${item.capaian_persen}%</span>` : '<span class="text-muted font-italic">-</span>';

                html += `<tr>
                    <td class="text-center font-weight-bold text-muted">${idx + 1}</td>
                    <td>
                        <div class="font-weight-bold text-dark">${item.pegawai_nama}</div>
                        <small class="text-muted">${nipPos}</small>
                    </td>
                    <td class="text-center">${item.target_angka} ${item.satuan || ''}</td>
                    <td class="text-center">${realStr}</td>
                    <td class="text-center">${capStr}</td>
                    <td class="text-center">${item.status_badge || '<span class="badge badge-secondary">Draft</span>'}</td>
                    <td class="text-center">${buktiLink}</td>
                </tr>`;
            });

            $('#km_kontributor_tbody').html(html);
        }
    }).fail(function(err) {
        Swal.fire('Gagal', err.responseJSON ? err.responseJSON.message : 'Gagal memuat rincian kontributor.', 'error');
    });
}

function applySyncFromModal() {
    if (!currentModalUnitIndikatorId) return;
    $('#modalKontributor').modal('hide');
    syncKonsolidasi(currentModalUnitIndikatorId);
}

function syncKonsolidasi(id) {
    Swal.fire({
        title: 'Sinkronkan Konsolidasi?',
        text: 'Realisasi unit akan diperbarui secara otomatis dari akumulasi capaian pegawai yang telah disetujui atasan.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Sinkronkan!',
        cancelButtonText: 'Batal'
    }).then((res) => {
        if (res.isConfirmed) {
            $.post("{{ url('admin/kpi/realisasi') }}/" + id + "/sync-konsolidasi", {
                _token: '{{ csrf_token() }}'
            }, function(resp) {
                Swal.fire({
                    icon: 'success',
                    title: 'Tersinkronisasi!',
                    text: resp.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.reload();
                });
            }).fail(function(err) {
                Swal.fire('Gagal', err.responseJSON ? err.responseJSON.message : 'Gagal sinkronisasi data.', 'error');
            });
        }
    });
}
</script>
@endsection
