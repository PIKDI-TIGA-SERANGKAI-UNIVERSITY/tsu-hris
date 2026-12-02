@extends('system::template.admin.header')
@section('title', $title ?? 'Peminjaman Ruangan Kampus')

@section('link_href')
    <style>
        .tsu-stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 1rem;
            margin-bottom: 1.25rem;
        }
        .tsu-stat-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 1.15rem 1.25rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 6px rgba(9, 75, 84, 0.04);
            display: flex;
            align-items: center;
            gap: 1.1rem;
            transition: all 0.2s ease;
        }
        .tsu-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(9, 75, 84, 0.08);
        }
        .tsu-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }
        .custom-filter-tabs {
            background: #ffffff;
            padding: 5px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            display: inline-flex;
            gap: 5px;
            flex-wrap: wrap;
        }
        .custom-filter-tabs .btn-filter-tab {
            border: none;
            background: transparent;
            font-weight: 600;
            font-size: 0.85rem;
            color: #64748b;
            padding: 6px 14px;
            border-radius: 8px;
            transition: all 0.15s ease;
        }
        .custom-filter-tabs .btn-filter-tab.active {
            background: #094b54;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(9, 75, 84, 0.25);
        }
        .collision-box {
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.85rem;
            display: none;
            margin-top: 8px;
        }

        /* Timetable Matrix Styling */
        .table-matrix {
            border-collapse: separate !important;
            border-spacing: 0;
            border: 1px solid #e2e8f0;
        }
        .table-matrix th {
            background-color: #f8fafc;
            color: #1e293b;
            font-size: 0.83rem;
            font-weight: 700;
            text-align: center;
            vertical-align: middle;
            border-bottom: 2px solid #cbd5e1;
            border-right: 1px solid #e2e8f0;
            padding: 10px 8px;
        }
        .table-matrix td {
            border-right: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            padding: 6px 8px;
            vertical-align: middle;
            font-size: 0.82rem;
            height: 48px;
        }
        .matrix-time-col {
            background-color: #f8fafc;
            font-weight: 600;
            color: #475569;
            text-align: center;
            white-space: nowrap;
            width: 110px;
            font-size: 0.8rem;
        }
        .slot-free {
            background-color: #f0fdf4 !important;
            text-align: center;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .slot-free:hover {
            background-color: #dcfce7 !important;
            box-shadow: inset 0 0 0 2px #22c55e;
        }
        .slot-free i {
            color: #16a34a;
            font-size: 1rem;
        }
        .slot-booked-ga {
            background-color: #dbeafe !important;
            border: 1px solid #93c5fd !important;
            border-radius: 6px;
            color: #1e40af;
            cursor: pointer;
            padding: 6px 8px !important;
            transition: transform 0.1s ease;
        }
        .slot-booked-ga:hover {
            transform: scale(0.99);
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.15);
        }
        .slot-booked-unit {
            background-color: #fee2e2 !important;
            border: 1px solid #fca5a5 !important;
            border-radius: 6px;
            color: #991b1b;
            cursor: pointer;
            padding: 6px 8px !important;
            transition: transform 0.1s ease;
        }
        .slot-booked-unit:hover {
            transform: scale(0.99);
            box-shadow: 0 2px 6px rgba(220, 38, 38, 0.15);
        }
        .legend-indicator {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.8rem;
            color: #475569;
            font-weight: 500;
        }
        .legend-box {
            width: 14px;
            height: 14px;
            border-radius: 3px;
            display: inline-block;
        }
        .btn-teal {
            background-color: #094b54;
            color: #ffffff;
            border-color: #094b54;
        }
        .btn-teal:hover, .btn-teal.active {
            background-color: #06343b;
            color: #ffffff;
        }
        .room-search-card {
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }
        .room-list-scroll {
            max-height: 520px;
            overflow-y: auto;
        }
        .room-list-item {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 8px;
            background: #ffffff;
            transition: all 0.15s ease;
        }
        .room-list-item:hover {
            border-color: #094b54;
            background-color: #f8fafc;
        }

        /* Modal Header & Title Visibility Override */
        .modal-header {
            background: #094b54 !important;
            padding: 0.95rem 1.25rem !important;
            border-bottom: 2px solid #146c78 !important;
        }
        .modal-header .modal-title,
        .modal-header .modal-title h5,
        .modal-header .modal-title span:not(.badge),
        .modal-header .modal-title i {
            color: #ffffff !important;
        }
        .modal-header .modal-title {
            font-size: 1.05rem !important;
            font-weight: 700 !important;
            letter-spacing: 0.01em;
        }
        .modal-header .close {
            color: #ffffff !important;
            opacity: 0.85 !important;
            text-shadow: none !important;
            font-size: 1.5rem !important;
        }
        .modal-header .close:hover {
            opacity: 1 !important;
        }
    </style>
@endsection

