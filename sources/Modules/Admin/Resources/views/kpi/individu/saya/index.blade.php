@extends('system::template.admin.header')

@section('title', 'KPI Individu – KPI Saya')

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

        /* 5 Stat Cards Grid (Mockup Page 2) */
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
            width: 46px;
            height: 46px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .tsu-stat-card-m__val {
            font-size: 1.65rem;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 0.15rem;
        }

        .tsu-stat-card-m__label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--tsu-text-muted);
            margin-bottom: 0;
        }

        /* Nav Tabs Style (Mockup Page 2) */
        .tsu-kpi-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 0;
            flex-wrap: wrap;
        }

        .kpi-tab-btn {
            border: 1px solid transparent;
            background: transparent;
            color: #64748b;
            padding: 0.6rem 1.1rem;
            font-weight: 700;
            font-size: 0.85rem;
            transition: all 0.15s ease;
            text-decoration: none !important;
            border-bottom: 3px solid transparent;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .kpi-tab-btn:hover {
            color: var(--tsu-primary);
        }

        .kpi-tab-btn.active {
            color: var(--tsu-primary);
            border-bottom-color: var(--tsu-primary);
            background: #ffffff;
        }

        /* Modern KPI Table */
        .tsu-kpi-table thead th {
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

        .tsu-kpi-table tbody td {
            padding: 0.75rem 0.85rem;
            vertical-align: middle;
            font-size: 0.85rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .tsu-kpi-table tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Right Panel: Profil & Catatan */
        .profil-field-item {
            display: flex;
            margin-bottom: 0.6rem;
            font-size: 0.85rem;
        }
        .profil-field-item__label {
            width: 120px;
            color: var(--tsu-text-muted);
            font-weight: 600;
            flex-shrink: 0;
        }
        .profil-field-item__val {
            color: var(--tsu-text-main);
            font-weight: 700;
            flex-grow: 1;
        }

        /* Stepper Modal (Mockup Page 2 Bottom-Left) */
        .stepper-modal-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 1rem;
        }
        .stepper-step {
            display: flex;
            gap: 12px;
            position: relative;
            margin-bottom: 1rem;
        }
        .stepper-step:last-child {
            margin-bottom: 0;
        }
        .stepper-step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 24px;
            left: 11px;
            width: 2px;
            bottom: -8px;
            background: #cbd5e1;
        }
        .stepper-circle {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            flex-shrink: 0;
            z-index: 2;
        }
        .stepper-circle.active {
            background: #10b981;
            color: #ffffff;
        }
        .stepper-circle.pending {
            background: #ffffff;
            border: 2px solid #cbd5e1;
            color: #64748b;
        }
    </style>
@endsection

@section('content')
<section class="content-header pb-2">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
            <div>
                <h4 class="font-weight-bold mb-1" style="color: var(--tsu-primary);">
                    <i class="fas fa-user-check mr-2"></i>KPI Individu &ndash; KPI Saya
                </h4>
                <p class="text-muted small mb-0">Pengelolaan target, realisasi, dan bukti capaian kinerja individu</p>
            </div>
            <div class="d-flex align-items-center" style="gap: 8px;">
                <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold shadow-sm" onclick="alert('Mengunduh rekap KPI individu...')">
                    <i class="fas fa-download mr-1"></i> Unduh Rekap KPI
                </button>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">

        <!-- Filter Bar (Mockup Page 2) -->
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('admin.kpi.individu.saya.index') }}" id="filterSayaForm" class="row align-items-center">
                    <input type="hidden" name="tab" value="{{ $activeTab }}">

                    <div class="col-lg-4 col-md-5 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-calendar-alt mr-1"></i> Periode</label>
                        <select name="periode_id" class="form-control form-control-sm select2" onchange="document.getElementById('filterSayaForm').submit();">
                            @foreach($periodes as $p)
                                <option value="{{ $p->id }}" {{ $currentPeriode && $currentPeriode->id == $p->id ? 'selected' : '' }}>
                                    Tahun {{ $p->tahun }} - Triwulan III (Q3)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-4 col-md-4 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-building mr-1"></i> Unit Kerja</label>
                        <select name="unit_id" class="form-control form-control-sm select2" onchange="document.getElementById('filterSayaForm').submit();">
                            <option value="all">Direktorat SDM (Semua Bagian)</option>
                            @foreach($units as $u)
                                <option value="{{ $u->id }}" {{ $selectedUnitId == $u->id ? 'selected' : '' }}>
                                    {{ $u->nama_unit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-3 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-tag mr-1"></i> Status</label>
                        <select name="status" class="form-control form-control-sm select2" onchange="document.getElementById('filterSayaForm').submit();">
                            <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>Semua Status</option>
                            <option value="verified" {{ $selectedStatus === 'verified' ? 'selected' : '' }}>Tervalidasi</option>
                            <option value="submitted" {{ $selectedStatus === 'submitted' ? 'selected' : '' }}>Menunggu Validasi</option>
                            <option value="revision_needed" {{ $selectedStatus === 'revision_needed' ? 'selected' : '' }}>Perlu Revisi</option>
                        </select>
                    </div>

                    <div class="col-lg-1 col-md-12 align-self-end">
                        <a href="{{ route('admin.kpi.individu.saya.index') }}" class="btn btn-sm btn-outline-secondary btn-block" title="Reset Filter">
                            <i class="fas fa-sync-alt"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- 5 Stat Cards (Mockup Page 2) -->
        <div class="tsu-kpi-stat-grid-5">
            <!-- Total Indikator -->
            <div class="tsu-stat-card-m">
                <div class="tsu-stat-card-m__icon" style="background: rgba(9, 75, 84, 0.12); color: #094b54;">
                    <i class="fas fa-book-open"></i>
                </div>
                <div>
                    <div class="tsu-stat-card-m__val" style="color: #0f172a;">{{ $totalIndikator }}</div>
                    <div class="tsu-stat-card-m__label">Total Indikator</div>
                </div>
            </div>

            <!-- Tervalidasi -->
            <div class="tsu-stat-card-m">
                <div class="tsu-stat-card-m__icon" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div class="tsu-stat-card-m__val" style="color: #10b981;">{{ $tervalidasiCount }}</div>
                    <div class="tsu-stat-card-m__label">Tervalidasi ({{ $tervalidasiPct }}%)</div>
                </div>
            </div>

            <!-- Menunggu Validasi -->
            <div class="tsu-stat-card-m">
                <div class="tsu-stat-card-m__icon" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <div class="tsu-stat-card-m__val" style="color: #f59e0b;">{{ $menungguCount }}</div>
                    <div class="tsu-stat-card-m__label">Menunggu Validasi ({{ $menungguPct }}%)</div>
                </div>
            </div>

            <!-- Perlu Revisi -->
            <div class="tsu-stat-card-m">
                <div class="tsu-stat-card-m__icon" style="background: rgba(239, 68, 68, 0.12); color: #ef4444;">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <div class="tsu-stat-card-m__val" style="color: #ef4444;">{{ $revisiCount }}</div>
                    <div class="tsu-stat-card-m__label">Perlu Revisi ({{ $revisiPct }}%)</div>
                </div>
            </div>

            <!-- Capaian KPI Saya -->
            <div class="tsu-stat-card-m">
                <div class="tsu-stat-card-m__icon" style="background: rgba(2, 132, 199, 0.12); color: #0284c7;">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <div class="tsu-stat-card-m__val" style="color: #0284c7;">{{ $capaianSaya }}%</div>
                    <div class="tsu-stat-card-m__label">Capaian KPI Saya</div>
                </div>
            </div>
        </div>

        <!-- Main Content (Left Table + Right Panel) -->
        <div class="row">
            
            <!-- KOLOM KIRI: Table & Tabs (Col-lg-8) -->
            <div class="col-lg-8 mb-3">
                <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                    
                    <!-- Header with Tabs + Button Input Realisasi & Bukti (Mockup Page 2) -->
                    <div class="card-header bg-white py-2 px-3 border-bottom d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px;">
                        <div class="tsu-kpi-tabs">
                            <a href="#" class="kpi-tab-btn active">
                                <i class="fas fa-list-ul mr-1"></i> Daftar KPI Individu ({{ $totalIndikator }})
                            </a>
                            <a href="#" class="kpi-tab-btn" onclick="alert('Menampilkan riwayat seluruh pengajuan.'); return false;">
                                <i class="fas fa-history mr-1"></i> Riwayat Pengajuan
                            </a>
                            <a href="#" class="kpi-tab-btn" onclick="alert('Menampilkan rekapitulasi capaian tahunan.'); return false;">
                                <i class="fas fa-chart-bar mr-1"></i> Rekap Capaian
                            </a>
                        </div>
                        <button type="button" class="btn btn-sm btn-success font-weight-bold" onclick="openInputModal()" style="background-color: #10b981; border-color: #10b981; border-radius: 8px;">
                            <i class="fas fa-plus mr-1"></i> Input Realisasi & Bukti
                        </button>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table tsu-kpi-table mb-0">
                                <thead>
                                    <tr>
                                        <th width="40" class="text-center">No</th>
                                        <th width="100">Kode KPI</th>
                                        <th>Indikator Kinerja Individu</th>
                                        <th width="110" class="text-center">Target</th>
                                        <th width="110" class="text-center">Realisasi</th>
                                        <th width="100" class="text-center">Capaian</th>
                                        <th width="140" class="text-center">Status</th>
                                        <th width="90" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($kpis as $idx => $row)
                                        @php
                                            $cVal = round($row->capaian_persen ?? 0, 1);
                                            $cColor = $cVal >= 90 ? 'text-success' : ($cVal >= 70 ? 'text-warning' : 'text-danger');
                                            $rVal = $row->realisasi_angka !== null ? ($row->realisasi_angka . ' ' . $row->satuan) : '-';
                                            $tVal = $row->target_angka . ' ' . $row->satuan;
                                        @endphp
                                        <tr>
                                            <td class="text-center font-weight-bold text-muted">{{ $idx + 1 }}</td>
                                            <td>
                                                <span class="font-weight-bold" style="color: var(--tsu-primary); font-family: monospace;">
                                                    {{ $row->kode_kpi ?: ('IND-0'.($idx+1)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="font-weight-bold text-dark">{{ $row->nama_indikator }}</div>
                                                @if($row->catatan_atasan && $row->status_approval === 'revision_needed')
                                                    <small class="text-danger d-block mt-1">
                                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ Str::limit($row->catatan_atasan, 60) }}
                                                    </small>
                                                @endif
                                            </td>
                                            <td class="text-center font-weight-bold text-dark">{{ $tVal }}</td>
                                            <td class="text-center font-weight-bold text-primary">{{ $rVal }}</td>
                                            <td class="text-center font-weight-bold {{ $cColor }}">
                                                {{ $row->realisasi_angka !== null ? $cVal.'%' : '0%' }}
                                            </td>
                                            <td class="text-center">
                                                {!! $row->status_badge !!}
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-xs btn-outline-info mr-1" title="Lihat Detail" onclick="openDetailModal({{ $row->id }})">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-xs btn-outline-primary" title="Input / Perbaiki Bukti" onclick="openEditModal({{ $row->id }})">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4 text-muted">
                                                <i class="fas fa-info-circle mr-1"></i> Belum ada data indikator KPI individu pada filter ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

            <!-- KOLOM KANAN: Chart & Profil KPI & Catatan Atasan (Col-lg-4 - Mockup Page 2) -->
            <div class="col-lg-4 mb-3">
                
                <!-- Card 1: Donut Capaian KPI Individu -->
                <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="font-weight-bold text-dark mb-0">
                            <i class="fas fa-chart-pie text-primary mr-2"></i>Capaian KPI Individu
                        </h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <div style="height: 160px; position: relative;">
                                    <canvas id="individuDonutChart"></canvas>
                                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; pointer-events: none;">
                                        <div class="font-weight-bold text-dark" style="font-size: 1.25rem; line-height: 1;">{{ $capaianSaya }}%</div>
                                        <small class="text-muted font-weight-bold" style="font-size: 0.7rem;">Capaian</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="small">
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="mr-2" style="width: 10px; height: 10px; border-radius: 50%; background: #10b981;"></span>
                                        <div>
                                            <div class="font-weight-bold text-dark">Tervalidasi</div>
                                            <small class="text-muted">({{ $tervalidasiPct }}%)</small>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="mr-2" style="width: 10px; height: 10px; border-radius: 50%; background: #f59e0b;"></span>
                                        <div>
                                            <div class="font-weight-bold text-dark">Menunggu</div>
                                            <small class="text-muted">({{ $menungguPct }}%)</small>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="mr-2" style="width: 10px; height: 10px; border-radius: 50%; background: #ef4444;"></span>
                                        <div>
                                            <div class="font-weight-bold text-dark">Perlu Revisi</div>
                                            <small class="text-muted">({{ $revisiPct }}%)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Profil KPI (Mockup Page 2) -->
                <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="font-weight-bold text-dark mb-0">
                            <i class="fas fa-id-card text-info mr-2"></i>Profil KPI
                        </h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="profil-field-item">
                            <span class="profil-field-item__label">Nama</span>
                            <span class="profil-field-item__val">: {{ $pegawai->nama ?? 'Budi Santoso' }}</span>
                        </div>
                        <div class="profil-field-item">
                            <span class="profil-field-item__label">NIP</span>
                            <span class="profil-field-item__val">: {{ $pegawai->nip ?? 'TSU20240015' }}</span>
                        </div>
                        <div class="profil-field-item">
                            <span class="profil-field-item__label">Jabatan</span>
                            <span class="profil-field-item__val">: {{ $pegawai->posisi ?? 'Staf SDM' }}</span>
                        </div>
                        <div class="profil-field-item">
                            <span class="profil-field-item__label">Unit Kerja</span>
                            <span class="profil-field-item__val">: {{ optional($pegawai->unit)->nama_unit ?? 'Direktorat SDM' }}</span>
                        </div>
                        <div class="profil-field-item mb-0">
                            <span class="profil-field-item__label">Atasan Langsung</span>
                            <span class="profil-field-item__val">: {{ $atasan->nama ?? 'Siti Rahma, M.M.' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Catatan Atasan (Mockup Page 2) -->
                <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="font-weight-bold text-dark mb-0">
                            <i class="fas fa-comment-dots text-danger mr-2"></i>Catatan Atasan
                        </h6>
                        <small class="text-muted font-weight-bold">10 Okt 2026 &bull; 14:32 WIB</small>
                    </div>
                    <div class="card-body p-3">
                        <div class="alert alert-warning border small text-dark p-2 mb-0" style="background: #fffbeb; border-color: #fef3c7; line-height: 1.5;">
                            {{ $lastCatatanAtasan->catatan_atasan ?? 'Harap revisi pada indikator IND-02 dan IND-08 sesuai catatan pada detail indikator.' }}
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>

<!-- Modal Form Input Bukti Capaian (Mockup Page 2 Bottom-Left) -->
<div class="modal fade" id="modalInputBukti" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #094b54 0%, #0c6170 100%);">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-file-upload mr-2"></i>Form Input Bukti Capaian</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form id="formKpiBukti" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="row">
                        
                        <!-- Form Inputs Kiri (Col-md-7) -->
                        <div class="col-md-7 border-right pr-md-3">
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold text-dark">Indikator KPI <span class="text-danger">*</span></label>
                                <select name="kpi_pegawai_indikator_id" id="f_kpi_id" class="form-control form-control-sm select2" onchange="onSelectKpiChange(this)">
                                    @foreach($allKpis as $k)
                                        <option value="{{ $k->id }}" data-target="{{ $k->target_angka }}" data-satuan="{{ $k->satuan }}" data-realisasi="{{ $k->realisasi_angka }}" data-deskripsi="{{ $k->deskripsi_capaian }}" data-link="{{ $k->link_dokumen }}">
                                            [{{ $k->kode_kpi ?: 'IND-'.$k->id }}] {{ $k->nama_indikator }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold text-dark">Target</label>
                                        <input type="text" id="f_target_display" class="form-control form-control-sm bg-light" readonly>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold text-dark">Realisasi <span class="text-danger">*</span></label>
                                        <input type="number" step="any" name="realisasi_angka" id="f_realisasi" class="form-control form-control-sm" required placeholder="0">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold text-dark">Satuan <span class="text-danger">*</span></label>
                                        <input type="text" name="satuan" id="f_satuan" class="form-control form-control-sm" placeholder="Contoh: Berkas">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group mb-2">
                                        <label class="small font-weight-bold text-dark">Tanggal Capaian <span class="text-danger">*</span></label>
                                        <input type="date" name="tanggal_capaian" id="f_tanggal" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-2">
                                <label class="small font-weight-bold text-dark">Deskripsi Capaian</label>
                                <textarea name="deskripsi_capaian" id="f_deskripsi" rows="2" class="form-control form-control-sm" placeholder="Tuliskan ringkasan kegiatan capaian..."></textarea>
                            </div>

                            <div class="form-group mb-2">
                                <label class="small font-weight-bold text-dark">Upload Bukti (PDF / JPG / PNG Maks 10MB)</label>
                                <input type="file" name="file_bukti" id="f_file" class="form-control-file small">
                            </div>

                            <div class="form-group mb-2">
                                <label class="small font-weight-bold text-dark">Link Dokumen (Opsional)</label>
                                <input type="url" name="link_dokumen" id="f_link" class="form-control form-control-sm" placeholder="https://drive.mytsu.co.id/...">
                            </div>

                            <div class="form-group mb-0">
                                <label class="small font-weight-bold text-dark">Catatan Tambahan</label>
                                <textarea name="catatan_pegawai" id="f_catatan" rows="1" class="form-control form-control-sm" placeholder="Catatan untuk atasan..."></textarea>
                            </div>
                        </div>

                        <!-- Stepper Status Pengajuan Kanan (Col-md-5 - Mockup Page 2) -->
                        <div class="col-md-5 pl-md-3">
                            <label class="small font-weight-bold text-dark mb-2 d-block">
                                <i class="fas fa-tasks text-primary mr-1"></i>Status Pengajuan
                            </label>
                            <div class="stepper-modal-box">
                                <div class="stepper-step">
                                    <div class="stepper-circle active"><i class="fas fa-check"></i></div>
                                    <div class="small">
                                        <div class="font-weight-bold text-dark">Draft</div>
                                        <span class="text-muted" style="font-size: 0.75rem;">Data diisi dan disimpan sementara</span>
                                    </div>
                                </div>
                                <div class="stepper-step">
                                    <div class="stepper-circle active"><i class="fas fa-paper-plane"></i></div>
                                    <div class="small">
                                        <div class="font-weight-bold text-dark">Dikirim</div>
                                        <span class="text-muted" style="font-size: 0.75rem;">Pengajuan realisasi dan bukti</span>
                                    </div>
                                </div>
                                <div class="stepper-step">
                                    <div class="stepper-circle pending">3</div>
                                    <div class="small">
                                        <div class="font-weight-bold text-dark">Diverifikasi Atasan</div>
                                        <span class="text-muted" style="font-size: 0.75rem;">Pemeriksaan oleh atasan / validator</span>
                                    </div>
                                </div>
                                <div class="stepper-step">
                                    <div class="stepper-circle pending">4</div>
                                    <div class="small">
                                        <div class="font-weight-bold text-dark">Disetujui / Revisi</div>
                                        <span class="text-muted" style="font-size: 0.75rem;">Disetujui final atau dikembalikan untuk perbaikan</span>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-light border small text-muted mt-3 mb-0" style="font-size: 0.78rem;">
                                <i class="fas fa-info-circle text-info mr-1"></i>
                                Anda dapat menyimpan sebagai <strong>Draft</strong> terlebih dahulu atau langsung memilih <strong>Kirim Pengajuan</strong> untuk diperiksa oleh atasan langsung.
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer bg-light d-flex justify-content-between">
                    <button type="button" class="btn btn-sm btn-light border" data-dismiss="modal">Batal</button>
                    <div style="gap: 8px;" class="d-flex">
                        <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold" onclick="submitKpiForm('draft')">
                            <i class="fas fa-save mr-1"></i> Simpan Draft
                        </button>
                        <button type="button" class="btn btn-sm btn-success font-weight-bold" onclick="submitKpiForm('submit')" style="background-color: #10b981; border-color: #10b981;">
                            <i class="fas fa-paper-plane mr-1"></i> Kirim Pengajuan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail Indikator KPI -->
<div class="modal fade" id="modalDetailIndikator" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title font-weight-bold text-dark"><i class="fas fa-info-circle text-primary mr-2"></i>Detail KPI Individu</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body p-4" id="detailIndikatorContent">
                <!-- Loaded via AJAX -->
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('assets/adminlte/plugins/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/adminlte/plugins/chart.js/Chart.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap4'
    });

    initIndividuDonut();
    onSelectKpiChange(document.getElementById('f_kpi_id'));
});

// Donut Chart Capaian KPI Individu (Mockup Page 2)
function initIndividuDonut() {
    const ctx = document.getElementById('individuDonutChart');
    if (!ctx) return;

    new Chart(ctx.getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Tervalidasi', 'Menunggu Validasi', 'Perlu Revisi'],
            datasets: [{
                data: [
                    {{ $tervalidasiCount }},
                    {{ $menungguCount }},
                    {{ $revisiCount }}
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
                        return label + ': ' + val + ' Indikator';
                    }
                }
            }
        }
    });
}

function onSelectKpiChange(selectEl) {
    if (!selectEl) return;
    const selected = $(selectEl).find(':selected');
    const target = selected.data('target') || '0';
    const satuan = selected.data('satuan') || '%';
    const realisasi = selected.data('realisasi') || '';
    const deskripsi = selected.data('deskripsi') || '';
    const link = selected.data('link') || '';

    $('#f_target_display').val(target + ' ' + satuan);
    $('#f_satuan').val(satuan);
    if ($('#f_realisasi').val() === '') {
        $('#f_realisasi').val(realisasi);
    }
    if ($('#f_deskripsi').val() === '') {
        $('#f_deskripsi').val(deskripsi);
    }
    if ($('#f_link').val() === '') {
        $('#f_link').val(link);
    }
}

function openInputModal() {
    $('#formKpiBukti')[0].reset();
    $('#modalInputBukti').modal('show');
    onSelectKpiChange(document.getElementById('f_kpi_id'));
}

function openEditModal(id) {
    $('#f_kpi_id').val(id).trigger('change');
    $.get("{{ url('admin/kpi/individu/saya') }}/" + id + "/detail", function(res) {
        if (res.success && res.data) {
            const d = res.data;
            $('#f_realisasi').val(d.realisasi_angka);
            $('#f_satuan').val(d.satuan);
            if (d.tanggal_capaian) {
                $('#f_tanggal').val(d.tanggal_capaian.substring(0, 10));
            }
            $('#f_deskripsi').val(d.deskripsi_capaian || '');
            $('#f_link').val(d.link_dokumen || '');
            $('#f_catatan').val(d.catatan_pegawai || '');
            $('#modalInputBukti').modal('show');
        }
    });
}

function openDetailModal(id) {
    $.get("{{ url('admin/kpi/individu/saya') }}/" + id + "/detail", function(res) {
        if (res.success && res.data) {
            const d = res.data;
            let fileHtml = '<span class="text-muted small font-italic">Belum ada dokumen bukti</span>';
            if (d.file_bukti) {
                fileHtml = '<a href="{{ asset('storage') }}/' + d.file_bukti + '" target="_blank" class="btn btn-xs btn-outline-primary"><i class="fas fa-paperclip mr-1"></i>Lihat Bukti Lampiran</a>';
            }

            let linkHtml = d.link_dokumen ? ('<a href="' + d.link_dokumen + '" target="_blank" class="text-primary small">' + d.link_dokumen + '</a>') : '-';

            let content = `
                <table class="table table-sm table-borderless small mb-3">
                    <tr>
                        <td width="35%" class="text-muted font-weight-bold">Kode Indikator:</td>
                        <td class="font-weight-bold text-dark">${d.kode_kpi || ('IND-' + d.id)}</td>
                    </tr>
                    <tr>
                        <td class="text-muted font-weight-bold">Nama Indikator:</td>
                        <td class="font-weight-bold text-dark">${d.nama_indikator}</td>
                    </tr>
                    <tr>
                        <td class="text-muted font-weight-bold">Target / Satuan:</td>
                        <td class="font-weight-bold text-primary">${d.target_angka} ${d.satuan || ''}</td>
                    </tr>
                    <tr>
                        <td class="text-muted font-weight-bold">Realisasi:</td>
                        <td class="font-weight-bold text-dark">${d.realisasi_angka !== null ? d.realisasi_angka + ' ' + (d.satuan || '') : '-'}</td>
                    </tr>
                    <tr>
                        <td class="text-muted font-weight-bold">Capaian:</td>
                        <td class="font-weight-bold text-success">${d.capaian_persen || 0}%</td>
                    </tr>
                    <tr>
                        <td class="text-muted font-weight-bold">Tanggal Capaian:</td>
                        <td>${d.tanggal_capaian ? d.tanggal_capaian.substring(0, 10) : '-'}</td>
                    </tr>
                    <tr>
                        <td class="text-muted font-weight-bold">Berkas Bukti:</td>
                        <td>${fileHtml}</td>
                    </tr>
                    <tr>
                        <td class="text-muted font-weight-bold">Link Dokumen:</td>
                        <td>${linkHtml}</td>
                    </tr>
                </table>
                <div class="form-group mb-2">
                    <label class="small font-weight-bold text-muted mb-1">Deskripsi Capaian:</label>
                    <div class="alert alert-light border small text-dark p-2 mb-0">${d.deskripsi_capaian || 'Tidak ada deskripsi.'}</div>
                </div>
            `;

            if (d.catatan_atasan) {
                content += `
                    <div class="form-group mb-0 mt-3">
                        <label class="small font-weight-bold text-danger mb-1"><i class="fas fa-comment mr-1"></i>Catatan Revisi dari Atasan:</label>
                        <div class="alert alert-warning border small text-dark p-2 mb-0">${d.catatan_atasan}</div>
                    </div>
                `;
            }

            $('#detailIndikatorContent').html(content);
            $('#modalDetailIndikator').modal('show');
        }
    });
}

function submitKpiForm(actionType) {
    const form = document.getElementById('formKpiBukti');
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    const formData = new FormData(form);
    formData.append('action_type', actionType);

    Swal.fire({
        title: actionType === 'submit' ? 'Kirim Bukti Capaian?' : 'Simpan Draft?',
        text: actionType === 'submit' ? 'Capaian dan berkas bukti akan dikirimkan ke atasan untuk verifikasi.' : 'Data akan disimpan sementara sebagai draft.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: actionType === 'submit' ? '#10b981' : '#094b54',
        cancelButtonColor: '#6c757d',
        confirmButtonText: actionType === 'submit' ? 'Ya, Kirim!' : 'Ya, Simpan Draft',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('admin.kpi.individu.saya.store-realisasi') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    $('#modalInputBukti').modal('hide');
                    Swal.fire({
                        title: 'Berhasil!',
                        text: res.message,
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                },
                error: function(err) {
                    Swal.fire('Gagal', err.responseJSON ? err.responseJSON.message : 'Terjadi kesalahan saat menyimpan.', 'error');
                }
            });
        }
    });
}
</script>
@endsection
