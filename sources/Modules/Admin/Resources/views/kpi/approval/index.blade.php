@extends('system::template.admin.header')

@section('title', 'Validasi dan Persetujuan KPI')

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

        /* 5 Stat Cards Grid (Image 8) */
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

        .c-app-1 .tsu-kpi-stat-card__icon-box { background: rgba(9, 75, 84, 0.1); color: #094b54; }
        .c-app-2 .tsu-kpi-stat-card__icon-box { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
        .c-app-3 .tsu-kpi-stat-card__icon-box { background: rgba(2, 132, 199, 0.1); color: #0284c7; }
        .c-app-4 .tsu-kpi-stat-card__icon-box { background: rgba(16, 185, 129, 0.1); color: #10b981; }
        .c-app-5 .tsu-kpi-stat-card__icon-box { background: rgba(239, 68, 68, 0.1); color: #dc2626; }

        /* Nav Tabs Style */
        .tsu-approval-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 1.25rem;
            flex-wrap: wrap;
        }

        .approval-tab-btn {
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

        .approval-tab-btn:hover {
            background: #f1f5f9;
            color: var(--tsu-primary);
        }

        .approval-tab-btn.active {
            background: var(--tsu-primary);
            color: #ffffff;
            border-color: var(--tsu-primary);
            box-shadow: 0 4px 10px rgba(9, 75, 84, 0.25);
        }

        /* Submission List Rows (Image 8) */
        .sub-row {
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .sub-row:hover {
            background-color: #f8fafc;
        }

        .sub-row.active {
            background-color: #f0fdfa !important;
            border-left: 3px solid var(--tsu-primary);
        }

        .unit-avatar-badge {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
        }

        /* Review Drawer Card (Image 7 & 8) */
        .review-panel-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid var(--tsu-border);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            position: sticky;
            top: 15px;
            overflow: hidden;
        }

        .review-panel-header {
            padding: 1rem 1.25rem;
            background: #ffffff;
            border-bottom: 1px solid var(--tsu-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sub-nav-tabs .nav-link {
            border: none;
            color: #64748b;
            font-weight: 600;
            padding: 0.6rem 0.9rem;
            font-size: 0.82rem;
            border-radius: 6px;
        }

        .sub-nav-tabs .nav-link.active {
            color: var(--tsu-primary);
            background: rgba(9, 75, 84, 0.08);
            font-weight: 700;
        }

        /* Stepper Alur Persetujuan (Mockup Image 7) */
        .approval-stepper {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 1.5rem 0 1rem;
        }

        .approval-stepper::before {
            content: '';
            position: absolute;
            top: 16px;
            left: 12%;
            right: 12%;
            height: 2px;
            background: #e2e8f0;
            z-index: 1;
        }

        .stepper-item {
            position: relative;
            z-index: 2;
            text-align: center;
            flex: 1;
        }

        .stepper-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #f1f5f9;
            color: #64748b;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 6px;
            border: 2px solid #ffffff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.06);
            font-size: 0.78rem;
        }

        .stepper-item.completed .stepper-circle {
            background: #10b981;
            color: #ffffff;
        }

        .stepper-item.active .stepper-circle {
            background: var(--tsu-primary);
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(9, 75, 84, 0.3);
        }

        .stepper-label {
            font-size: 0.72rem;
            font-weight: 700;
            color: #64748b;
        }

        .stepper-item.completed .stepper-label,
        .stepper-item.active .stepper-label {
            color: var(--tsu-primary);
        }

        .delta-box {
            background: #f8fafc;
            border: 1px solid var(--tsu-border);
            border-radius: 10px;
            padding: 0.85rem;
            text-align: center;
        }
    </style>
@endsection

@section('content')
<div class="content-header p-0 mb-3">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-7">
                <h1 class="m-0 font-weight-bold" style="color: var(--tsu-primary); font-size: 1.45rem;">
                    <i class="fas fa-check-double mr-2"></i>Validasi dan Persetujuan KPI
                </h1>
                <small class="text-muted">Pemeriksaan, validasi, dan persetujuan dokumen KPI Rektor dan unit kerja</small>
            </div>
            <div class="col-sm-5 text-sm-right mt-2 mt-sm-0">
                <a href="{{ route('admin.kpi.laporan.index') }}" class="btn btn-sm btn-outline-primary mr-1" style="border-radius: 6px; font-weight: 600;">
                    <i class="fas fa-download mr-1"></i> Unduh Rekap
                </a>
                <button type="button" class="btn btn-sm btn-light border" onclick="window.location.reload();" style="border-radius: 6px;">
                    <i class="fas fa-sync-alt mr-1"></i> Refresh
                </button>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <!-- 5 Metrik Ringkasan Approval (Mockup Image 8) -->
        <div class="tsu-kpi-stat-grid-5">
            <!-- 1. Total Pengajuan -->
            <div class="tsu-kpi-stat-card c-app-1">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <span class="badge badge-light border text-muted" style="font-size: 0.72rem;">Tahun {{ optional($currentPeriode)->tahun ?? '2027' }}</span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val">{{ $totalPengajuan }}</div>
                    <div class="tsu-kpi-stat-card__label">Total Pengajuan</div>
                </div>
            </div>

            <!-- 2. Menunggu Validasi -->
            <div class="tsu-kpi-stat-card c-app-2">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <span class="badge badge-warning text-dark" style="font-size: 0.72rem;">Tahap 1</span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val" style="color: #d97706;">{{ $menungguValidasi }}</div>
                    <div class="tsu-kpi-stat-card__label">Menunggu Validasi</div>
                </div>
            </div>

            <!-- 3. Menunggu Persetujuan -->
            <div class="tsu-kpi-stat-card c-app-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <span class="badge badge-info" style="font-size: 0.72rem;">Rektorat</span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val" style="color: #0284c7;">{{ $menungguPersetujuan }}</div>
                    <div class="tsu-kpi-stat-card__label">Menunggu Persetujuan</div>
                </div>
            </div>

            <!-- 4. Disetujui -->
            <div class="tsu-kpi-stat-card c-app-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <span class="badge badge-success" style="font-size: 0.72rem;">Terkunci</span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val" style="color: #059669;">{{ $disetujui }}</div>
                    <div class="tsu-kpi-stat-card__label">Disetujui</div>
                </div>
            </div>

            <!-- 5. Ditolak / Revisi -->
            <div class="tsu-kpi-stat-card c-app-5">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="tsu-kpi-stat-card__icon-box">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <span class="badge badge-danger" style="font-size: 0.72rem;">Tinjau Ulang</span>
                </div>
                <div>
                    <div class="tsu-kpi-stat-card__val" style="color: #dc2626;">{{ $ditolakRevisi }}</div>
                    <div class="tsu-kpi-stat-card__label">Ditolak / Revisi</div>
                </div>
            </div>
        </div>

        <!-- Tab Navigasi Persetujuan (Mockup Image 8) -->
        <div class="tsu-approval-tabs">
            <a href="{{ route('admin.kpi.approval.index', array_merge(request()->query(), ['tab' => 'pengajuan'])) }}" 
               class="approval-tab-btn {{ $activeTab === 'pengajuan' ? 'active' : '' }}">
                <i class="fas fa-tasks mr-1"></i> Daftar Pengajuan ({{ $totalPengajuan }})
            </a>
            <a href="{{ route('admin.kpi.approval.index', array_merge(request()->query(), ['tab' => 'riwayat'])) }}" 
               class="approval-tab-btn {{ $activeTab === 'riwayat' ? 'active' : '' }}">
                <i class="fas fa-history mr-1"></i> Riwayat Persetujuan
            </a>
            <a href="{{ route('admin.kpi.approval.index', array_merge(request()->query(), ['tab' => 'notifikasi'])) }}" 
               class="approval-tab-btn {{ $activeTab === 'notifikasi' ? 'active' : '' }}">
                <i class="fas fa-bell mr-1"></i> Notifikasi Persetujuan ({{ $menungguValidasi + $menungguPersetujuan }})
            </a>
        </div>

        <!-- Filter Bar -->
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('admin.kpi.approval.index') }}" id="filterApprovalForm" class="row align-items-center">
                    <input type="hidden" name="tab" value="{{ $activeTab }}">

                    <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-building mr-1"></i> Unit / Penanggung Jawab</label>
                        <select name="unit_id" class="form-control form-control-sm select2" onchange="document.getElementById('filterApprovalForm').submit();">
                            <option value="all" {{ $selectedUnitId == 'all' || !$selectedUnitId ? 'selected' : '' }}>Semua Unit</option>
                            @foreach($units as $u)
                                <option value="{{ $u->id }}" {{ $selectedUnitId == $u->id ? 'selected' : '' }}>
                                    {{ $u->nama_unit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-check-circle mr-1"></i> Status Persetujuan</label>
                        <select name="status" class="form-control form-control-sm select2" onchange="document.getElementById('filterApprovalForm').submit();">
                            <option value="all" {{ $selectedStatus == 'all' || !$selectedStatus ? 'selected' : '' }}>Semua Status</option>
                            <option value="submitted" {{ $selectedStatus == 'submitted' ? 'selected' : '' }}>Menunggu Validasi</option>
                            <option value="verified_admin" {{ $selectedStatus == 'verified_admin' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                            <option value="approved" {{ $selectedStatus == 'approved' ? 'selected' : '' }}>Disetujui</option>
                            <option value="revision_needed" {{ $selectedStatus == 'revision_needed' ? 'selected' : '' }}>Perlu Revisi</option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-calendar-alt mr-1"></i> Periode</label>
                        <select name="periode_id" class="form-control form-control-sm select2" onchange="document.getElementById('filterApprovalForm').submit();">
                            @foreach($periodes as $p)
                                <option value="{{ $p->id }}" {{ $currentPeriode && $currentPeriode->id == $p->id ? 'selected' : '' }}>
                                    Tahun {{ $p->tahun }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-8 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-search mr-1"></i> Cari Pengajuan</label>
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari dokumen, unit, atau indikator..." value="{{ $search }}">
                    </div>

                    <div class="col-lg-1 col-md-4 align-self-end">
                        <button type="submit" class="btn btn-sm btn-primary btn-block" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary);">
                            <i class="fas fa-filter"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Split Content (Left Table + Right Review Drawer - Mockup Image 8 & Image 7) -->
        <div class="row">
            
            <!-- KOLOM KIRI: Daftar Pengajuan / Tabel Submisi (col-lg-7) -->
            <div class="col-lg-7 mb-3">
                <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table tsu-kpi-table mb-0" id="tableSubmissions">
                                <thead>
                                    <tr>
                                        <th width="40" class="text-center">No.</th>
                                        <th>Unit / Penanggung Jawab</th>
                                        <th>Dokumen KPI</th>
                                        <th width="140">Tgl Pengajuan</th>
                                        <th width="140" class="text-center">Status</th>
                                        <th width="40" class="text-center"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $avatarColors = ['#0284c7', '#7c3aed', '#ec4899', '#059669', '#d97706', '#475569'];
                                    @endphp
                                    @forelse($submissions as $i => $sub)
                                        @php
                                            $uCode = $sub->level_kpi === 'rektor' ? 'REK' : ($sub->unit ? strtoupper(substr($sub->unit->nama_unit, 0, 3)) : 'UNT');
                                            $color = $avatarColors[$i % count($avatarColors)];
                                            $isActiveRow = ($activeItem && $activeItem->id === $sub->id);
                                        @endphp
                                        <tr class="sub-row {{ $isActiveRow ? 'active' : '' }}" onclick="selectSubmission({{ $sub->id }}, this)">
                                            <td class="text-center font-weight-bold text-muted">{{ $i + 1 }}.</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="unit-avatar-badge mr-2" style="background-color: {{ $color }};">
                                                        {{ $uCode }}
                                                    </div>
                                                    <div>
                                                        <div class="font-weight-bold text-dark" style="font-size: 0.85rem;">
                                                            {{ $sub->level_kpi === 'rektor' ? 'Rektorat (Universitas)' : (optional($sub->unit)->nama_unit ?? 'Unit Kerja') }}
                                                        </div>
                                                        <small class="text-muted">{{ Str::limit($sub->sasaran_strategis ?? 'Penanggung Jawab Kinerja', 28) }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="font-weight-bold text-dark small">
                                                    <i class="fas fa-file-alt text-primary mr-1"></i>
                                                    {{ optional($sub->masterIndikator)->kode_indikator ?? 'KPI-'.$sub->id }}
                                                </div>
                                                <small class="text-muted">
                                                    {{ Str::limit(optional($sub->masterIndikator)->nama_indikator, 25) }} &bull; Bobot {{ $sub->bobot }}%
                                                </small>
                                            </td>
                                            <td>
                                                <small class="text-muted d-block">{{ $sub->created_at ? $sub->created_at->format('d M Y, H:i') : '-' }}</small>
                                            </td>
                                            <td class="text-center">
                                                @if($sub->status_approval === 'approved')
                                                    <span class="badge badge-success px-2 py-1 font-weight-bold">
                                                        <i class="fas fa-check-circle mr-1"></i> Disetujui
                                                    </span>
                                                @elseif($sub->status_approval === 'verified_admin')
                                                    <span class="badge badge-info px-2 py-1 font-weight-bold">
                                                        <i class="fas fa-user-check mr-1"></i> Menunggu Persetujuan
                                                    </span>
                                                @elseif($sub->status_approval === 'revision_needed')
                                                    <span class="badge badge-danger px-2 py-1 font-weight-bold">
                                                        <i class="fas fa-undo mr-1"></i> Perlu Revisi
                                                    </span>
                                                @else
                                                    <span class="badge badge-warning text-dark px-2 py-1 font-weight-bold">
                                                        <i class="fas fa-hourglass-half mr-1"></i> Menunggu Validasi
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-center text-muted">
                                                <i class="fas fa-chevron-right"></i>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">
                                                <i class="fas fa-check-circle text-success mr-1"></i> Tidak ada pengajuan KPI pada status ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: Sliding Drawer / Detail Review Panel (col-lg-5 - Mockup Image 7 & 8) -->
            <div class="col-lg-5 mb-3">
                <div class="review-panel-card">
                    
                    <!-- Header Drawer (Image 8) -->
                    <div class="review-panel-header">
                        <div class="d-flex align-items-center">
                            <span class="badge badge-primary px-2 py-1 mr-2 font-weight-bold" id="r_unit_badge" style="font-size: 0.82rem;">
                                {{ $activeItem ? ($activeItem->level_kpi === 'rektor' ? 'REK' : 'UNIT') : 'WR1' }}
                            </span>
                            <div>
                                <h6 class="font-weight-bold text-dark mb-0" id="r_title" style="font-size: 0.95rem;">
                                    {{ $activeItem ? (optional($activeItem->masterIndikator)->kode_indikator . ' - ' . Str::limit(optional($activeItem->masterIndikator)->nama_indikator, 24)) : 'KPI WR 1 Tahun 2027' }}
                                </h6>
                                <small class="text-muted" id="r_unit_name">
                                    {{ $activeItem ? ($activeItem->level_kpi === 'rektor' ? 'Rektorat (Universitas)' : optional($activeItem->unit)->nama_unit) : 'Wakil Rektor 1 - Bidang Akademik' }}
                                </small>
                            </div>
                        </div>
                        <span class="badge badge-light border text-muted px-2 py-1" id="r_status_badge">
                            {{ $activeItem ? strtoupper($activeItem->status_approval) : 'SUBMITTED' }}
                        </span>
                    </div>

                    <!-- 3 Sub-tabs inside Detail Drawer -->
                    <div class="px-3 pt-2 bg-light border-bottom">
                        <ul class="nav nav-pills sub-nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="pill" href="#p_detail">Detail Pengajuan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="pill" href="#p_review">Review Target & Evidence</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="pill" href="#p_history">Alur & Riwayat</a>
                            </li>
                        </ul>
                    </div>

                    <div class="card-body p-3">
                        <div class="tab-content">
                            
                            <!-- Tab 1: Detail Pengajuan (Mockup Image 8) -->
                            <div class="tab-pane fade show active" id="p_detail">
                                <table class="table table-sm table-borderless mb-3 small">
                                    <tr>
                                        <td width="40%" class="text-muted"><i class="fas fa-calendar mr-1"></i> Periode Kinerja:</td>
                                        <td class="font-weight-bold text-dark" id="d_periode">{{ optional($currentPeriode)->tahun ?? '2027' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted"><i class="fas fa-clock mr-1"></i> Tanggal Pengajuan:</td>
                                        <td class="font-weight-bold text-dark" id="d_date">{{ $activeItem && $activeItem->created_at ? $activeItem->created_at->format('d M Y, H:i') : '16 Jan 2027, 10:24' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted"><i class="fas fa-tasks mr-1"></i> Bobot Indikator:</td>
                                        <td class="font-weight-bold text-success" id="d_bobot">{{ $activeItem ? $activeItem->bobot : '15' }}%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted"><i class="fas fa-bullseye mr-1"></i> Target Usulan:</td>
                                        <td class="font-weight-bold text-primary" id="d_target">{{ $activeItem ? ($activeItem->target_angka . ' ' . $activeItem->satuan) : '95%' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted"><i class="fas fa-paperclip mr-1"></i> Bukti Dukung:</td>
                                        <td id="d_attachment">
                                            @if($activeItem && $activeItem->file_bukti)
                                                <a href="{{ asset('storage/' . $activeItem->file_bukti) }}" target="_blank" class="btn btn-xs btn-outline-primary" style="border-radius: 4px;">
                                                    <i class="fas fa-eye mr-1"></i> Lihat Lampiran
                                                </a>
                                            @else
                                                <span class="badge badge-light border text-muted">Belum ada lampiran</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>

                                <div class="form-group mb-3">
                                    <label class="small font-weight-bold text-muted mb-1"><i class="fas fa-comment mr-1"></i> Catatan / Justifikasi Pengusulan:</label>
                                    <div class="alert alert-light border small text-dark p-2 mb-0" id="d_catatan" style="line-height: 1.4;">
                                        {{ $activeItem && $activeItem->catatan_validasi ? $activeItem->catatan_validasi : 'Usulan indikator telah disesuaikan dengan sasaran strategis universitas dan siap untuk divalidasi.' }}
                                    </div>
                                </div>
                            </div>

                            <!-- Tab 2: Review Komparasi & Evidence (Mockup Image 7) -->
                            <div class="tab-pane fade" id="p_review">
                                <!-- Ringkasan Indikator -->
                                <div class="border rounded p-2 mb-3 bg-light small">
                                    <div class="font-weight-bold text-dark mb-1" id="r_indikator_nama">
                                        {{ $activeItem ? optional($activeItem->masterIndikator)->nama_indikator : 'Tingkat kepuasan mahasiswa terhadap layanan akademik' }}
                                    </div>
                                    <div class="text-muted font-italic" id="r_indikator_formula">
                                        Formula: {{ $activeItem ? ($activeItem->formula_pengukuran ?: '-') : '(Jumlah responden puas / Total responden) * 100%' }}
                                    </div>
                                </div>

                                <!-- Perbandingan Target (Image 7) -->
                                <label class="small font-weight-bold text-dark mb-1"><i class="fas fa-chart-line mr-1 text-primary"></i> Perbandingan Target</label>
                                <div class="row mb-3">
                                    <div class="col-5">
                                        <div class="delta-box">
                                            <small class="text-muted d-block">Target Lama</small>
                                            <span class="font-weight-bold text-dark" style="font-size: 1.25rem;">76%</span>
                                        </div>
                                    </div>
                                    <div class="col-2 text-center pt-3">
                                        <i class="fas fa-arrow-right text-muted"></i>
                                    </div>
                                    <div class="col-5">
                                        <div class="delta-box" style="background: #f0fdf4; border-color: #bbf7d0;">
                                            <small class="text-success d-block font-weight-bold">Usulan Baru</small>
                                            <span class="font-weight-bold text-success" id="r_target_usulan" style="font-size: 1.25rem;">
                                                {{ $activeItem ? ($activeItem->target_angka . '%') : '95%' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Dampak & Kesesuaian -->
                                <div class="d-flex justify-content-between p-2 rounded border mb-3 bg-white small">
                                    <div class="text-center border-right pr-2 flex-fill">
                                        <div class="font-weight-bold text-primary" id="r_dampak_bobot">{{ $activeItem ? $activeItem->bobot : 15 }}%</div>
                                        <small class="text-muted">Bobot Scorecard</small>
                                    </div>
                                    <div class="text-center border-right px-2 flex-fill">
                                        <div class="text-success font-weight-bold"><i class="fas fa-check-circle"></i> Sinkron</div>
                                        <small class="text-muted">Renstra TSU</small>
                                    </div>
                                    <div class="text-center pl-2 flex-fill">
                                        <div class="text-success font-weight-bold"><i class="fas fa-check-circle"></i> Selaras</div>
                                        <small class="text-muted">KPI Unit</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab 3: Alur & Riwayat (Mockup Image 7 & 8) -->
                            <div class="tab-pane fade" id="p_history">
                                <!-- Stepper Alur Persetujuan (Image 7) -->
                                <label class="small font-weight-bold text-dark mb-1"><i class="fas fa-project-diagram mr-1 text-primary"></i> Alur Persetujuan</label>
                                <div class="approval-stepper mb-3">
                                    <div class="stepper-item completed">
                                        <div class="stepper-circle"><i class="fas fa-check"></i></div>
                                        <div class="stepper-label">Disusun Unit</div>
                                    </div>
                                    <div class="stepper-item {{ $activeItem && in_array($activeItem->status_approval, ['verified_admin', 'approved']) ? 'completed' : 'active' }}">
                                        <div class="stepper-circle">
                                            @if($activeItem && in_array($activeItem->status_approval, ['verified_admin', 'approved']))
                                                <i class="fas fa-check"></i>
                                            @else
                                                2
                                            @endif
                                        </div>
                                        <div class="stepper-label">Dicek SDM</div>
                                    </div>
                                    <div class="stepper-item {{ $activeItem && $activeItem->status_approval === 'approved' ? 'completed' : '' }}">
                                        <div class="stepper-circle">
                                            @if($activeItem && $activeItem->status_approval === 'approved')
                                                <i class="fas fa-check"></i>
                                            @else
                                                3
                                            @endif
                                        </div>
                                        <div class="stepper-label">Review Rektor</div>
                                    </div>
                                    <div class="stepper-item {{ $activeItem && $activeItem->target_terkunci ? 'completed' : '' }}">
                                        <div class="stepper-circle"><i class="fas fa-lock"></i></div>
                                        <div class="stepper-label">Final Terkunci</div>
                                    </div>
                                </div>

                                <!-- Riwayat Komentar & Audit Trail -->
                                <label class="small font-weight-bold text-dark mb-1"><i class="fas fa-history mr-1 text-muted"></i> Log Audit Trail</label>
                                <div class="border rounded p-2" style="max-height: 180px; overflow-y: auto; background: #fafafa;">
                                    @forelse($auditTrails as $trail)
                                        <div class="border-bottom pb-2 mb-2 small">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <strong class="text-primary">{{ optional($trail->user)->nama ?? 'Administrator' }}</strong>
                                                <small class="text-muted">{{ $trail->created_at->format('d/m/Y H:i') }}</small>
                                            </div>
                                            <span class="badge badge-light border text-dark">{{ strtoupper($trail->action) }}</span>
                                            <span class="text-muted ml-1">{{ $trail->catatan ?: '-' }}</span>
                                        </div>
                                    @empty
                                        <small class="text-muted d-block text-center py-2">Belum ada riwayat aktivitas.</small>
                                    @endforelse
                                </div>
                            </div>

                        </div>

                        <!-- Action Buttons Bottom (Mockup Image 8 & Image 7) -->
                        <div class="pt-3 border-top mt-3">
                            <label class="small font-weight-bold text-dark d-block mb-2">
                                <i class="fas fa-stamp mr-1 text-primary"></i> Aksi Validasi & Persetujuan
                            </label>
                            <div class="d-flex" style="gap: 8px;">
                                <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold flex-fill" onclick="triggerValidate()">
                                    <i class="fas fa-check mr-1"></i> Validasi SDM
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger font-weight-bold flex-fill" onclick="triggerRevisionModal()">
                                    <i class="fas fa-undo mr-1"></i> Minta Revisi
                                </button>
                                <button type="button" class="btn btn-sm btn-success font-weight-bold flex-fill" onclick="triggerApprove()">
                                    <i class="fas fa-check-double mr-1"></i> Setujui
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- Modal Minta Revisi -->
<div class="modal fade" id="modalMintaRevisi" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-undo mr-2"></i>Kembalikan untuk Revisi</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form id="formMintaRevisi" onsubmit="submitRevision(event)">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-light border small text-dark mb-3">
                        Tuliskan catatan perbaikan atau data dukung yang belum lengkap agar dapat diperbaiki oleh unit pengusul.
                    </div>
                    <div class="form-group mb-0">
                        <label class="font-weight-bold small text-dark">Catatan / Poin Revisi <span class="text-danger">*</span></label>
                        <textarea name="catatan" id="revision_notes" class="form-control form-control-sm" rows="4" placeholder="Contoh: Bukti dukung target Q3 belum melampirkan laporan kepuasan resmi..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-light border" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-danger font-weight-bold">
                        <i class="fas fa-paper-plane mr-1"></i> Kirim Permintaan Revisi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('assets/adminlte/plugins/select2/js/select2.full.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let selectedKpiId = {{ $activeItem ? $activeItem->id : 'null' }};

$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap4'
    });
});

function selectSubmission(id, rowEl) {
    selectedKpiId = id;
    $('.sub-row').removeClass('active');
    $(rowEl).addClass('active');

    // Fetch review data via AJAX
    $.get("{{ url('admin/kpi/approval') }}/" + id + "/review", function(res) {
        if (res.success && res.data) {
            const data = res.data;
            const uCode = data.level_kpi === 'rektor' ? 'REK' : (data.unit ? data.unit.nama_unit.substring(0, 3).toUpperCase() : 'UNT');
            const uName = data.level_kpi === 'rektor' ? 'Rektorat (Universitas)' : (data.unit ? data.unit.nama_unit : 'Unit Kerja');
            const kCode = data.master_indikator ? data.master_indikator.kode_indikator : 'KPI-' + data.id;
            const kName = data.master_indikator ? data.master_indikator.nama_indikator : 'Indikator Kinerja';

            $('#r_unit_badge').text(uCode);
            $('#r_title').text(kCode + ' - ' + kName.substring(0, 24));
            $('#r_unit_name').text(uName);
            $('#r_status_badge').text(data.status_approval.toUpperCase());

            $('#d_bobot').text((data.bobot || 0) + '%');
            $('#d_target').text((data.target_angka || 0) + ' ' + (data.satuan || '%'));
            $('#d_catatan').text(data.catatan_validasi || 'Usulan indikator telah disesuaikan dengan sasaran strategis universitas.');

            $('#r_indikator_nama').text(kName);
            $('#r_indikator_formula').text('Formula: ' + (data.formula_pengukuran || '-'));
            $('#r_target_usulan').text((data.target_angka || 0) + (data.satuan || '%'));
            $('#r_dampak_bobot').text((data.bobot || 0) + '%');

            if (data.file_bukti) {
                $('#d_attachment').html('<a href="{{ asset('storage') }}/' + data.file_bukti + '" target="_blank" class="btn btn-xs btn-outline-primary"><i class="fas fa-eye mr-1"></i> Lihat Lampiran</a>');
            } else {
                $('#d_attachment').html('<span class="badge badge-light border text-muted">Belum ada lampiran</span>');
            }
        }
    });
}

function triggerValidate() {
    if (!selectedKpiId) return;
    Swal.fire({
        title: 'Validasi Pengajuan KPI?',
        text: 'Dokumen akan divalidasi dan diteruskan ke Rektor untuk pengesahan.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#094b54',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Validasi!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("{{ url('admin/kpi/approval') }}/" + selectedKpiId + "/validate", {
                _token: '{{ csrf_token() }}'
            }, function(res) {
                Swal.fire('Tervalidasi!', res.message, 'success').then(() => {
                    window.location.reload();
                });
            }).fail(function(err) {
                Swal.fire('Gagal', err.responseJSON ? err.responseJSON.message : 'Gagal memproses validasi.', 'error');
            });
        }
    });
}

function triggerApprove() {
    if (!selectedKpiId) return;
    Swal.fire({
        title: 'Sahkan & Setujui KPI?',
        text: 'Dokumen KPI akan resmi disahkan oleh Rektor dan target otomatis terkunci.',
        icon: 'success',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Setujui & Sahkan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("{{ url('admin/kpi/approval') }}/" + selectedKpiId + "/approve", {
                _token: '{{ csrf_token() }}'
            }, function(res) {
                Swal.fire('Disetujui!', res.message, 'success').then(() => {
                    window.location.reload();
                });
            }).fail(function(err) {
                Swal.fire('Gagal', err.responseJSON ? err.responseJSON.message : 'Gagal menyetujui KPI.', 'error');
            });
        }
    });
}

function triggerRevisionModal() {
    if (!selectedKpiId) return;
    $('#revision_notes').val('');
    $('#modalMintaRevisi').modal('show');
}

function submitRevision(e) {
    e.preventDefault();
    if (!selectedKpiId) return;

    const notes = $('#revision_notes').val();
    $.post("{{ url('admin/kpi/approval') }}/" + selectedKpiId + "/request-revision", {
        _token: '{{ csrf_token() }}',
        catatan: notes
    }, function(res) {
        $('#modalMintaRevisi').modal('hide');
        Swal.fire('Revisi Terkirim!', res.message, 'warning').then(() => {
            window.location.reload();
        });
    }).fail(function(err) {
        Swal.fire('Gagal', err.responseJSON ? err.responseJSON.message : 'Gagal mengirim revisi.', 'error');
    });
}
</script>
@endsection
