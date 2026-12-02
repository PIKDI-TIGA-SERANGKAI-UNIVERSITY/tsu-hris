@extends('system::template.admin.header')
@section('title', $title ?? 'Mailbox Persuratan SDM')

@section('css')
    <style>
        :root {
            --tsu-primary: #094b54;
            --tsu-primary-dark: #07383f;
            --tsu-primary-light: #cce6e9;
            --tsu-primary-faint: #f0f7f8;
            --tsu-accent-green: #047857;
            --tsu-accent-amber: #b45309;
            --tsu-accent-blue: #0284c7;
        }

        /* Modal Header Titles */
        .modal-header .modal-title,
        .modal-header h5,
        .modal-header h4 {
            color: #ffffff !important;
        }
        .modal-header .close {
            color: #ffffff !important;
            opacity: 0.85;
            text-shadow: none;
        }
        .modal-header .close:hover {
            opacity: 1;
        }

        /* Nav Pills Styling */
        .custom-mailbox-tabs {
            background: #ffffff;
            padding: 6px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
            display: inline-flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        .custom-mailbox-tabs .nav-link {
            border-radius: 9px !important;
            font-weight: 700;
            font-size: 0.9rem;
            color: #475569;
            padding: 9px 18px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }
        .custom-mailbox-tabs .nav-link:hover {
            color: var(--tsu-primary);
            background: var(--tsu-primary-faint);
        }
        .custom-mailbox-tabs .nav-link.active {
            background-color: var(--tsu-primary) !important;
            color: #ffffff !important;
            box-shadow: 0 3px 10px rgba(9, 75, 84, 0.25);
        }
        .custom-mailbox-tabs .nav-link .badge {
            font-size: 0.72rem;
            padding: 3px 7px;
            border-radius: 20px;
        }

        /* Stat Cards */
        .tsu-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1.25rem;
        }
        @media (max-width: 991.98px) {
            .tsu-stat-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 575.98px) {
            .tsu-stat-grid {
                grid-template-columns: 1fr;
            }
        }

        .tsu-stat-card {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            padding: 18px 18px;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease-in-out;
            min-height: 110px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .tsu-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
        }
        .tsu-stat-card__watermark {
            position: absolute;
            right: -6px;
            bottom: -6px;
            font-size: 4rem;
            opacity: 0.16;
            pointer-events: none;
            color: #ffffff;
        }
        .tsu-stat-card--primary {
            background: linear-gradient(135deg, #094b54 0%, #0d9488 100%) !important;
        }
        .tsu-stat-card--warning {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%) !important;
        }
        .tsu-stat-card--info {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%) !important;
        }
        .tsu-stat-card--success {
            background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
        }
        .tsu-stat-card--danger {
            background: linear-gradient(135deg, #e11d48 0%, #be123c 100%) !important;
        }
        .tsu-stat-card__label {
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.95);
            margin-bottom: 2px;
        }
        .tsu-stat-card__value {
            font-size: 1.75rem;
            font-weight: 800;
            line-height: 1.2;
            color: #ffffff;
        }

        /* Filter Panel & Cards */
        .tsu-filter-panel {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.85rem 1rem;
            margin-bottom: 1.15rem;
        }
        .tsu-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            background: #ffffff;
            margin-bottom: 1.5rem;
            overflow: hidden;
        }
        .tsu-card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.95rem 1.25rem;
            font-weight: 700;
            color: var(--tsu-primary-dark);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Table Styling */
        .table-mailbox thead th {
            background-color: var(--tsu-primary-faint) !important;
            color: var(--tsu-primary-dark) !important;
            font-weight: 700 !important;
            font-size: 0.82rem !important;
            border-bottom: 2px solid var(--tsu-primary-light) !important;
            padding: 10px 12px !important;
            vertical-align: middle !important;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }
        .table-mailbox tbody td {
            vertical-align: middle !important;
            padding: 10px 12px !important;
            font-size: 0.86rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .table-mailbox tbody tr:hover {
            background-color: #f8fafc;
        }
    </style>
@endsection

@section('content')
    {{-- Page Header --}}
    <x-tsu-page-header
        title="Mailbox Persuratan SDM"
        subtitle="Pusat tata persuratan SDM terpadu: Surat Masuk & Disposisi, Surat Keluar & Permohonan Pegawai, serta Penerbitan SK Sekretariat"
        icon="fas fa-mail-bulk"
        :breadcrumb="true"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.nomor-surat.index') }}" class="btn btn-sm btn-outline-info mr-1">
                <i class="fas fa-book mr-1"></i> Buku Register Nomor
            </a>
            <button type="button" class="btn btn-sm btn-primary shadow-sm" id="btnRegistrasiSuratMasuk" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary);">
                <i class="fas fa-plus-circle mr-1"></i> Registrasi Surat Masuk
            </button>
        </x-slot>
    </x-tsu-page-header>

    {{-- Main Content Section --}}
    <section class="content">
        <div class="container-fluid">

            {{-- Mailbox Navigation Tabs --}}
            <div class="mb-3">
                <ul class="nav custom-mailbox-tabs" id="mailboxTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="tab-masuk-link" data-toggle="pill" href="#tab-masuk" role="tab">
                            <i class="fas fa-inbox text-warning"></i>
                            <span>1. Kotak Masuk Surat</span>
                            @if(($countsMasuk['terdaftar'] ?? 0) > 0)
                                <span class="badge badge-warning text-dark ml-1">{{ $countsMasuk['terdaftar'] }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-keluar-link" data-toggle="pill" href="#tab-keluar" role="tab">
                            <i class="fas fa-paper-plane text-info"></i>
                            <span>2. Kotak Keluar (Permohonan SDM)</span>
                            @if(($countsKeluar['menunggu'] ?? 0) > 0)
                                <span class="badge badge-danger ml-1">{{ $countsKeluar['menunggu'] }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-sekretariat-link" data-toggle="pill" href="#tab-sekretariat" role="tab">
                            <i class="fas fa-file-signature text-success"></i>
                            <span>3. SK Sekretariat Rektorat</span>
                            @if(($countsSekretariat['perlu_sk'] ?? 0) > 0)
                                <span class="badge badge-primary ml-1">{{ $countsSekretariat['perlu_sk'] }}</span>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Tab Contents --}}
            <div class="tab-content" id="mailboxTabsContent">

                {{-- ============================================================== --}}
                {{-- TAB 1: KOTAK MASUK SURAT & DISPOSISI                           --}}
                {{-- ============================================================== --}}
                <div class="tab-pane fade show active" id="tab-masuk" role="tabpanel">
                    {{-- Stat Cards Surat Masuk --}}
                    <div class="tsu-stat-grid">
                        <div class="tsu-stat-card tsu-stat-card--primary">
                            <div>
                                <div class="tsu-stat-card__label">Total Surat Masuk</div>
                                <div class="tsu-stat-card__value">{{ number_format($countsMasuk['total'] ?? 0) }}</div>
                            </div>
                            <small class="text-white-50"><i class="fas fa-archive mr-1"></i> Seluruh arsip SIKD</small>
                            <i class="fas fa-inbox tsu-stat-card__watermark"></i>
                        </div>
                        <div class="tsu-stat-card tsu-stat-card--warning">
                            <div>
                                <div class="tsu-stat-card__label">Belum Didisposisi</div>
                                <div class="tsu-stat-card__value">{{ number_format($countsMasuk['terdaftar'] ?? 0) }}</div>
                            </div>
                            <small class="text-white-50"><i class="fas fa-clock mr-1"></i> Perlu telaah & instruksi</small>
                            <i class="fas fa-envelope-open-text tsu-stat-card__watermark"></i>
                        </div>
                        <div class="tsu-stat-card tsu-stat-card--info">
                            <div>
                                <div class="tsu-stat-card__label">Didisposisi / Proses</div>
                                <div class="tsu-stat-card__value">{{ number_format($countsMasuk['didisposisi'] ?? 0) }}</div>
                            </div>
                            <small class="text-white-50"><i class="fas fa-spinner fa-spin mr-1"></i> Berada di unit kerja</small>
                            <i class="fas fa-share tsu-stat-card__watermark"></i>
                        </div>
                        <div class="tsu-stat-card tsu-stat-card--success">
                            <div>
                                <div class="tsu-stat-card__label">Selesai Ditindaklanjuti</div>
                                <div class="tsu-stat-card__value">{{ number_format($countsMasuk['selesai'] ?? 0) }}</div>
                            </div>
                            <small class="text-white-50"><i class="fas fa-check-circle mr-1"></i> Selesai paripurna</small>
                            <i class="fas fa-clipboard-check tsu-stat-card__watermark"></i>
                        </div>
                    </div>

                    {{-- Filter Panel Surat Masuk --}}
                    <div class="tsu-filter-panel">
                        <div class="row align-items-center">
                            <div class="col-md-3 col-12 mb-2 mb-md-0">
                                <label class="small font-weight-bold text-muted mb-1">Sifat Surat</label>
                                <select id="filter_sifat_masuk" class="form-control form-control-sm">
                                    <option value="">Semua Sifat Surat</option>
                                    <option value="biasa">Biasa</option>
                                    <option value="penting">Penting</option>
                                    <option value="segera">Segera / Mendesak</option>
                                    <option value="rahasia">Rahasia</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-12 mb-2 mb-md-0">
                                <label class="small font-weight-bold text-muted mb-1">Status Disposisi</label>
                                <select id="filter_status_masuk" class="form-control form-control-sm">
                                    <option value="">Semua Status</option>
                                    <option value="terdaftar">Belum Didisposisi</option>
                                    <option value="didisposisi">Sudah Didisposisikan</option>
                                    <option value="proses_unit">Sedang Diproses Unit</option>
                                    <option value="selesai">Selesai</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-12 mb-2 mb-md-0">
                                <label class="small font-weight-bold text-muted mb-1">Aksi Cepat</label>
                                <div class="d-flex" style="gap: 5px;">
                                    <button type="button" class="btn btn-sm btn-info w-100" id="btnFilterMasuk">
                                        <i class="fas fa-filter mr-1"></i> Terapkan
                                    </button>
                                    <button type="button" class="btn btn-sm btn-light border" id="btnResetFilterMasuk">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Table Card Surat Masuk --}}
                    <div class="tsu-card">
                        <div class="tsu-card-header">
                            <span><i class="fas fa-inbox text-warning mr-1"></i> Daftar Arsip Surat Masuk &amp; SIKD</span>
                            <span class="badge badge-light border text-muted">Auto No. Agenda SIKD</span>
                        </div>
                        <div class="card-body p-3">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover w-100 table-mailbox" id="table-surat-masuk">
                                    <thead>
                                        <tr>
                                            <th width="3%" class="text-center">No</th>
                                            <th width="12%">No. Agenda</th>
                                            <th width="14%">No. Surat Asal</th>
                                            <th width="15%">Pengirim</th>
                                            <th width="18%">Perihal</th>
                                            <th width="8%" class="text-center">Sifat</th>
                                            <th width="18%">Disposisi &amp; Unit</th>
                                            <th width="6%" class="text-center">Status</th>
                                            <th width="6%" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ============================================================== --}}
                {{-- TAB 2: KOTAK KELUAR & PERMOHONAN SURAT SDM                    --}}
                {{-- ============================================================== --}}
                <div class="tab-pane fade" id="tab-keluar" role="tabpanel">
                    {{-- Stat Cards Kotak Keluar --}}
                    <div class="tsu-stat-grid">
                        <div class="tsu-stat-card tsu-stat-card--warning">
                            <div>
                                <div class="tsu-stat-card__label">Menunggu Verifikasi</div>
                                <div class="tsu-stat-card__value">{{ number_format($countsKeluar['menunggu'] ?? 0) }}</div>
                            </div>
                            <small class="text-white-50"><i class="fas fa-user-clock mr-1"></i> Permohonan baru dari pegawai</small>
                            <i class="fas fa-envelope tsu-stat-card__watermark"></i>
                        </div>
                        <div class="tsu-stat-card tsu-stat-card--info">
                            <div>
                                <div class="tsu-stat-card__label">Sedang Diproses</div>
                                <div class="tsu-stat-card__value">{{ number_format($countsKeluar['diproses'] ?? 0) }}</div>
                            </div>
                            <small class="text-white-50"><i class="fas fa-cogs mr-1"></i> Penyiapan naskah &amp; ttd</small>
                            <i class="fas fa-file-alt tsu-stat-card__watermark"></i>
                        </div>
                        <div class="tsu-stat-card tsu-stat-card--success">
                            <div>
                                <div class="tsu-stat-card__label">Selesai Diterbitkan</div>
                                <div class="tsu-stat-card__value">{{ number_format($countsKeluar['selesai'] ?? 0) }}</div>
                            </div>
                            <small class="text-white-50"><i class="fas fa-check-double mr-1"></i> Surat resmi siap diunduh</small>
                            <i class="fas fa-check-circle tsu-stat-card__watermark"></i>
                        </div>
                        <div class="tsu-stat-card tsu-stat-card--danger">
                            <div>
                                <div class="tsu-stat-card__label">Ditolak / Batal</div>
                                <div class="tsu-stat-card__value">{{ number_format($countsKeluar['ditolak'] ?? 0) }}</div>
                            </div>
                            <small class="text-white-50"><i class="fas fa-ban mr-1"></i> Berkas tidak memenuhi syarat</small>
                            <i class="fas fa-times-circle tsu-stat-card__watermark"></i>
                        </div>
                    </div>

                    {{-- Filter Panel Kotak Keluar --}}
                    <div class="tsu-filter-panel">
                        <div class="row align-items-center">
                            <div class="col-md-3 col-12 mb-2 mb-md-0">
                                <label class="small font-weight-bold text-muted mb-1">Status Permohonan</label>
                                <select id="filter_status_keluar" class="form-control form-control-sm">
                                    <option value="">Semua Status</option>
                                    <option value="menunggu">Menunggu</option>
                                    <option value="diproses">Sedang Diproses</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="ditolak">Ditolak</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-12 mb-2 mb-md-0">
                                <label class="small font-weight-bold text-muted mb-1">Aksi Cepat</label>
                                <div class="d-flex" style="gap: 5px;">
                                    <button type="button" class="btn btn-sm btn-info w-100" id="btnFilterKeluar">
                                        <i class="fas fa-filter mr-1"></i> Terapkan
                                    </button>
                                    <button type="button" class="btn btn-sm btn-light border" id="btnResetFilterKeluar">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Table Card Kotak Keluar --}}
                    <div class="tsu-card">
                        <div class="tsu-card-header">
                            <span><i class="fas fa-paper-plane text-info mr-1"></i> Layanan Pengajuan Surat SDM Pegawai (Kotak Keluar)</span>
                            <span class="badge badge-light border text-muted">Terintegrasi Generator Nomor TSU</span>
                        </div>
                        <div class="card-body p-3">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover w-100 table-mailbox" id="table-admin-surat">
                                    <thead>
                                        <tr>
                                            <th width="4%" class="text-center">No</th>
                                            <th width="14%">No. Tiket</th>
                                            <th width="20%">Pegawai Pemohon</th>
                                            <th width="24%">Jenis Permohonan Surat</th>
                                            <th width="14%">Tgl Pengajuan</th>
                                            <th width="10%" class="text-center">Status</th>
                                            <th width="14%" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ============================================================== --}}
                {{-- TAB 3: SK SEKRETARIAT REKTORAT                                 --}}
                {{-- ============================================================== --}}
                <div class="tab-pane fade" id="tab-sekretariat" role="tabpanel">
                    {{-- Stat Cards SK Sekretariat --}}
                    <div class="tsu-stat-grid">
                        <div class="tsu-stat-card tsu-stat-card--primary">
                            <div>
                                <div class="tsu-stat-card__label">Total Tugas SK</div>
                                <div class="tsu-stat-card__value">{{ number_format($countsSekretariat['total'] ?? 0) }}</div>
                            </div>
                            <small class="text-white-50"><i class="fas fa-stamp mr-1"></i> Diteruskan dari SDM</small>
                            <i class="fas fa-file-signature tsu-stat-card__watermark"></i>
                        </div>
                        <div class="tsu-stat-card tsu-stat-card--warning">
                            <div>
                                <div class="tsu-stat-card__label">Menunggu SK / Proses</div>
                                <div class="tsu-stat-card__value">{{ number_format($countsSekretariat['perlu_sk'] ?? 0) }}</div>
                            </div>
                            <small class="text-white-50"><i class="fas fa-hourglass-half mr-1"></i> Draf SK disiapkan</small>
                            <i class="fas fa-clock tsu-stat-card__watermark"></i>
                        </div>
                        <div class="tsu-stat-card tsu-stat-card--info">
                            <div>
                                <div class="tsu-stat-card__label">Hardfile Siap Diambil</div>
                                <div class="tsu-stat-card__value">{{ number_format($countsSekretariat['hardfile_siap'] ?? 0) }}</div>
                            </div>
                            <small class="text-white-50"><i class="fas fa-hand-holding mr-1"></i> Siap diambil di Sekretariat</small>
                            <i class="fas fa-box-open tsu-stat-card__watermark"></i>
                        </div>
                        <div class="tsu-stat-card tsu-stat-card--success">
                            <div>
                                <div class="tsu-stat-card__label">SK Selesai / Terbit</div>
                                <div class="tsu-stat-card__value">{{ number_format($countsSekretariat['selesai'] ?? 0) }}</div>
                            </div>
                            <small class="text-white-50"><i class="fas fa-check-circle mr-1"></i> SK bernomor &amp; softfile terunggah</small>
                            <i class="fas fa-clipboard-check tsu-stat-card__watermark"></i>
                        </div>
                    </div>

                    {{-- Filter Panel SK Sekretariat --}}
                    <div class="tsu-filter-panel">
                        <div class="row align-items-center">
                            <div class="col-md-3 col-12 mb-2 mb-md-0">
                                <label class="small font-weight-bold text-muted mb-1">Status Alur</label>
                                <select id="filter_status_sekretariat" class="form-control form-control-sm">
                                    <option value="">Semua Status Alur</option>
                                    <option value="diproses">Sedang Diproses</option>
                                    <option value="selesai">Selesai</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-12 mb-2 mb-md-0">
                                <label class="small font-weight-bold text-muted mb-1">Status Hardfile (Fisik)</label>
                                <select id="filter_hardfile_sekretariat" class="form-control form-control-sm">
                                    <option value="">Semua Status Fisik</option>
                                    <option value="belum_siap">Belum Siap</option>
                                    <option value="siap_diambil">Siap Diambil di Rektorat</option>
                                    <option value="telah_diterima_sdm">Telah Diterima SDM</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-12 mb-2 mb-md-0">
                                <label class="small font-weight-bold text-muted mb-1">Aksi Cepat</label>
                                <div class="d-flex" style="gap: 5px;">
                                    <button type="button" class="btn btn-sm btn-info w-100" id="btnFilterSekretariat">
                                        <i class="fas fa-filter mr-1"></i> Terapkan
                                    </button>
                                    <button type="button" class="btn btn-sm btn-light border" id="btnResetFilterSekretariat">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Table Card SK Sekretariat --}}
                    <div class="tsu-card">
                        <div class="tsu-card-header">
                            <span><i class="fas fa-file-signature text-success mr-1"></i> Alur Penerbitan SK Rektorat &amp; Sekretariat</span>
                            <span class="badge badge-light border text-muted">Tracking Hardfile &amp; Softfile</span>
                        </div>
                        <div class="card-body p-3">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover w-100 table-mailbox" id="table-sekretariat-sk">
                                    <thead>
                                        <tr>
                                            <th width="4%" class="text-center">No</th>
                                            <th width="14%">No. Tiket</th>
                                            <th width="20%">Pemohon &amp; Unit</th>
                                            <th width="26%">Permintaan Surat &amp; Catatan SDM</th>
                                            <th width="11%" class="text-center">Status SK</th>
                                            <th width="12%" class="text-center">Hardfile Fisik</th>
                                            <th width="13%" class="text-center">Aksi / Tindakan</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    {{-- ============================================================== --}}
    {{-- SHARED MODAL CONTAINER                                         --}}
    {{-- ============================================================== --}}
    <div class="modal fade" id="modalGeneric" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content" id="modalGenericContent" style="border-radius: 12px; overflow: hidden;">
                {{-- Form Loaded via AJAX --}}
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        var tableMasuk = null;
        var tableKeluar = null;
        var tableSekretariat = null;

        // Initialize Tab 1 (Kotak Masuk)
        function initTableMasuk() {
            if (tableMasuk) return;
            tableMasuk = $('#table-surat-masuk').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: "{{ route('admin.surat-masuk.json') }}",
                    data: function(d) {
                        d.sifat_surat = $('#filter_sifat_masuk').val();
                        d.status = $('#filter_status_masuk').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center font-weight-bold' },
                    { data: 'no_agenda', name: 'no_agenda', className: 'font-weight-bold text-dark' },
                    { data: 'no_surat_asal', name: 'no_surat_asal' },
                    { data: 'pengirim_instansi', name: 'pengirim_instansi', className: 'font-weight-600 text-dark' },
                    { data: 'perihal', name: 'perihal' },
                    { data: 'sifat_badge', name: 'sifat_surat', className: 'text-center' },
                    { data: 'ringkasan_disposisi', name: 'ringkasan_disposisi', orderable: false },
                    { data: 'status_badge', name: 'status', className: 'text-center' },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
                ],
                order: [[1, 'desc']],
                language: { url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json' }
            });
        }

        // Initialize Tab 2 (Kotak Keluar)
        function initTableKeluar() {
            if (tableKeluar) {
                tableKeluar.columns.adjust().draw();
                return;
            }
            tableKeluar = $('#table-admin-surat').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: "{{ route('admin.request-surat.admin-json') }}",
                    data: function(d) {
                        d.status = $('#filter_status_keluar').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center font-weight-bold' },
                    { data: 'nomor_tiket', name: 'nomor_tiket', className: 'font-weight-bold text-dark' },
                    { data: 'pemohon', name: 'pegawai.nama' },
                    { data: 'jenis_surat', name: 'jenis_surat' },
                    { data: 'tgl_pengajuan', name: 'created_at' },
                    { data: 'status_badge', name: 'status', className: 'text-center text-nowrap' },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
                ],
                order: [[1, 'desc']],
                language: { url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json' }
            });
        }

        // Initialize Tab 3 (SK Sekretariat)
        function initTableSekretariat() {
            if (tableSekretariat) {
                tableSekretariat.columns.adjust().draw();
                return;
            }
            tableSekretariat = $('#table-sekretariat-sk').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: "{{ route('admin.request-surat.sekretariat-json') }}",
                    data: function(d) {
                        d.status = $('#filter_status_sekretariat').val();
                        d.status_hardfile = $('#filter_hardfile_sekretariat').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center font-weight-bold' },
                    { data: 'tiket_info', name: 'nomor_tiket' },
                    { data: 'pemohon', name: 'pegawai.nama' },
                    { data: 'permohonan', name: 'jenis_surat' },
                    { data: 'status_badge', name: 'status', className: 'text-center' },
                    { data: 'hardfile_badge', name: 'status_hardfile', className: 'text-center' },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
                ],
                order: [[1, 'desc']],
                language: { url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json' }
            });
        }

        // Always init Tab 1 on load
        initTableMasuk();

        // Check if hash points to Tab 2 or Tab 3 on initial page load
        var initialHash = window.location.hash;
        if (initialHash === '#tab-keluar') {
            $('#mailboxTabs a[href="#tab-keluar"]').tab('show');
            initTableKeluar();
        } else if (initialHash === '#tab-sekretariat') {
            $('#mailboxTabs a[href="#tab-sekretariat"]').tab('show');
            initTableSekretariat();
        }

        // Lazy initialize or adjust on Tab switch
        $('a[data-toggle="pill"]').on('shown.bs.tab', function (e) {
            var target = $(e.target).attr("href");
            window.location.hash = target;
            if (target === '#tab-masuk') {
                if (tableMasuk) tableMasuk.columns.adjust().draw();
            } else if (target === '#tab-keluar') {
                initTableKeluar();
            } else if (target === '#tab-sekretariat') {
                initTableSekretariat();
            }
        });

        // ==============================================================
        // FILTERS
        // ==============================================================
        $('#btnFilterMasuk').click(function() { if (tableMasuk) tableMasuk.draw(); });
        $('#btnResetFilterMasuk').click(function() {
            $('#filter_sifat_masuk').val('');
            $('#filter_status_masuk').val('');
            if (tableMasuk) tableMasuk.draw();
        });

        $('#btnFilterKeluar').click(function() { if (tableKeluar) tableKeluar.draw(); });
        $('#btnResetFilterKeluar').click(function() {
            $('#filter_status_keluar').val('');
            if (tableKeluar) tableKeluar.draw();
        });

        $('#btnFilterSekretariat').click(function() { if (tableSekretariat) tableSekretariat.draw(); });
        $('#btnResetFilterSekretariat').click(function() {
            $('#filter_status_sekretariat').val('');
            $('#filter_hardfile_sekretariat').val('');
            if (tableSekretariat) tableSekretariat.draw();
        });

        // ==============================================================
        // ACTIONS: TAB 1 (KOTAK MASUK)
        // ==============================================================
        // Registrasi Surat Masuk
        $(document).on('click', '#btnRegistrasiSuratMasuk, .btn-registrasi-surat-masuk', function() {
            $('#modalGenericContent').html('<div class="p-5 text-center"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><div class="mt-2">Memuat formulir registrasi...</div></div>');
            $('#modalGeneric').modal('show');
            $.get("{{ route('admin.surat-masuk.create-modal') }}", function(html) {
                $('#modalGenericContent').html(html);
            }).fail(function() {
                Swal.fire('Error', 'Gagal memuat form registrasi surat masuk.', 'error');
                $('#modalGeneric').modal('hide');
            });
        });

        $(document).on('submit', '#formSuratMasuk', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var btn = $('#btnSubmitSuratMasuk');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    $('#modalGeneric').modal('hide');
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Surat masuk berhasil diregistrasi.', timer: 2000, showConfirmButton: false });
                    if (tableMasuk) tableMasuk.draw();
                },
                error: function(xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.';
                    Swal.fire('Gagal', msg, 'error');
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Surat Masuk');
                }
            });
        });

        // Disposisi Surat Masuk
        $(document).on('click', '.btn-modal-disposisi', function() {
            var url = $(this).data('url');
            $('#modalGenericContent').html('<div class="p-5 text-center"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><div class="mt-2">Memuat lembar disposisi...</div></div>');
            $('#modalGeneric').modal('show');
            $.get(url, function(html) {
                $('#modalGenericContent').html(html);
            }).fail(function() {
                Swal.fire('Error', 'Gagal memuat form disposisi.', 'error');
                $('#modalGeneric').modal('hide');
            });
        });

        $(document).on('submit', '#formDisposisi', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var btn = $('#btnSubmitDisposisi');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan Disposisi...');

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    $('#modalGeneric').modal('hide');
                    Swal.fire({ icon: 'success', title: 'Disposisi Terkirim', text: res.message || 'Instruksi disposisi berhasil diteruskan ke unit tujuan.', timer: 2500, showConfirmButton: false });
                    if (tableMasuk) tableMasuk.draw();
                },
                error: function(xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.';
                    Swal.fire('Gagal', msg, 'error');
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> Kirim Disposisi');
                }
            });
        });

        // Detail Surat Masuk
        $(document).on('click', '.btn-detail-sm', function(e) {
            e.preventDefault();
            var url = $(this).data('url');
            $('#modalGenericContent').html('<div class="p-5 text-center"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><div class="mt-2">Memuat rincian surat masuk...</div></div>');
            $('#modalGeneric').modal('show');
            $.get(url, function(html) {
                $('#modalGenericContent').html(html);
            });
        });

        // ==============================================================
        // ACTIONS: TAB 2 (KOTAK KELUAR)
        // ==============================================================
        // Mulai Proses Surat SDM
        $(document).on('click', '.btn-proses-surat', function(e) {
            e.preventDefault();
            var url = $(this).data('url');
            Swal.fire({
                title: 'Mulai Proses Surat?',
                text: 'Status permohonan akan diubah menjadi "Sedang Diproses" dan pemohon akan melihat status aktif ini.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#094b54',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Mulai Proses',
                cancelButtonText: 'Batal'
            }).then((res) => {
                if (res.isConfirmed) {
                    $.post(url, { _token: "{{ csrf_token() }}" }, function(resp) {
                        Swal.fire({ icon: 'success', title: 'Diproses', text: resp.message, timer: 1800, showConfirmButton: false });
                        if (tableKeluar) tableKeluar.draw();
                    }).fail(function() {
                        Swal.fire('Gagal', 'Terjadi kesalahan sistem.', 'error');
                    });
                }
            });
        });

        // Teruskan Surat SDM
        $(document).on('click', '.btn-modal-teruskan', function(e) {
            e.preventDefault();
            var url = $(this).data('url');
            $('#modalGenericContent').html('<div class="p-5 text-center"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><div class="mt-2">Memuat formulir terusan...</div></div>');
            $('#modalGeneric').modal('show');
            $.get(url, function(html) { $('#modalGenericContent').html(html); });
        });

        $(document).on('submit', '#form-admin-teruskan-surat', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    $('#modalGeneric').modal('hide');
                    Swal.fire({ icon: 'success', title: 'Diteruskan', text: res.message, timer: 2000, showConfirmButton: false });
                    if (tableKeluar) tableKeluar.draw();
                    if (tableSekretariat) tableSekretariat.draw();
                },
                error: function(xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.';
                    Swal.fire('Gagal', msg, 'error');
                }
            });
        });

        // Selesai Surat SDM
        $(document).on('click', '.btn-modal-selesai', function(e) {
            e.preventDefault();
            var url = $(this).data('url');
            $('#modalGenericContent').html('<div class="p-5 text-center"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><div class="mt-2">Memuat formulir penerbitan surat...</div></div>');
            $('#modalGeneric').modal('show');
            $.get(url, function(html) { $('#modalGenericContent').html(html); });
        });

        $(document).on('submit', '#form-admin-selesai-surat', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    $('#modalGeneric').modal('hide');
                    Swal.fire({ icon: 'success', title: 'Surat Terbit', text: res.message, timer: 2500, showConfirmButton: false });
                    if (tableKeluar) tableKeluar.draw();
                },
                error: function(xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.';
                    Swal.fire('Gagal', msg, 'error');
                }
            });
        });

        // Tolak Surat SDM
        $(document).on('click', '.btn-modal-tolak', function(e) {
            e.preventDefault();
            var url = $(this).data('url');
            $('#modalGenericContent').html('<div class="p-5 text-center"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><div class="mt-2">Memuat modal penolakan...</div></div>');
            $('#modalGeneric').modal('show');
            $.get(url, function(html) { $('#modalGenericContent').html(html); });
        });

        $(document).on('submit', '#form-admin-tolak-surat', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    $('#modalGeneric').modal('hide');
                    Swal.fire({ icon: 'success', title: 'Ditolak', text: res.message, timer: 2000, showConfirmButton: false });
                    if (tableKeluar) tableKeluar.draw();
                },
                error: function(xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.';
                    Swal.fire('Gagal', msg, 'error');
                }
            });
        });

        // Detail Tiket Surat (Kotak Keluar & SK Sekretariat)
        $(document).on('click', '.btn-detail-surat', function(e) {
            e.preventDefault();
            var url = $(this).data('url');
            $('#modalGenericContent').html('<div class="p-5 text-center"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><div class="mt-2">Memuat rincian tiket permohonan...</div></div>');
            $('#modalGeneric').modal('show');
            $.get(url, function(html) { $('#modalGenericContent').html(html); });
        });

        // ==============================================================
        // ACTIONS: TAB 3 (SK SEKRETARIAT)
        // ==============================================================
        // Selesai SK Sekretariat Modal
        $(document).on('click', '.btn-modal-sekretariat-selesai', function(e) {
            e.preventDefault();
            var url = $(this).data('url');
            $('#modalGenericContent').html('<div class="p-5 text-center"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><div class="mt-2">Memuat form penyelesaian SK Rektorat...</div></div>');
            $('#modalGeneric').modal('show');
            $.get(url, function(html) { $('#modalGenericContent').html(html); });
        });

        $(document).on('submit', '#formSekretariatSelesai', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var btn = $('#btnSubmitSekretariat');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menerbitkan SK...');

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    $('#modalGeneric').modal('hide');
                    Swal.fire({ icon: 'success', title: 'SK Terbit', text: res.message || 'Penerbitan SK berhasil diselesaikan.', timer: 2500, showConfirmButton: false });
                    if (tableSekretariat) tableSekretariat.draw();
                    if (tableKeluar) tableKeluar.draw();
                },
                error: function(xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.';
                    Swal.fire('Gagal', msg, 'error');
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="fas fa-check-circle mr-1"></i> Terbitkan SK &amp; Selesaikan');
                }
            });
        });

        // Update Hardfile Status
        $(document).on('click', '.btn-update-hardfile, .btn-confirm-hardfile', function(e) {
            e.preventDefault();
            var url = $(this).data('url');
            var status = $(this).data('status') || 'telah_diterima_sdm';

            Swal.fire({
                title: 'Konfirmasi Hardfile SK?',
                text: 'Konfirmasi bahwa berkas fisik/hardfile SK bertandatangan basah telah diserahkan dan diterima oleh SDM.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#094b54',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Konfirmasi Diterima',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post(url, {
                        _token: "{{ csrf_token() }}",
                        status_hardfile: status
                    }, function(res) {
                        Swal.fire({ icon: 'success', title: 'Terkonfirmasi', text: res.message, timer: 2000, showConfirmButton: false });
                        if (tableSekretariat) tableSekretariat.draw();
                    }).fail(function() {
                        Swal.fire('Gagal', 'Terjadi kesalahan sistem.', 'error');
                    });
                }
            });
        });
    });
</script>
@endsection