@section('content')
    <x-tsu-page-header
        title="Peminjaman Ruangan Kampus"
        subtitle="Kelola dan verifikasi permohonan peminjaman ruangan kampus TSU dengan visualisasi matriks jadwal"
        :icon="$menuIcon ?? 'fas fa-chalkboard-teacher'"
        :breadcrumb="true"
    >
        <x-slot name="actions">
            <button type="button" class="btn btn-outline-secondary btn-sm mr-2" id="btn-reload" title="Refresh Data">
                <i class="fas fa-sync-alt mr-1"></i> Refresh
            </button>
            <button type="button" class="btn btn-primary btn-sm font-weight-bold" id="btn-create-peminjaman">
                <i class="fas fa-calendar-plus mr-1"></i> Ajukan Peminjaman Ruangan
            </button>
        </x-slot>
    </x-tsu-page-header>

    <div class="container-fluid px-3">
        {{-- TOP STAT CARDS MATCHING MOCKUP --}}
        <div class="tsu-stat-grid">
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon text-white" style="background-color: #0284c7;">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">Total Ruangan</div>
                    <div class="h4 mb-0 font-weight-bold text-dark" id="stat-total">{{ $stats['total'] ?? 0 }}</div>
                </div>
            </div>
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon text-white" style="background-color: #16a34a;">
                    <i class="fas fa-check"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">Tersedia (Hari Ini)</div>
                    <div class="h4 mb-0 font-weight-bold text-success" id="stat-tersedia">{{ $stats['tersedia'] ?? 0 }}</div>
                </div>
            </div>
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon text-white" style="background-color: #ef4444;">
                    <i class="fas fa-door-closed"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">Terpakai (Hari Ini)</div>
                    <div class="h4 mb-0 font-weight-bold text-danger" id="stat-terpakai">{{ $stats['terpakai'] ?? 0 }}</div>
                </div>
            </div>
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon text-white" style="background-color: #3b82f6;">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">
                        Terplot oleh GA <i class="fas fa-info-circle text-muted ml-1" title="Jadwal institusi yang dipetakan langsung oleh General Affair"></i>
                    </div>
                    <div class="h4 mb-0 font-weight-bold text-primary" id="stat-terplot-ga">{{ $stats['terplot_ga'] ?? 0 }}</div>
                </div>
            </div>
        </div>

        {{-- NOTICE BANNER --}}
        <div class="alert alert-info border-0 shadow-sm d-flex align-items-center mb-3" style="border-radius: 10px; background-color: #e0f2fe; color: #0369a1;">
            <i class="fas fa-info-circle fa-lg mr-3 text-info"></i>
            <div class="small" style="line-height: 1.45;">
                <strong>Berikut adalah ketersediaan ruangan hari ini.</strong><br>
                Jadwal dengan label <strong>"GA"</strong> merupakan kegiatan yang telah dipetakan oleh General Affair (GA). Silakan pilih waktu dan ruangan yang tersedia untuk mengajukan peminjaman.
            </div>
        </div>

        {{-- 2-COLUMN SPLIT LAYOUT --}}
        <div class="row">
            {{-- LEFT COLUMN: DAFTAR RUANGAN --}}
            <div class="col-xl-3 col-lg-4 mb-3">
                <div class="card shadow-sm border-0 room-search-card h-100">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 font-weight-bold text-dark">
                            <i class="fas fa-building text-primary mr-2"></i> Daftar Ruangan
                        </h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="input-group input-group-sm mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white border-right-0"><i class="fas fa-search text-muted"></i></span>
                            </div>
                            <input type="text" class="form-control border-left-0" id="searchRuanganInput" placeholder="Cari nama ruangan...">
                        </div>

                        <div class="room-list-scroll pr-1" id="roomListWrapper">
                            @foreach($scheduleData['ruangans'] as $room)
                                <div class="room-list-item d-flex align-items-center justify-content-between" data-room-name="{{ strtolower($room['nama']) }}">
                                    <div class="d-flex align-items-center" style="gap: 10px;">
                                        <div class="rounded bg-light text-primary d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; font-size: 1.1rem;">
                                            <i class="fas fa-chalkboard"></i>
                                        </div>
                                        <div>
                                            <div class="font-weight-bold text-dark" style="font-size: 0.88rem;">{{ $room['nama'] }}</div>
                                            <div class="small text-muted"><i class="fas fa-users mr-1"></i>Kapasitas: {{ $room['kapasitas'] }} orang</div>
                                        </div>
                                    </div>
                                    <div>
                                        @if($room['status_key'] === 'terplot_ga')
                                            <span class="badge badge-primary px-2 py-1" style="font-size: 0.75rem;"><i class="fas fa-shield-alt mr-1"></i>Terplot GA</span>
                                        @elseif($room['status_key'] === 'terpakai')
                                            <span class="badge badge-danger px-2 py-1" style="font-size: 0.75rem;"><i class="fas fa-times-circle mr-1"></i>Terpakai</span>
                                        @else
                                            <span class="badge badge-success px-2 py-1" style="font-size: 0.75rem;"><i class="fas fa-check mr-1"></i>Tersedia</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN: JADWAL KETERSEDIAAN RUANGAN (MATRIX TIMETABLE) --}}
            <div class="col-xl-9 col-lg-8 mb-3">
                <div class="card shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
                    {{-- Header with Legends --}}
                    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="font-weight-bold text-dark" style="font-size: 0.95rem;">
                            <i class="far fa-calendar-alt text-teal mr-2"></i> Jadwal Ketersediaan Ruangan
                        </div>
                        <div class="d-flex align-items-center flex-wrap" style="gap: 12px;">
                            <span class="legend-indicator">
                                <span class="legend-box" style="background-color: #dbeafe; border: 1px solid #93c5fd;"></span> Jadwal GA (terplot)
                            </span>
                            <span class="legend-indicator">
                                <span class="legend-box" style="background-color: #fee2e2; border: 1px solid #fca5a5;"></span> Peminjaman Unit/Bagian
                            </span>
                            <span class="legend-indicator">
                                <i class="fas fa-check text-success mr-1"></i> Tersedia
                            </span>
                            <span class="legend-indicator">
                                <span class="legend-box" style="background-color: #e2e8f0;"></span> Tidak tersedia
                            </span>
                        </div>
                    </div>

                    {{-- Filters & View Switcher Bar --}}
                    <div class="p-3 border-bottom bg-light d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center flex-wrap" style="gap: 12px;">
                            <div class="d-flex align-items-center">
                                <span class="small font-weight-bold text-muted mr-2">Tanggal:</span>
                                <input type="date" class="form-control form-control-sm" id="matrix_filter_tanggal" value="{{ $selectedDate }}" style="width: 170px;">
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="small font-weight-bold text-muted mr-2">Unit/Bagian:</span>
                                <select class="form-control form-control-sm" id="matrix_filter_unit" style="width: 170px;">
                                    <option value="">Semua Bagian</option>
                                    @foreach($units as $u)
                                        <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="small font-weight-bold text-muted mr-2">Ruangan:</span>
                                <select class="form-control form-control-sm" id="matrix_filter_ruangan" style="width: 180px;">
                                    <option value="">Semua Ruangan</option>
                                    @foreach($ruangans as $r)
                                        <option value="{{ $r->id }}">{{ $r->nama_ruangan }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-teal active font-weight-bold" id="btnToggleMatrix">
                                <i class="fas fa-table mr-1"></i> Tampilan Tabel
                            </button>
                            <button type="button" class="btn btn-outline-secondary font-weight-bold" id="btnToggleList">
                                <i class="fas fa-list-alt mr-1"></i> Riwayat Pengajuan
                            </button>
                        </div>
                    </div>

                    {{-- MATRIX VIEW CONTAINER --}}
                    <div id="sectionMatrixView">
                        <div class="table-responsive p-0" style="max-height: 600px; overflow-y: auto;">
                            <table class="table table-matrix mb-0" id="matrixTable">
                                <thead>
                                    <tr>
                                        <th class="matrix-time-col sticky-top"><i class="far fa-clock mr-1"></i> Waktu</th>
                                        @foreach($scheduleData['ruangans'] as $r)
                                            <th class="sticky-top">
                                                <div>{{ $r['nama'] }}</div>
                                                <small class="text-muted font-weight-normal">({{ $r['kapasitas'] }} org)</small>
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($scheduleData['matrix_rows'] as $row)
                                        <tr>
                                            <td class="matrix-time-col">{{ $row['slot_label'] }}</td>
                                            @foreach($row['cells'] as $cell)
                                                @if(isset($cell['is_spanned']) && $cell['is_spanned'])
                                                    {{-- Omitted cell because spanned from above --}}
                                                @elseif(isset($cell['is_booked']) && $cell['is_booked'])
                                                    <td rowspan="{{ $cell['rowspan'] }}"
                                                        class="{{ $cell['is_ga_plot'] ? 'slot-booked-ga' : 'slot-booked-unit' }} text-center"
                                                        data-booking-id="{{ $cell['booking_id'] }}"
                                                        title="Klik untuk detail peminjaman">
                                                        <div class="font-weight-bold" style="font-size: 0.88rem; line-height: 1.2;">
                                                            {{ $cell['nama_kegiatan'] }}
                                                        </div>
                                                        <div class="small font-weight-bold mt-1">
                                                            @if($cell['is_ga_plot'])
                                                                <span class="badge badge-primary px-1 py-0" style="font-size:0.75rem;">(GA)</span>
                                                            @else
                                                                <span>({{ $cell['unit_nama'] }})</span>
                                                            @endif
                                                        </div>
                                                        <div class="small mt-1 opacity-75">
                                                            <i class="far fa-clock mr-1"></i>{{ $cell['jam_label'] }}
                                                        </div>
                                                    </td>
                                                @else
                                                    <td class="slot-free"
                                                        data-ruangan-id="{{ $cell['ruangan_id'] }}"
                                                        data-ruangan-nama="{{ $cell['ruangan_nama'] }}"
                                                        data-jam-mulai="{{ $cell['jam_mulai'] }}"
                                                        data-jam-selesai="{{ $cell['jam_selesai'] }}"
                                                        title="Ruangan Kosong. Klik untuk mengajukan peminjaman jam {{ $cell['jam_mulai'] }} - {{ $cell['jam_selesai'] }}">
                                                        <i class="fas fa-check"></i>
                                                    </td>
                                                @endif
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- LIST / DATATABLE VIEW CONTAINER (TOGGLED) --}}
                    <div id="sectionListView" style="display: none;" class="p-3">
                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 gap-2">
                            <div class="custom-filter-tabs">
                                <button type="button" class="btn-filter-tab active" data-status="">Semua Pengajuan</button>
                                <button type="button" class="btn-filter-tab" data-status="menunggu">Menunggu Verifikasi</button>
                                <button type="button" class="btn-filter-tab" data-status="disetujui">Disetujui</button>
                                <button type="button" class="btn-filter-tab" data-status="selesai">Selesai</button>
                                <button type="button" class="btn-filter-tab" data-status="ditolak">Ditolak</button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover table-striped w-100" id="tablePeminjamanRuangan">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="5%" class="text-center">No</th>
                                        <th width="14%">No Tiket</th>
                                        <th width="24%">Kegiatan &amp; Pemohon</th>
                                        <th width="18%">Ruangan</th>
                                        <th width="18%">Waktu Pelaksanaan</th>
                                        <th width="7%" class="text-center">Peserta</th>
                                        <th width="10%" class="text-center">Status</th>
                                        <th width="9%" class="text-center">Aksi</th>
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

    {{-- MODAL FORM PENGAJUAN PINJAM RUANGAN --}}
    <div class="modal fade" id="modalPeminjamanRuangan" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header d-flex align-items-center justify-content-between" style="background: #094b54 !important; border-bottom: 2px solid #146c78 !important;">
                    <h5 class="modal-title font-weight-bold mb-0" style="color: #ffffff !important;">
                        <i class="fas fa-calendar-plus mr-2 text-warning"></i> Form Permohonan Peminjaman Ruangan
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff !important; opacity: 0.85; text-shadow: none; font-size: 1.5rem;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formPeminjamanRuangan" enctype="multipart/form-data">
                    <div class="modal-body p-4 bg-white">
                        {{-- Live Collision Alert Banner --}}
                        <div id="collisionAlert" class="collision-box alert alert-danger mb-3">
                            <i class="fas fa-exclamation-triangle mr-2"></i><span id="collisionAlertText"></span>
                        </div>
                        <div id="availableAlert" class="collision-box alert alert-success mb-3">
                            <i class="fas fa-check-circle mr-2"></i><span id="availableAlertText">Ruangan tersedia dan siap digunakan.</span>
                        </div>

                        @if(isset($isGaUser) && $isGaUser)
                            <div class="alert alert-primary border-0 p-3 mb-3 d-flex align-items-center" style="border-radius: 8px;">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="is_ga_plot" name="is_ga_plot" value="1">
                                    <label class="custom-control-label font-weight-bold text-primary" for="is_ga_plot">
                                        <i class="fas fa-shield-alt mr-1"></i> Plot Langsung oleh General Affair (GA) untuk Kegiatan Institusi (Otomatis Disetujui)
                                    </label>
                                </div>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Pilih Ruangan Kampus <span class="text-danger">*</span></label>
                                <select class="form-control" id="ruangan_id" name="ruangan_id" required>
                                    <option value="">-- Pilih Ruangan --</option>
                                    @foreach($ruangans as $rg)
                                        <option value="{{ $rg->id }}" data-kapasitas="{{ $rg->kapasitas }}" data-fasilitas="{{ $rg->fasilitas }}">
                                            {{ $rg->nama_ruangan }} (Kapasitas: {{ $rg->kapasitas }} org)
                                        </option>
                                    @endforeach
                                </select>
                                <div id="infoFasilitasRuangan" class="small text-info mt-1" style="display:none;"></div>
                            </div>
                            <div class="col-md-6 mb-3" id="wrapperTargetApproval">
                                <label class="font-weight-bold small text-muted text-uppercase">Target Pejabat Approval / Verifikator <span class="text-danger">*</span></label>
                                <select class="form-control" id="target_approval_id" name="target_approval_id">
                                    <option value="" selected disabled>-- Pilih Approval --</option>
                                    @foreach($approvers as $ap)
                                        <option value="{{ $ap->id }}">{{ $ap->nama }} (NIK: {{ $ap->nik }})</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Pilih pejabat atau penanggung jawab yang berwenang menyetujui</small>
                            </div>

                            <div class="col-12 mb-3">
                                <div class="p-2 border rounded bg-light d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mr-3" style="width: 36px; height: 36px;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div>
                                            <span class="text-muted small text-uppercase font-weight-bold">Pemohon / Pengaju:</span>
                                            <div class="font-weight-bold text-dark">{{ Auth::user()->name }}</div>
                                        </div>
                                    </div>
                                    <span class="badge badge-info px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Akun Anda Saat Ini</span>
                                </div>
                                <input type="hidden" name="pegawai_id" value="{{ $currentPegawai->id ?? Auth::id() }}">
                            </div>

                            <div class="col-12 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Nama / Agenda Kegiatan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_kegiatan" name="nama_kegiatan" placeholder="Contoh: Rapat Pimpinan / Koordinasi Program" required>
                            </div>

                            <div class="col-md-3 col-6 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" value="{{ $selectedDate }}" required>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" value="08:00" required>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Tanggal Selesai <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" value="{{ $selectedDate }}" required>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" value="11:00" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Estimasi Peserta (Orang) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="jumlah_peserta" name="jumlah_peserta" min="1" value="20" required>
                            </div>
                            <div class="col-md-8 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Request Fasilitas Tambahan</label>
                                <input type="text" class="form-control" id="fasilitas_tambahan" name="fasilitas_tambahan" placeholder="Contoh: Tambahan 2 Mic Wireless, Sound System, Kabel Roll">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Unggah Proposal / Surat Pengantar</label>
                                <input type="file" class="form-control-file border p-1 rounded" id="dokumen_pendukung" name="dokumen_pendukung" accept=".pdf,.jpg,.jpeg,.png">
                                <small class="text-muted">Format: PDF, JPG, PNG (Maks. 5 MB)</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Catatan Pemohon</label>
                                <textarea class="form-control" id="catatan_pemohon" name="catatan_pemohon" rows="2" placeholder="Catatan untuk tim Kerumahtanggaan"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm font-weight-bold" id="btnSubmitPeminjaman">
                            <i class="fas fa-paper-plane mr-1"></i> Ajukan Permohonan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL PEMINJAMAN RUANGAN --}}
    <div class="modal fade" id="modalDetailRuangan" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header d-flex align-items-center justify-content-between" style="background: #094b54 !important; border-bottom: 2px solid #146c78 !important;">
                    <h5 class="modal-title font-weight-bold mb-0" style="color: #ffffff !important;">
                        <i class="fas fa-calendar-alt mr-2 text-warning"></i> Detail Kegiatan &amp; Peminjaman: <span id="dt_tiket" class="badge badge-warning text-dark ml-2 px-2 py-1" style="font-size: 0.88rem; font-weight: 700; color: #1e293b !important;"></span>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff !important; opacity: 0.85; text-shadow: none; font-size: 1.5rem;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4 bg-white" id="modalDetailBody"></div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL ACTION APPROVAL --}}
    <div class="modal fade" id="modalActionApproval" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header text-white" id="modalActionHeader">
                    <h5 class="modal-title font-weight-bold" id="modalActionTitle"></h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formActionApproval">
                    <input type="hidden" id="action_peminjaman_id">
                    <input type="hidden" id="action_type">
                    <div class="modal-body p-4 bg-white">
                        <p class="mb-3">Konfirmasi permohonan tiket <strong id="action_tiket"></strong>?</p>
                        <div class="form-group mb-0">
                            <label class="font-weight-bold small text-muted text-uppercase" id="lblCatatanApproval">Catatan</label>
                            <textarea class="form-control" id="catatan_action" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm font-weight-bold" id="btnConfirmAction">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            var currentStatus = '';

            // Datatable init
            var table = $('#tablePeminjamanRuangan').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route("admin.peminjaman-ruangan.datatable") }}',
                    data: function(d) {
                        d.status = currentStatus;
                        d.ruangan_id = $('#matrix_filter_unit').val();
                        d.tanggal = $('#matrix_filter_tanggal').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'nomor_tiket', name: 'nomor_tiket' },
                    { data: 'nama_kegiatan', name: 'nama_kegiatan' },
                    { data: 'ruangan', name: 'ruangan.nama_ruangan' },
                    { data: 'waktu', name: 'tanggal_mulai' },
                    { data: 'peserta', name: 'jumlah_peserta', className: 'text-center' },
                    { data: 'status', name: 'status', className: 'text-center' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                language: {
                    emptyTable: 'Tidak ada data permohonan ruangan',
                    processing: '<div class="spinner-border text-primary" role="status"></div>'
                }
            });

            // Toggle Tampilan Tabel vs Riwayat
            $('#btnToggleMatrix').click(function() {
                $(this).addClass('btn-teal active').removeClass('btn-outline-secondary');
                $('#btnToggleList').removeClass('btn-teal active').addClass('btn-outline-secondary');
                $('#sectionMatrixView').show();
                $('#sectionListView').hide();
            });

            $('#btnToggleList').click(function() {
                $(this).addClass('btn-teal active').removeClass('btn-outline-secondary');
                $('#btnToggleMatrix').removeClass('btn-teal active').addClass('btn-outline-secondary');
                $('#sectionMatrixView').hide();
                $('#sectionListView').show();
                table.ajax.reload();
            });

            // Live Search Filter for Left Room List
            $('#searchRuanganInput').on('keyup', function() {
                var val = $(this).val().toLowerCase();
                $('#roomListWrapper .room-list-item').each(function() {
                    var name = $(this).data('room-name');
                    $(this).toggle(name.indexOf(val) > -1);
                });
            });

            // Reload Matrix by AJAX
            function reloadMatrix() {
                var tgl = $('#matrix_filter_tanggal').val();
                var unit = $('#matrix_filter_unit').val();
                var ruangan = $('#matrix_filter_ruangan').val();

                $.get('{{ route("admin.peminjaman-ruangan.schedule-matrix") }}', {
                    tanggal: tgl,
                    unit_id: unit,
                    ruangan_id: ruangan
                }, function(res) {
                    if (res && res.matrix_rows) {
                        $('#stat-total').text(res.stats.total);
                        $('#stat-tersedia').text(res.stats.tersedia);
                        $('#stat-terpakai').text(res.stats.terpakai);
                        $('#stat-terplot-ga').text(res.stats.terplot_ga);

                        // Rebuild left room list dynamically from master data
                        if (res.ruangans) {
                            var roomListHtml = '';
                            res.ruangans.forEach(function(room) {
                                var badgeHtml = '';
                                if (room.status_key === 'terplot_ga') {
                                    badgeHtml = '<span class="badge badge-primary px-2 py-1" style="font-size: 0.75rem;"><i class="fas fa-shield-alt mr-1"></i>Terplot GA</span>';
                                } else if (room.status_key === 'terpakai') {
                                    badgeHtml = '<span class="badge badge-danger px-2 py-1" style="font-size: 0.75rem;"><i class="fas fa-times-circle mr-1"></i>Terpakai</span>';
                                } else {
                                    badgeHtml = '<span class="badge badge-success px-2 py-1" style="font-size: 0.75rem;"><i class="fas fa-check mr-1"></i>Tersedia</span>';
                                }

                                roomListHtml += `
                                    <div class="room-list-item d-flex align-items-center justify-content-between" data-room-id="${room.id}" data-room-name="${room.nama.toLowerCase()}" style="cursor: pointer;">
                                        <div class="d-flex align-items-center" style="gap: 10px;">
                                            <div class="rounded bg-light text-primary d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; font-size: 1.1rem;">
                                                <i class="fas fa-chalkboard"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold text-dark" style="font-size: 0.88rem;">${room.nama}</div>
                                                <div class="small text-muted"><i class="fas fa-users mr-1"></i>Kapasitas: ${room.kapasitas} orang</div>
                                            </div>
                                        </div>
                                        <div>${badgeHtml}</div>
                                    </div>
                                `;
                            });
                            $('#roomListWrapper').html(roomListHtml);

                            // Rebuild table header columns matching master data
                            var theadHtml = '<tr><th class="matrix-time-col sticky-top"><i class="far fa-clock mr-1"></i> Waktu</th>';
                            res.ruangans.forEach(function(r) {
                                theadHtml += '<th class="sticky-top"><div>' + r.nama + '</div><small class="text-muted font-weight-normal">(' + r.kapasitas + ' org)</small></th>';
                            });
                            theadHtml += '</tr>';
                            $('#matrixTable thead').html(theadHtml);
                        }

                        // Rebuild matrix table body
                        var html = '';
                        res.matrix_rows.forEach(function(row) {
                            html += '<tr>';
                            html += '<td class="matrix-time-col">' + row.slot_label + '</td>';
                            row.cells.forEach(function(cell) {
                                if (cell.is_spanned) {
                                    // omit
                                } else if (cell.is_booked) {
                                    var cls = cell.is_ga_plot ? 'slot-booked-ga' : 'slot-booked-unit';
                                    var badge = cell.is_ga_plot ? '<span class="badge badge-primary px-1 py-0" style="font-size:0.75rem;">(GA)</span>' : '<span>(' + cell.unit_nama + ')</span>';
                                    html += '<td rowspan="' + cell.rowspan + '" class="' + cls + ' text-center" data-booking-id="' + cell.booking_id + '" title="Klik untuk detail peminjaman">';
                                    html += '<div class="font-weight-bold" style="font-size:0.88rem; line-height:1.2;">' + cell.nama_kegiatan + '</div>';
                                    html += '<div class="small font-weight-bold mt-1">' + badge + '</div>';
                                    html += '<div class="small mt-1 opacity-75"><i class="far fa-clock mr-1"></i>' + cell.jam_label + '</div>';
                                    html += '</td>';
                                } else {
                                    html += '<td class="slot-free" data-ruangan-id="' + cell.ruangan_id + '" data-ruangan-nama="' + cell.ruangan_nama + '" data-jam-mulai="' + cell.jam_mulai + '" data-jam-selesai="' + cell.jam_selesai + '" title="Ruangan Kosong. Klik untuk mengajukan peminjaman">';
                                    html += '<i class="fas fa-check"></i></td>';
                                }
                            });
                            html += '</tr>';
                        });
                        $('#matrixTable tbody').html(html);
                    }
                });
            }

            $('#matrix_filter_tanggal, #matrix_filter_unit, #matrix_filter_ruangan').change(function() {
                reloadMatrix();
                table.ajax.reload();
            });

            $('#btn-reload').click(function() {
                reloadMatrix();
                table.ajax.reload(null, false);
            });

            // Filter Tabs for Datatable
            $('.btn-filter-tab').click(function() {
                $('.btn-filter-tab').removeClass('active');
                $(this).addClass('active');
                currentStatus = $(this).data('status');
                table.ajax.reload();
            });

            // Click on Free Slot in Matrix to Open Pre-filled Booking Modal
            $(document).on('click', '.slot-free', function() {
                var roomId = $(this).data('ruangan-id');
                var jMulai = $(this).data('jam-mulai');
                var jSelesai = $(this).data('jam-selesai');
                var tgl = $('#matrix_filter_tanggal').val();

                $('#formPeminjamanRuangan')[0].reset();
                $('#collisionAlert, #availableAlert').hide();
                $('#ruangan_id').val(roomId).trigger('change');
                $('#tanggal_mulai').val(tgl);
                $('#tanggal_selesai').val(tgl);
                $('#jam_mulai').val(jMulai);
                $('#jam_selesai').val(jSelesai);

                $('#modalPeminjamanRuangan').modal('show');
                triggerCheckCollision();
            });

            // Click on Booked Slot to View Detail
            $(document).on('click', '.slot-booked-ga, .slot-booked-unit', function() {
                var id = $(this).data('booking-id');
                if (id) {
                    showBookingDetail(id);
                }
            });

            // Open Normal Create Modal
            $('#btn-create-peminjaman').click(function() {
                $('#formPeminjamanRuangan')[0].reset();
                $('#collisionAlert, #availableAlert').hide();
                $('#infoFasilitasRuangan').hide();
                $('#tanggal_mulai').val($('#matrix_filter_tanggal').val());
                $('#tanggal_selesai').val($('#matrix_filter_tanggal').val());
                $('#modalPeminjamanRuangan').modal('show');
            });

            // GA Plot toggle checkbox
            $('#is_ga_plot').change(function() {
                if ($(this).is(':checked')) {
                    $('#wrapperTargetApproval').hide();
                    $('#target_approval_id').prop('required', false);
                } else {
                    $('#wrapperTargetApproval').show();
                    $('#target_approval_id').prop('required', true);
                }
            });

            // Trigger Collision Check saat input ruangan / tanggal / jam berubah
            function triggerCheckCollision() {
                var ruanganId = $('#ruangan_id').val();
                var tglMulai = $('#tanggal_mulai').val();
                var jamMulai = $('#jam_mulai').val();
                var tglSelesai = $('#tanggal_selesai').val();
                var jamSelesai = $('#jam_selesai').val();

                if (!ruanganId || !tglMulai || !jamMulai || !jamSelesai) {
                    $('#collisionAlert, #availableAlert').hide();
                    return;
                }

                $.get('{{ route("admin.peminjaman-ruangan.check-collision") }}', {
                    ruangan_id: ruanganId,
                    tanggal_mulai: tglMulai,
                    jam_mulai: jamMulai,
                    tanggal_selesai: tglSelesai,
                    jam_selesai: jamSelesai
                }, function(res) {
                    if (res.collision) {
                        $('#availableAlert').hide();
                        $('#collisionAlertText').text(res.message);
                        $('#collisionAlert').fadeIn(200);
                        $('#btnSubmitPeminjaman').prop('disabled', true);
                    } else {
                        $('#collisionAlert').hide();
                        $('#availableAlertText').text(res.message);
                        $('#availableAlert').fadeIn(200);
                        $('#btnSubmitPeminjaman').prop('disabled', false);
                    }
                });
            }

            $('#ruangan_id').change(function() {
                var opt = $(this).find(':selected');
                var fas = opt.data('fasilitas');
                if (fas) {
                    $('#infoFasilitasRuangan').html('<i class="fas fa-info-circle mr-1"></i>Fasilitas bawaan: ' + fas).show();
                } else {
                    $('#infoFasilitasRuangan').hide();
                }
                triggerCheckCollision();
            });

            $('#tanggal_mulai, #jam_mulai, #tanggal_selesai, #jam_selesai').on('change', function() {
                triggerCheckCollision();
            });

            // Submit Form Peminjaman
            $('#formPeminjamanRuangan').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                var btn = $('#btnSubmitPeminjaman');
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Mengirim Permohonan...');

                $.ajax({
                    url: '{{ route("admin.peminjaman-ruangan.store") }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(res) {
                        btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> Ajukan Permohonan');
                        $('#modalPeminjamanRuangan').modal('hide');
                        Swal.fire({ icon: 'success', title: 'Berhasil Diajukan', text: res.message, timer: 2000, showConfirmButton: false });
                        reloadMatrix();
                        table.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> Ajukan Permohonan');
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal mengajukan peminjaman.';
                        Swal.fire('Gagal', msg, 'error');
                    }
                });
            });

            // Function Show Booking Detail
            function showBookingDetail(id) {
                $('#modalDetailBody').html('<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>');
                $('#modalDetailRuangan').modal('show');

                $.get('{{ url("admin/peminjaman-ruangan") }}/' + id, function(res) {
                    if (res.status === 'success') {
                        var d = res.data;
                        $('#dt_tiket').text(d.nomor_tiket);
                        var html = `
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <span class="text-muted small font-weight-bold text-uppercase d-block">Nama Kegiatan</span>
                                    <div class="font-weight-bold text-dark" style="font-size:1.05rem;">${d.nama_kegiatan}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <span class="text-muted small font-weight-bold text-uppercase d-block">Status Permohonan</span>
                                    <div>${d.status_badge || d.status}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <span class="text-muted small font-weight-bold text-uppercase d-block">Pemohon</span>
                                    <div class="font-weight-bold text-dark">${d.pegawai ? d.pegawai.nama : '-'}</div>
                                    <small class="text-muted">Unit: ${d.unit ? d.unit.nama_unit : '-'}</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <span class="text-muted small font-weight-bold text-uppercase d-block">Ruangan Kampus</span>
                                    <div class="font-weight-bold text-primary">${d.ruangan ? d.ruangan.nama_ruangan : '-'}</div>
                                    <small class="text-muted">Lokasi: ${d.ruangan ? (d.ruangan.gedung || '') + ' ' + (d.ruangan.lantai || '') : '-'}</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <span class="text-muted small font-weight-bold text-uppercase d-block">Waktu Kegiatan</span>
                                    <div class="font-weight-bold text-dark">${d.tanggal_mulai} s/d ${d.tanggal_selesai}</div>
                                    <small class="text-muted">${d.jam_mulai} - ${d.jam_selesai} WIB</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <span class="text-muted small font-weight-bold text-uppercase d-block">Estimasi Peserta</span>
                                    <div class="font-weight-bold text-dark">${d.jumlah_peserta} Orang</div>
                                </div>
                                <div class="col-12 mb-3">
                                    <span class="text-muted small font-weight-bold text-uppercase d-block">Fasilitas Tambahan</span>
                                    <div class="p-2 border rounded bg-light">${d.fasilitas_tambahan || 'Tidak ada request tambahan'}</div>
                                </div>
                                ${d.catatan_pemohon ? `
                                <div class="col-12 mb-3">
                                    <span class="text-muted small font-weight-bold text-uppercase d-block">Catatan Pemohon</span>
                                    <div class="p-2 border rounded bg-light font-italic small">${d.catatan_pemohon}</div>
                                </div>` : ''}
                                ${d.catatan_approval ? `
                                <div class="col-12 mb-3">
                                    <span class="text-muted small font-weight-bold text-uppercase d-block">Catatan Verifikasi Kerumahtanggaan</span>
                                    <div class="p-2 border rounded bg-warning-light text-dark font-weight-bold">${d.catatan_approval}</div>
                                </div>` : ''}
                            </div>
                        `;
                        $('#modalDetailBody').html(html);
                    }
                });
            }

            $(document).on('click', '.btn-detail', function() {
                var id = $(this).data('id');
                showBookingDetail(id);
            });

            // Action Approve
            $(document).on('click', '.btn-approve', function() {
                var id = $(this).data('id');
                var tiket = $(this).data('tiket');
                $('#action_peminjaman_id').val(id);
                $('#action_type').val('approve');
                $('#action_tiket').text(tiket);
                $('#modalActionHeader').attr('class', 'modal-header bg-success text-white');
                $('#modalActionTitle').html('<i class="fas fa-check-circle mr-2"></i> Setujui Peminjaman Ruangan');
                $('#lblCatatanApproval').text('Catatan Persetujuan (Opsional)');
                $('#catatan_action').val('Disetujui. Harap menjaga kebersihan dan ketertiban ruangan.');
                $('#btnConfirmAction').attr('class', 'btn btn-sm btn-success font-weight-bold').text('Ya, Setujui Peminjaman');
                $('#modalActionApproval').modal('show');
            });

            // Action Reject
            $(document).on('click', '.btn-reject', function() {
                var id = $(this).data('id');
                var tiket = $(this).data('tiket');
                $('#action_peminjaman_id').val(id);
                $('#action_type').val('reject');
                $('#action_tiket').text(tiket);
                $('#modalActionHeader').attr('class', 'modal-header bg-danger text-white');
                $('#modalActionTitle').html('<i class="fas fa-times-circle mr-2"></i> Tolak Permohonan Ruangan');
                $('#lblCatatanApproval').text('Alasan Penolakan (Wajib)');
                $('#catatan_action').val('').attr('required', true);
                $('#btnConfirmAction').attr('class', 'btn btn-sm btn-danger font-weight-bold').text('Tolak Permohonan');
                $('#modalActionApproval').modal('show');
            });

            // Submit Action Approval
            $('#formActionApproval').submit(function(e) {
                e.preventDefault();
                var id = $('#action_peminjaman_id').val();
                var type = $('#action_type').val();
                var catatan = $('#catatan_action').val();
                var url = type === 'approve' ? ('{{ url("admin/peminjaman-ruangan") }}/' + id + '/approve') : ('{{ url("admin/peminjaman-ruangan") }}/' + id + '/reject');
                var payload = type === 'approve' ? { catatan_approval: catatan } : { alasan_penolakan: catatan };

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: payload,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(res) {
                        $('#modalActionApproval').modal('hide');
                        Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1800, showConfirmButton: false });
                        reloadMatrix();
                        table.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kendala sistem.';
                        Swal.fire('Gagal', msg, 'error');
                    }
                });
            });

            // Mark Selesai
            $(document).on('click', '.btn-selesai', function() {
                var id = $(this).data('id');
                Swal.fire({
                    title: 'Tandai Selesai?',
                    text: 'Apakah kegiatan di ruangan ini sudah selesai dilaksanakan?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Tandai Selesai'
                }).then((r) => {
                    if (r.isConfirmed) {
                        $.post('{{ url("admin/peminjaman-ruangan") }}/' + id + '/complete', {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        }, function(res) {
                            Swal.fire({ icon: 'success', title: 'Selesai', text: res.message, timer: 1800, showConfirmButton: false });
                            reloadMatrix();
                            table.ajax.reload(null, false);
                        });
                    }
                });
            });
        });
    </script>
@endsection
