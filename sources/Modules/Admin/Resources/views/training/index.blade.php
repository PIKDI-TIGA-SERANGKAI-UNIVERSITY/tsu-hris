@extends('system::template.admin.header')

@section('title', $title)

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
            <div>
                <h1 class="m-0 text-dark font-weight-bold" style="font-size: 1.5rem;">
                    <i class="fas fa-chalkboard-teacher text-primary mr-2"></i>Kegiatan Pelatihan
                </h1>
                <p class="text-muted small mb-0">Kelola agenda pelatihan dosen & tendik terintegrasi dengan Training Plan & Budget (RKAT), catatan absensi, evaluasi, dan berkas sertifikat.</p>
            </div>
            <div class="mt-2 mt-md-0">
                <button type="button" class="btn btn-primary rounded-pill px-3 shadow-sm font-weight-bold" data-toggle="modal" data-target="#modalTambahTraining">
                    <i class="fas fa-plus-circle mr-1"></i> Tambah Kegiatan Pelatihan
                </button>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="fas fa-exclamation-triangle mr-2"></i>{{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <!-- 4 Stat Summary Cards -->
        <div class="row mb-3">
            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="card shadow-sm border-0 h-100" style="border-radius: 12px; border-left: 4px solid #0284c7 !important;">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small font-weight-bold text-uppercase">TOTAL KEGIATAN</span>
                            <h3 class="font-weight-bold text-dark my-1">{{ number_format($stats['total'] ?? 0) }}</h3>
                            <small class="text-muted"><i class="fas fa-users mr-1"></i>Dosen & Tendik TSU</small>
                        </div>
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-chalkboard-teacher fa-lg text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="card shadow-sm border-0 h-100" style="border-radius: 12px; border-left: 4px solid #0d9488 !important;">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small font-weight-bold text-uppercase">BERBASIS TRAINING PLAN</span>
                            <h3 class="font-weight-bold text-teal my-1" style="color: #0d9488;">{{ number_format($stats['from_plan'] ?? 0) }}</h3>
                            <small class="text-success"><i class="fas fa-check-circle mr-1"></i>Realisasi RKAT Terprogram</small>
                        </div>
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-calendar-check fa-lg text-teal" style="color: #0d9488;"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="card shadow-sm border-0 h-100" style="border-radius: 12px; border-left: 4px solid #f59e0b !important;">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small font-weight-bold text-uppercase">PELATIHAN AD-HOC</span>
                            <h3 class="font-weight-bold text-warning my-1">{{ number_format($stats['adhoc'] ?? 0) }}</h3>
                            <small class="text-muted"><i class="fas fa-bolt mr-1"></i>Kegiatan Insidental Non-Plan</small>
                        </div>
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-bolt fa-lg text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 mb-3">
                <div class="card shadow-sm border-0 h-100" style="border-radius: 12px; border-left: 4px solid #10b981 !important;">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small font-weight-bold text-uppercase">TOTAL REALISASI BIAYA</span>
                            <h4 class="font-weight-bold text-success my-1">Rp {{ number_format($stats['total_biaya'] ?? 0, 0, ',', '.') }}</h4>
                            <small class="text-muted"><i class="fas fa-file-invoice-dollar mr-1"></i>Akumulasi Biaya Terlaksana</small>
                        </div>
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-wallet fa-lg text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search Card -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
            <div class="card-body p-3">
                <form action="{{ route('admin.training.index') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-lg-3 col-md-6 col-12 mb-2 mb-lg-0">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white border-right-0"><i class="fas fa-search text-muted"></i></span>
                            </div>
                            <input type="text" name="search" class="form-control border-left-0" placeholder="Cari judul, no plan, narasumber..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3 col-6 mb-2 mb-lg-0">
                        <select name="sumber" class="form-control form-control-sm" onchange="this.form.submit()">
                            <option value="">-- Semua Sumber --</option>
                            <option value="plan" {{ request('sumber') == 'plan' ? 'selected' : '' }}>Dari Training Plan (RKAT)</option>
                            <option value="adhoc" {{ request('sumber') == 'adhoc' ? 'selected' : '' }}>Ad-hoc / Insidental</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-3 col-6 mb-2 mb-lg-0">
                        <select name="kategori" class="form-control form-control-sm" onchange="this.form.submit()">
                            <option value="">-- Semua Kategori --</option>
                            <option value="Teknis" {{ request('kategori') == 'Teknis' ? 'selected' : '' }}>Teknis</option>
                            <option value="Manajerial" {{ request('kategori') == 'Manajerial' ? 'selected' : '' }}>Manajerial</option>
                            <option value="Fungsional" {{ request('kategori') == 'Fungsional' ? 'selected' : '' }}>Fungsional</option>
                            <option value="Soft Skills" {{ request('kategori') == 'Soft Skills' ? 'selected' : '' }}>Soft Skills</option>
                            <option value="Kepemimpinan" {{ request('kategori') == 'Kepemimpinan' ? 'selected' : '' }}>Kepemimpinan</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-3 col-6 mb-2 mb-lg-0">
                        <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                            <option value="">-- Semua Status --</option>
                            <option value="Terjadwal" {{ request('status') == 'Terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                            <option value="Sedang Berjalan" {{ request('status') == 'Sedang Berjalan' ? 'selected' : '' }}>Sedang Berjalan</option>
                            <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-9 col-6 text-right">
                        <button type="submit" class="btn btn-sm btn-primary px-3 rounded-pill shadow-sm">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                        @if(request()->hasAny(['search', 'sumber', 'kategori', 'status', 'penyelenggara']))
                            <a href="{{ route('admin.training.index') }}" class="btn btn-sm btn-outline-secondary px-3 rounded-pill ml-1">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel List Training -->
        <div class="card shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                <h6 class="font-weight-bold mb-0 text-dark">
                    <i class="fas fa-list-alt text-primary mr-2"></i>Daftar Kegiatan Pelatihan & Realisasi Anggaran
                </h6>
                <span class="badge badge-light border px-2 py-1 text-muted">Total: {{ $trainings->total() }} Kegiatan</span>
            </div>
            <div class="card-body p-0">
                @if($trainings->isEmpty())
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light border" style="width: 70px; height: 70px;">
                                <i class="fas fa-chalkboard text-muted fa-2x"></i>
                            </span>
                        </div>
                        <h6 class="font-weight-bold text-dark">Belum Ada Agenda Pelatihan Ditemukan</h6>
                        <p class="text-muted small mb-3">Klik tombol "Tambah Kegiatan Pelatihan" untuk menjadwalkan atau merealisasikan rencana pelatihan.</p>
                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm" data-toggle="modal" data-target="#modalTambahTraining">
                            <i class="fas fa-plus mr-1"></i> Tambah Pelatihan
                        </button>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 40px;" class="text-center">#</th>
                                    <th>Program / Kegiatan Pelatihan</th>
                                    <th style="width: 140px;">Kategori & Jenis</th>
                                    <th style="width: 160px;">Jadwal Pelaksanaan</th>
                                    <th style="width: 120px;" class="text-center">Status</th>
                                    <th style="width: 160px;" class="text-right">Realisasi Biaya</th>
                                    <th style="width: 90px;" class="text-center">Peserta</th>
                                    <th style="width: 140px;" class="text-center">Survei & Evaluasi</th>
                                    <th style="width: 130px;" class="text-center text-nowrap">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($trainings as $idx => $t)
                                    @php
                                        $totalPeserta = $t->pesertas->count();
                                        $filledSurvey = $t->pesertas->where('is_survey_filled', true)->count();
                                        $percent = $totalPeserta > 0 ? round(($filledSurvey / $totalPeserta) * 100) : 0;
                                    @endphp
                                    <tr>
                                        <td class="text-center align-middle font-weight-bold text-muted">{{ $trainings->firstItem() + $idx }}</td>
                                        <td class="align-middle">
                                            <div class="font-weight-bold text-dark" style="font-size: 0.95rem;">
                                                <a href="{{ route('admin.training.show', $t->id) }}" class="text-dark text-decoration-none">
                                                    {{ $t->nama_training }}
                                                </a>
                                            </div>
                                            <div class="d-flex align-items-center flex-wrap gap-1 mt-1">
                                                {!! $t->source_badge !!}
                                                @if($t->penyelenggara)
                                                    <span class="badge {{ $t->penyelenggara == 'Internal TSU' ? 'badge-primary' : 'badge-info' }} px-2 py-0 ml-1 font-weight-normal" style="font-size: 0.72rem;">
                                                        {{ $t->penyelenggara }}
                                                    </span>
                                                @endif
                                            </div>
                                            @if($t->lokasi)
                                                <div class="small text-muted mt-1"><i class="fas fa-map-marker-alt text-danger mr-1"></i>{{ $t->lokasi }}</div>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            @if($t->kategori)
                                                <span class="badge badge-secondary px-2 py-1 font-weight-normal">{{ $t->kategori }}</span>
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                            @if($t->jenis)
                                                <div class="small text-muted mt-1 font-weight-bold">{{ $t->jenis }}</div>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            <div class="text-dark small font-weight-bold">
                                                <i class="far fa-calendar-alt text-primary mr-1"></i>
                                                @if($t->tanggal_mulai && $t->tanggal_selesai)
                                                    @if($t->tanggal_mulai->format('Y-m-d') == $t->tanggal_selesai->format('Y-m-d'))
                                                        {{ $t->tanggal_mulai->translatedFormat('d M Y') }}
                                                    @else
                                                        {{ $t->tanggal_mulai->translatedFormat('d M') }} - {{ $t->tanggal_selesai->translatedFormat('d M Y') }}
                                                    @endif
                                                @else
                                                    -
                                                @endif
                                            </div>
                                            @if($t->trainingPlan && $t->trainingPlan->kuartal)
                                                <small class="badge badge-light border text-muted mt-1 font-weight-bold">
                                                    Target: {{ $t->trainingPlan->kuartal }}
                                                </small>
                                            @endif
                                        </td>
                                        <td class="text-center align-middle">
                                            {!! $t->status_badge !!}
                                        </td>
                                        <td class="text-right align-middle">
                                            <div class="font-weight-bold text-success" style="font-size: 0.95rem;">
                                                {{ $t->formatted_biaya_realisasi }}
                                            </div>
                                            @if($t->trainingPlan && $t->trainingPlan->estimasi_biaya > 0)
                                                <small class="text-muted d-block" style="font-size: 0.72rem;">
                                                    RKAT: {{ $t->trainingPlan->formatted_biaya }}
                                                </small>
                                            @endif
                                        </td>
                                        <td class="text-center align-middle">
                                            <span class="badge badge-light border px-2 py-1 font-weight-bold text-dark" style="font-size: 0.85rem;">
                                                <i class="fas fa-users text-muted mr-1"></i>{{ $totalPeserta }}
                                            </span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <div class="d-flex align-items-center justify-content-center">
                                                <div class="progress flex-grow-1 mr-2" style="height: 7px;">
                                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $percent }}%;" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <small class="font-weight-bold text-muted" style="min-width: 35px;">{{ $filledSurvey }}/{{ $totalPeserta }}</small>
                                            </div>
                                        </td>
                                        <td class="text-center align-middle text-nowrap">
                                            <div class="d-inline-flex align-items-center justify-content-center">
                                                <a href="{{ route('admin.training.show', $t->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-2 mr-1 text-nowrap font-weight-bold" style="height: 30px; display: inline-flex; align-items: center;" title="Lihat Detail Pelatihan & Absensi">
                                                    <i class="fas fa-eye mr-1"></i> Detail
                                                </a>
                                                <button type="button" class="btn btn-sm btn-outline-info rounded-circle mr-1 btn-edit-training" data-id="{{ $t->id }}" style="width: 30px; height: 30px; padding: 0; display: inline-flex; align-items: center; justify-content: center;" title="Edit Data Pelatihan">
                                                    <i class="fas fa-pencil-alt" style="font-size: 0.8rem;"></i>
                                                </button>
                                                <form action="{{ route('admin.training.destroy', $t->id) }}" method="POST" class="d-inline mb-0" onsubmit="return confirm('Hapus agenda kegiatan pelatihan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" style="width: 30px; height: 30px; padding: 0; display: inline-flex; align-items: center; justify-content: center;" title="Hapus Pelatihan">
                                                        <i class="fas fa-trash" style="font-size: 0.8rem;"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($trainings->hasPages())
                        <div class="card-footer bg-white py-2">
                            {{ $trainings->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>

    </div>
</section>

<!-- ========================================== -->
<!-- MODAL TAMBAH KEGIATAN PELATIHAN           -->
<!-- ========================================== -->
<div class="modal fade" id="modalTambahTraining" tabindex="-1" role="dialog" aria-labelledby="modalTambahTrainingLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold" id="modalTambahTrainingLabel">
                    <i class="fas fa-plus-circle mr-2"></i>Tambah Kegiatan Pelatihan Baru
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.training.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">

                    <!-- BAGIAN 1: SUMBER PROGRAM PELATIHAN -->
                    <div class="card border mb-3 bg-light" style="border-radius: 8px;">
                        <div class="card-body p-3">
                            <h6 class="font-weight-bold text-dark mb-2">
                                <i class="fas fa-sitemap text-primary mr-1"></i> 1. Sumber Program Pelatihan
                            </h6>
                            <div class="form-group mb-2">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="sumberPlan" name="sumber_pilihan" class="custom-control-input" value="plan" checked>
                                    <label class="custom-control-label font-weight-bold text-primary" for="sumberPlan" style="cursor: pointer;">
                                        <i class="fas fa-calendar-check mr-1"></i> Dari Training Plan & Budget (RKAT Terverifikasi)
                                    </label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="sumberAdhoc" name="sumber_pilihan" class="custom-control-input" value="adhoc">
                                    <label class="custom-control-label font-weight-bold text-dark" for="sumberAdhoc" style="cursor: pointer;">
                                        <i class="fas fa-bolt mr-1"></i> Pelatihan Ad-hoc / Insidental (Non-Plan)
                                    </label>
                                </div>
                            </div>

                            <!-- Dropdown Pilih Training Plan -->
                            <div id="wrapperSelectPlan" class="mt-3">
                                <label class="small font-weight-bold text-muted">Pilih Rencana Program Pelatihan (Approved):</label>
                                <select name="training_plan_id" id="selectTrainingPlan" class="form-control">
                                    <option value="">-- Pilih Program dari Training Plan --</option>
                                    @foreach($approvedPlans as $plan)
                                        <option value="{{ $plan->id }}"
                                                data-nama="{{ $plan->nama_program }}"
                                                data-kategori="{{ $plan->kategori_kompetensi }}"
                                                data-penyelenggara="{{ $plan->penyelenggara }}"
                                                data-target="{{ $plan->target_peserta }}"
                                                data-biaya="{{ $plan->estimasi_biaya }}"
                                                data-kuartal="{{ $plan->kuartal }}"
                                                data-tahun="{{ $plan->tahun }}"
                                                data-rkat="{{ $plan->referensi_rkat }}"
                                                data-deskripsi="{{ $plan->tujuan_kompetensi }}">
                                            [{{ $plan->nomor_program }}] {{ $plan->nama_program }} - {{ $plan->kuartal }} {{ $plan->tahun }} (Est: {{ $plan->formatted_biaya }})
                                        </option>
                                    @endforeach
                                </select>
                                <div id="planDetailPreview" class="alert alert-info border-0 mt-2 mb-0 py-2 px-3 small d-none" style="border-radius: 6px;">
                                    <strong><i class="fas fa-info-circle mr-1"></i>Info Program:</strong>
                                    <div id="planDetailText" class="mt-1"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 2: DETAIL INFORMASI PELATIHAN -->
                    <h6 class="font-weight-bold text-dark mb-3">
                        <i class="fas fa-info-circle text-primary mr-1"></i> 2. Detail Pelaksanaan Kegiatan
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-12 mb-3">
                            <label class="form-label font-weight-bold">Nama Kegiatan Pelatihan / Sertifikasi <span class="text-danger">*</span></label>
                            <input type="text" name="nama_training" id="inputNamaTraining" class="form-control" placeholder="Contoh: Workshop Penguatan Kurikulum Berbasis OBE, Sertifikasi BNSP..." required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Kategori Kompetensi</label>
                            <select name="kategori" id="inputKategori" class="form-control">
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Teknis">Teknis</option>
                                <option value="Manajerial">Manajerial</option>
                                <option value="Fungsional">Fungsional</option>
                                <option value="Soft Skills">Soft Skills</option>
                                <option value="Kepemimpinan">Kepemimpinan</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Jenis Pelatihan</label>
                            <select name="jenis" class="form-control">
                                <option value="Internal Kampus">Internal Kampus (Lembaga SDM / Rektorat)</option>
                                <option value="Diklat Eksternal">Diklat Eksternal (Kemendikbud / Mitra)</option>
                                <option value="In-House Training">In-House Training</option>
                                <option value="Sertifikasi Kompetensi">Sertifikasi Kompetensi (BNSP / Vendor)</option>
                                <option value="Workshop / Seminar">Workshop / Seminar</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Penyelenggara <span class="text-danger">*</span></label>
                            <input type="text" name="penyelenggara" id="inputPenyelenggara" class="form-control" placeholder="Contoh: Internal TSU, Kemendikbudristek, Dicoding..." required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Lokasi Pelaksanaan</label>
                            <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Gedung Rektorat Lt. 3 / Zoom Cloud Meeting">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_mulai" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Tanggal Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_selesai" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Realisasi Biaya Pelaksanaan (Rp)</label>
                            <input type="number" name="biaya_realisasi" id="inputBiayaRealisasi" class="form-control" placeholder="0" min="0">
                            <small class="text-muted">Biaya riil yang dikeluarkan untuk pelaksanaan kegiatan.</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Status Pelaksanaan <span class="text-danger">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="Terjadwal">Terjadwal</option>
                                <option value="Sedang Berjalan">Sedang Berjalan</option>
                                <option value="Selesai" selected>Selesai</option>
                                <option value="Dibatalkan">Dibatalkan</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label font-weight-bold">Deskripsi / Sasaran Kompetensi</label>
                            <textarea name="deskripsi" id="inputDeskripsi" class="form-control" rows="2" placeholder="Catatan kompetensi atau sasaran luaran yang diharapkan..."></textarea>
                        </div>
                    </div>

                    <!-- BAGIAN 3: PILIH PESERTA AWAL -->
                    <div class="card border mb-0 bg-light" style="border-radius: 8px;">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="font-weight-bold text-dark m-0">
                                    <i class="fas fa-user-check text-success mr-1"></i> 3. Pilih Peserta Awal (Dosen & Tendik)
                                </h6>
                                <div class="input-group input-group-sm" style="max-width: 250px;">
                                    <input type="text" id="filterPesertaInput" class="form-control" placeholder="Cari nama atau unit...">
                                </div>
                            </div>
                            <div class="border rounded p-2 bg-white" style="max-height: 200px; overflow-y: auto;" id="pesertaListContainer">
                                @foreach($karyawanList as $k)
                                    <div class="form-check peserta-item py-1 border-bottom px-4">
                                        <input class="form-check-input" type="checkbox" name="peserta_ids[]" value="{{ $k->id }}" id="karyawan_{{ $k->id }}">
                                        <label class="form-check-label d-flex align-items-center justify-content-between w-100" for="karyawan_{{ $k->id }}" style="cursor: pointer;">
                                            <div>
                                                <strong class="text-dark">{{ $k->nama }}</strong>
                                                <small class="text-muted ml-1">({{ $k->nip_nik ?? '-' }})</small>
                                            </div>
                                            <span class="badge badge-light border text-muted small">
                                                {{ $k->unit->nama_unit ?? 'Unit Kerja' }}
                                            </span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <small class="text-muted mt-1 d-block"><i class="fas fa-info-circle mr-1"></i>Peserta juga dapat ditambahkan atau dikelola kemudian di halaman Detail Pelatihan.</small>
                        </div>
                    </div>

                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 font-weight-bold shadow-sm">
                        <i class="fas fa-save mr-1"></i> Simpan Kegiatan Pelatihan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL EDIT KEGIATAN PELATIHAN             -->
<!-- ========================================== -->
<div class="modal fade" id="modalEditTraining" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-pencil-alt mr-2"></i>Edit Data Kegiatan Pelatihan
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formEditTraining" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-12 mb-3">
                            <label class="form-label font-weight-bold">Rujukan Training Plan (RKAT)</label>
                            <select name="training_plan_id" id="edit_training_plan_id" class="form-control">
                                <option value="">-- Tanpa Training Plan (Pelatihan Ad-hoc / Insidental) --</option>
                                @foreach($approvedPlans as $plan)
                                    <option value="{{ $plan->id }}">
                                        [{{ $plan->nomor_program }}] {{ $plan->nama_program }} ({{ $plan->kuartal }} - RKAT: {{ $plan->formatted_biaya }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label font-weight-bold">Nama Kegiatan Pelatihan <span class="text-danger">*</span></label>
                            <input type="text" name="nama_training" id="edit_nama_training" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Kategori Kompetensi</label>
                            <select name="kategori" id="edit_kategori" class="form-control">
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Teknis">Teknis</option>
                                <option value="Manajerial">Manajerial</option>
                                <option value="Fungsional">Fungsional</option>
                                <option value="Soft Skills">Soft Skills</option>
                                <option value="Kepemimpinan">Kepemimpinan</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Jenis Pelatihan</label>
                            <select name="jenis" id="edit_jenis" class="form-control">
                                <option value="Internal Kampus">Internal Kampus</option>
                                <option value="Diklat Eksternal">Diklat Eksternal</option>
                                <option value="In-House Training">In-House Training</option>
                                <option value="Sertifikasi Kompetensi">Sertifikasi Kompetensi</option>
                                <option value="Workshop / Seminar">Workshop / Seminar</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Penyelenggara <span class="text-danger">*</span></label>
                            <input type="text" name="penyelenggara" id="edit_penyelenggara" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Lokasi Pelaksanaan</label>
                            <input type="text" name="lokasi" id="edit_lokasi" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_mulai" id="edit_tanggal_mulai" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Tanggal Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_selesai" id="edit_tanggal_selesai" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Realisasi Biaya Pelaksanaan (Rp)</label>
                            <input type="number" name="biaya_realisasi" id="edit_biaya_realisasi" class="form-control" min="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Status Pelaksanaan <span class="text-danger">*</span></label>
                            <select name="status" id="edit_status" class="form-control" required>
                                <option value="Terjadwal">Terjadwal</option>
                                <option value="Sedang Berjalan">Sedang Berjalan</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Dibatalkan">Dibatalkan</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-0">
                            <label class="form-label font-weight-bold">Deskripsi / Sasaran</label>
                            <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info rounded-pill px-4 font-weight-bold shadow-sm">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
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
        // Live search filter peserta
        const filterInput = document.getElementById('filterPesertaInput');
        if (filterInput) {
            filterInput.addEventListener('keyup', function() {
                const filter = this.value.toLowerCase();
                const items = document.querySelectorAll('#pesertaListContainer .peserta-item');
                items.forEach(function(item) {
                    const text = item.textContent.toLowerCase();
                    if (text.includes(filter)) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        }

        // Toggle radio Sumber Pelatihan (Plan vs Ad-hoc)
        const radioPlan = document.getElementById('sumberPlan');
        const radioAdhoc = document.getElementById('sumberAdhoc');
        const wrapperPlan = document.getElementById('wrapperSelectPlan');
        const selectPlan = document.getElementById('selectTrainingPlan');
        const previewBox = document.getElementById('planDetailPreview');
        const previewText = document.getElementById('planDetailText');

        if (radioPlan && radioAdhoc) {
            radioPlan.addEventListener('change', function() {
                if (this.checked) {
                    wrapperPlan.style.display = 'block';
                }
            });
            radioAdhoc.addEventListener('change', function() {
                if (this.checked) {
                    wrapperPlan.style.display = 'none';
                    selectPlan.value = '';
                    if (previewBox) previewBox.classList.add('d-none');
                }
            });
        }

        // Auto-fill saat pilih Training Plan
        if (selectPlan) {
            selectPlan.addEventListener('change', function() {
                const selected = this.options[this.selectedIndex];
                if (this.value && selected) {
                    const nama = selected.getAttribute('data-nama') || '';
                    const kategori = selected.getAttribute('data-kategori') || '';
                    const penyelenggara = selected.getAttribute('data-penyelenggara') || '';
                    const biaya = selected.getAttribute('data-biaya') || '0';
                    const deskripsi = selected.getAttribute('data-deskripsi') || '';
                    const kuartal = selected.getAttribute('data-kuartal') || '';
                    const target = selected.getAttribute('data-target') || '';
                    const rkat = selected.getAttribute('data-rkat') || '';

                    // Auto-fill form fields
                    if (nama) document.getElementById('inputNamaTraining').value = nama;
                    if (kategori) document.getElementById('inputKategori').value = kategori;
                    if (penyelenggara) document.getElementById('inputPenyelenggara').value = penyelenggara;
                    if (biaya && parseInt(biaya) > 0) document.getElementById('inputBiayaRealisasi').value = biaya;
                    if (deskripsi) document.getElementById('inputDeskripsi').value = deskripsi;

                    // Tampilkan preview info plan
                    if (previewBox && previewText) {
                        previewText.innerHTML = `<strong>Kuartal:</strong> ${kuartal} | <strong>Target Peserta:</strong> ${target} | <strong>Anggaran RKAT:</strong> Rp ${parseInt(biaya).toLocaleString('id-ID')} ${rkat ? ' (Ref: ' + rkat + ')' : ''}`;
                        previewBox.classList.remove('d-none');
                    }
                } else {
                    if (previewBox) previewBox.classList.add('d-none');
                }
            });
        }

        // Handle Edit Training Button Click (AJAX populate)
        const editButtons = document.querySelectorAll('.btn-edit-training');
        editButtons.forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const url = "{{ url('admin/training') }}/" + id + "/edit-data";
                const form = document.getElementById('formEditTraining');
                form.action = "{{ url('admin/training') }}/" + id;

                fetch(url)
                    .then(response => response.json())
                    .then(res => {
                        if (res.status === 'success' && res.data) {
                            const d = res.data;
                            document.getElementById('edit_nama_training').value = d.nama_training || '';
                            document.getElementById('edit_training_plan_id').value = d.training_plan_id || '';
                            document.getElementById('edit_kategori').value = d.kategori || '';
                            document.getElementById('edit_jenis').value = d.jenis || 'Internal Kampus';
                            document.getElementById('edit_penyelenggara').value = d.penyelenggara || '';
                            document.getElementById('edit_lokasi').value = d.lokasi || '';
                            document.getElementById('edit_tanggal_mulai').value = d.tanggal_mulai || '';
                            document.getElementById('edit_tanggal_selesai').value = d.tanggal_selesai || '';
                            document.getElementById('edit_biaya_realisasi').value = d.biaya_realisasi || 0;
                            document.getElementById('edit_status').value = d.status || 'Selesai';
                            document.getElementById('edit_deskripsi').value = d.deskripsi || '';

                            $('#modalEditTraining').modal('show');
                        }
                    })
                    .catch(err => {
                        console.error('Error fetching training data:', err);
                        alert('Gagal memuat data pelatihan.');
                    });
            });
        });
    });
</script>
@endsection
