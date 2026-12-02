@extends('system::template.admin.header')
@section('title', $title ?? 'Peminjaman Armada Kendaraan Kampus')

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
        .slot-maintenance {
            background-color: #f1f3f5 !important;
            color: #475569;
            text-align: center;
            border: 1px solid #e2e8f0;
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
        .armada-search-card {
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }
        .armada-list-scroll {
            max-height: 520px;
            overflow-y: auto;
        }
        .armada-list-item {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 8px;
            background: #ffffff;
            transition: all 0.15s ease;
        }
        .armada-list-item:hover {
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
        title="Peminjaman Armada Kendaraan Kampus"
        subtitle="Kelola dan verifikasi permohonan armada kendaraan kampus TSU dengan visualisasi ketersediaan jadwal operasional"
        :icon="$menuIcon ?? 'fas fa-shuttle-van'"
        :breadcrumb="true"
    >
        <x-slot name="actions">
            <button type="button" class="btn btn-outline-secondary btn-sm mr-2" id="btn-reload" title="Refresh Data">
                <i class="fas fa-sync-alt mr-1"></i> Refresh
            </button>
            <button type="button" class="btn btn-primary btn-sm font-weight-bold" id="btn-create-peminjaman-armada">
                <i class="fas fa-plus-circle mr-1"></i> Ajukan Peminjaman Armada
            </button>
        </x-slot>
    </x-tsu-page-header>

    <div class="container-fluid px-3">
        {{-- TOP STAT CARDS MATCHING MOCKUP --}}
        <div class="tsu-stat-grid">
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon text-white" style="background-color: #0d9488;">
                    <i class="fas fa-bus-alt"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">TOTAL ARMADA</div>
                    <div class="h4 mb-0 font-weight-bold text-dark" id="stat-total">{{ $stats['total'] ?? 0 }}</div>
                </div>
            </div>
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon text-white" style="background-color: #16a34a;">
                    <i class="fas fa-check"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">TERSEDIA (HARI INI)</div>
                    <div class="h4 mb-0 font-weight-bold text-success" id="stat-tersedia">{{ $stats['tersedia'] ?? 0 }}</div>
                </div>
            </div>
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon text-white" style="background-color: #2563eb;">
                    <i class="fas fa-road"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">SEDANG BERTUGAS</div>
                    <div class="h4 mb-0 font-weight-bold text-primary" id="stat-sedang-bertugas">{{ $stats['sedang_bertugas'] ?? 0 }}</div>
                </div>
            </div>
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon text-white" style="background-color: #f59e0b;">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">
                        TERPLOT OLEH GA <i class="fas fa-info-circle text-muted ml-1" title="Jadwal operasional institusi yang dipetakan oleh General Affair"></i>
                    </div>
                    <div class="h4 mb-0 font-weight-bold text-warning" id="stat-terplot-ga">{{ $stats['terplot_ga'] ?? 0 }}</div>
                </div>
            </div>
        </div>

        {{-- NOTICE BANNER --}}
        <div class="alert alert-info border-0 shadow-sm d-flex align-items-center mb-3" style="border-radius: 10px; background-color: #e0f2fe; color: #0369a1;">
            <i class="fas fa-info-circle fa-lg mr-3 text-info"></i>
            <div class="small" style="line-height: 1.45;">
                <strong>Silakan cek ketersediaan armada terlebih dahulu pada jadwal di bawah sebelum mengajukan peminjaman.</strong><br>
                Label dengan keterangan <strong>"GA"</strong> merupakan jadwal yang telah terplot oleh General Affair (GA) untuk kebutuhan operasional kampus.
            </div>
        </div>

        {{-- 2-COLUMN SPLIT LAYOUT --}}
        <div class="row">
            {{-- LEFT COLUMN: DAFTAR ARMADA --}}
            <div class="col-xl-3 col-lg-4 mb-3">
                <div class="card shadow-sm border-0 armada-search-card h-100">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 font-weight-bold text-dark">
                            <i class="fas fa-car-side text-primary mr-2"></i> Daftar Armada
                        </h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="input-group input-group-sm mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white border-right-0"><i class="fas fa-search text-muted"></i></span>
                            </div>
                            <input type="text" class="form-control border-left-0" id="searchArmadaInput" placeholder="Cari nama armada...">
                        </div>

                        <div class="armada-list-scroll pr-1" id="armadaListWrapper">
                            @foreach($scheduleData['armadas'] as $armada)
                                <div class="armada-list-item d-flex align-items-center justify-content-between" data-armada-name="{{ strtolower($armada['nama']) }}">
                                    <div class="d-flex align-items-center" style="gap: 10px;">
                                        @if($armada['foto'])
                                            <img src="{{ $armada['foto'] }}" alt="{{ $armada['nama'] }}" class="rounded" style="width: 44px; height: 38px; object-fit: cover;">
                                        @else
                                            <div class="rounded bg-light text-secondary d-flex align-items-center justify-content-center" style="width: 44px; height: 38px; font-size: 1.15rem;">
                                                <i class="fas fa-car"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-weight-bold text-dark" style="font-size: 0.88rem;">{{ $armada['nama'] }}</div>
                                            <div class="small text-muted"><i class="fas fa-user-friends mr-1"></i>{{ $armada['kapasitas'] }} kursi</div>
                                        </div>
                                    </div>
                                    <div>
                                        @if($armada['status_key'] === 'maintenance')
                                            <span class="badge badge-secondary px-2 py-1" style="font-size: 0.75rem;"><i class="fas fa-wrench mr-1"></i>Maintenance</span>
                                        @elseif($armada['status_key'] === 'terplot_ga')
                                            <span class="badge badge-primary px-2 py-1" style="font-size: 0.75rem;"><i class="fas fa-shield-alt mr-1"></i>Terplot GA</span>
                                        @elseif($armada['status_key'] === 'terpakai')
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

            {{-- RIGHT COLUMN: JADWAL KETERSEDIAAN ARMADA (TIMETABLE MATRIX) --}}
            <div class="col-xl-9 col-lg-8 mb-3">
                <div class="card shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
                    {{-- Header with Legends --}}
                    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="font-weight-bold text-dark" style="font-size: 0.95rem;">
                            <i class="far fa-calendar-alt text-teal mr-2"></i> Jadwal Ketersediaan Armada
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
                                <span class="legend-box" style="background-color: #e2e8f0;"></span> Tidak tersedia (Maintenance/Nonaktif)
                            </span>
                        </div>
                    </div>

                    {{-- Filters & View Switcher Bar --}}
                    <div class="p-3 border-bottom bg-light d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center flex-wrap" style="gap: 12px;">
                            <div class="d-flex align-items-center">
                                <span class="small font-weight-bold text-muted mr-2">Tanggal:</span>
                                <input type="date" class="form-control form-control-sm" id="armada_filter_tanggal" value="{{ $selectedDate }}" style="width: 170px;">
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="small font-weight-bold text-muted mr-2">Unit/Bagian:</span>
                                <select class="form-control form-control-sm" id="armada_filter_unit" style="width: 170px;">
                                    <option value="">Semua Unit/Bagian</option>
                                    @foreach($units as $u)
                                        <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="small font-weight-bold text-muted mr-2">Armada:</span>
                                <select class="form-control form-control-sm" id="armada_filter_armada" style="width: 170px;">
                                    <option value="">Semua Armada</option>
                                    @foreach($armadas as $arm)
                                        <option value="{{ $arm->id }}">{{ $arm->nama_kendaraan }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-teal active font-weight-bold" id="btnToggleArmadaMatrix">
                                <i class="fas fa-table mr-1"></i> Tampilan Tabel
                            </button>
                            <button type="button" class="btn btn-outline-secondary font-weight-bold" id="btnToggleArmadaList">
                                <i class="fas fa-list-alt mr-1"></i> Riwayat Pengajuan
                            </button>
                        </div>
                    </div>

                    {{-- MATRIX VIEW CONTAINER --}}
                    <div id="sectionArmadaMatrixView">
                        <div class="table-responsive p-0" style="max-height: 600px; overflow-y: auto;">
                            <table class="table table-matrix mb-0" id="armadaMatrixTable">
                                <thead>
                                    <tr>
                                        <th class="matrix-time-col sticky-top"><i class="far fa-clock mr-1"></i> Waktu</th>
                                        @foreach($scheduleData['armadas'] as $arm)
                                            <th class="sticky-top">
                                                <div>{{ $arm['nama'] }}</div>
                                                <small class="text-muted font-weight-normal">({{ $arm['kapasitas'] }} kursi)</small>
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
                                                @elseif(isset($cell['is_maintenance']) && $cell['is_maintenance'])
                                                    <td rowspan="{{ $cell['rowspan'] }}" class="slot-maintenance align-middle">
                                                        <i class="fas fa-wrench fa-2x text-secondary d-block mb-1"></i>
                                                        <span class="font-weight-bold text-dark">Servis Berkala</span><br>
                                                        <small class="text-muted">(Maintenance)</small>
                                                    </td>
                                                @elseif(isset($cell['is_booked']) && $cell['is_booked'])
                                                    <td rowspan="{{ $cell['rowspan'] }}"
                                                        class="{{ $cell['is_ga_plot'] ? 'slot-booked-ga' : 'slot-booked-unit' }} text-center"
                                                        data-booking-id="{{ $cell['booking_id'] }}"
                                                        title="Klik untuk detail peminjaman armada">
                                                        <div class="font-weight-bold" style="font-size: 0.88rem; line-height: 1.2;">
                                                            @if($cell['is_ga_plot'])
                                                                <span class="badge badge-primary px-1 py-0 mr-1" style="font-size:0.75rem;">GA</span>
                                                            @else
                                                                <i class="fas fa-users mr-1 text-danger"></i>
                                                            @endif
                                                            {{ $cell['keperluan'] }}
                                                        </div>
                                                        <div class="small font-weight-bold mt-1">
                                                            @if($cell['is_ga_plot'])
                                                                <span>(GA)</span>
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
                                                        data-armada-id="{{ $cell['armada_id'] }}"
                                                        data-armada-nama="{{ $cell['armada_nama'] }}"
                                                        data-jam-mulai="{{ $cell['jam_berangkat'] }}"
                                                        data-jam-selesai="{{ $cell['jam_kembali'] }}"
                                                        title="Armada Tersedia. Klik untuk mengajukan peminjaman jam {{ $cell['jam_berangkat'] }} - {{ $cell['jam_kembali'] }}">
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
                    <div id="sectionArmadaListView" style="display: none;" class="p-3">
                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 gap-2">
                            <div class="custom-filter-tabs">
                                <button type="button" class="btn-filter-tab active" data-status="">Semua Pengajuan</button>
                                <button type="button" class="btn-filter-tab" data-status="menunggu">Menunggu</button>
                                <button type="button" class="btn-filter-tab" data-status="disetujui">Disetujui</button>
                                <button type="button" class="btn-filter-tab" data-status="sedang_digunakan">Sedang Bertugas</button>
                                <button type="button" class="btn-filter-tab" data-status="selesai">Selesai</button>
                                <button type="button" class="btn-filter-tab" data-status="ditolak">Ditolak</button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover table-striped w-100" id="tablePeminjamanArmada">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="5%" class="text-center">No</th>
                                        <th width="14%">No Tiket</th>
                                        <th width="23%">Keperluan &amp; Pemohon</th>
                                        <th width="18%">Armada</th>
                                        <th width="17%">Waktu Bertugas</th>
                                        <th width="11%">Driver</th>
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
        </div>
    </div>

    {{-- MODAL FORM PENGAJUAN PINJAM ARMADA --}}
    <div class="modal fade" id="modalPeminjamanArmada" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header d-flex align-items-center justify-content-between" style="background: #094b54 !important; border-bottom: 2px solid #146c78 !important;">
                    <h5 class="modal-title font-weight-bold mb-0" style="color: #ffffff !important;">
                        <i class="fas fa-shuttle-van mr-2 text-warning"></i> Form Permohonan Peminjaman Armada Kampus
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff !important; opacity: 0.85; text-shadow: none; font-size: 1.5rem;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formPeminjamanArmada" enctype="multipart/form-data">
                    <div class="modal-body p-4 bg-white">
                        {{-- Live Collision Alert Banner --}}
                        <div id="armadaCollisionAlert" class="collision-box alert alert-danger mb-3">
                            <i class="fas fa-exclamation-triangle mr-2"></i><span id="armadaCollisionAlertText"></span>
                        </div>
                        <div id="armadaAvailableAlert" class="collision-box alert alert-success mb-3">
                            <i class="fas fa-check-circle mr-2"></i><span id="armadaAvailableAlertText">Armada tersedia dan siap digunakan.</span>
                        </div>

                        @if(isset($isGaUser) && $isGaUser)
                            <div class="alert alert-primary border-0 p-3 mb-3 d-flex align-items-center" style="border-radius: 8px;">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="is_ga_plot_armada" name="is_ga_plot" value="1">
                                    <label class="custom-control-label font-weight-bold text-primary" for="is_ga_plot_armada">
                                        <i class="fas fa-shield-alt mr-1"></i> Plot Langsung oleh General Affair (GA) untuk Kebutuhan Operasional Kampus (Otomatis Disetujui)
                                    </label>
                                </div>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Pilih Armada Kampus <span class="text-danger">*</span></label>
                                <select class="form-control" id="armada_id" name="armada_id" required>
                                    <option value="">-- Pilih Armada --</option>
                                    @foreach($armadas as $arm)
                                        <option value="{{ $arm->id }}" data-kapasitas="{{ $arm->kapasitas_penumpang }}">
                                            {{ $arm->nama_kendaraan }} ({{ $arm->kapasitas_penumpang }} Kursi) - {{ $arm->nomor_polisi ?? 'TSU' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3" id="wrapperArmadaTargetApproval">
                                <label class="font-weight-bold small text-muted text-uppercase">Target Pejabat Approval / Verifikator <span class="text-danger">*</span></label>
                                <select class="form-control" id="target_approval_id_armada" name="target_approval_id">
                                    <option value="" selected disabled>-- Pilih Approval --</option>
                                    @foreach($approvers as $ap)
                                        <option value="{{ $ap->id }}">{{ $ap->nama }} (NIK: {{ $ap->nik }})</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Pilih atasan atau pejabat berwenang</small>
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

                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Tujuan Perjalanan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="tujuan" name="tujuan" placeholder="Contoh: Bandara Adi Soemarmo Solo / LLDIKTI VI Semarang" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Jumlah Penumpang (Orang) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="jumlah_penumpang" name="jumlah_penumpang" min="1" value="4" required>
                            </div>

                            <div class="col-md-3 col-6 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Tanggal Berangkat <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_berangkat" name="tanggal_berangkat" value="{{ $selectedDate }}" required>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Jam Berangkat <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="jam_berangkat" name="jam_berangkat" value="08:00" required>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Tanggal Kembali <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_kembali" name="tanggal_kembali" value="{{ $selectedDate }}" required>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Jam Kembali <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="jam_kembali" name="jam_kembali" value="11:00" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Opsi Driver / Pengemudi <span class="text-danger">*</span></label>
                                <select class="form-control" id="opsi_driver" name="opsi_driver" required>
                                    <option value="butuh_driver">Butuh Driver / Sopir Kampus</option>
                                    <option value="lepas_kunci">Lepas Kunci (Kemudi Sendiri)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Unggah Surat Tugas / Dokumen Pendukung</label>
                                <input type="file" class="form-control-file border p-1 rounded" id="dokumen_pendukung_armada" name="dokumen_pendukung" accept=".pdf,.jpg,.jpeg,.png">
                                <small class="text-muted">Format: PDF, JPG, PNG (Maks. 5 MB)</small>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Keperluan Dinas / Agenda <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="keperluan" name="keperluan" rows="2" placeholder="Contoh: Mengantar pimpinan menghadiri rapat koordinasi / penjemputan tamu asesor LAM-PTKes" required></textarea>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Catatan Tambahan Pemohon</label>
                                <textarea class="form-control" id="catatan_pemohon_armada" name="catatan_pemohon" rows="2" placeholder="Catatan khusus rute perjalanan, titik jemput, dll"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm font-weight-bold" id="btnSubmitPeminjamanArmada">
                            <i class="fas fa-paper-plane mr-1"></i> Ajukan Peminjaman Armada
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL PEMINJAMAN ARMADA --}}
    <div class="modal fade" id="modalDetailArmada" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header d-flex align-items-center justify-content-between" style="background: #094b54 !important; border-bottom: 2px solid #146c78 !important;">
                    <h5 class="modal-title font-weight-bold mb-0" style="color: #ffffff !important;">
                        <i class="fas fa-shuttle-van mr-2 text-warning"></i> Detail Kegiatan &amp; Peminjaman Armada: <span id="dt_armada_tiket" class="badge badge-warning text-dark ml-2 px-2 py-1" style="font-size: 0.88rem; font-weight: 700; color: #1e293b !important;"></span>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff !important; opacity: 0.85; text-shadow: none; font-size: 1.5rem;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4 bg-white" id="modalDetailArmadaBody"></div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL ACTION APPROVAL ARMADA --}}
    <div class="modal fade" id="modalActionArmada" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header text-white" id="modalActionArmadaHeader">
                    <h5 class="modal-title font-weight-bold" id="modalActionArmadaTitle"></h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formActionArmada">
                    <input type="hidden" id="action_armada_id">
                    <input type="hidden" id="action_armada_type">
                    <div class="modal-body p-4 bg-white">
                        <p class="mb-3">Konfirmasi permohonan tiket armada <strong id="action_armada_tiket"></strong>?</p>

                        <div id="wrapDriverAssignment" class="mb-3 p-3 border rounded bg-light" style="display:none;">
                            <label class="font-weight-bold small text-muted text-uppercase mb-2">Penugasan Sopir / Driver Kampus</label>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <input type="text" class="form-control form-control-sm" id="action_driver_nama" placeholder="Nama Sopir Kampus">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <input type="text" class="form-control form-control-sm" id="action_driver_kontak" placeholder="No. WhatsApp / HP">
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <label class="font-weight-bold small text-muted text-uppercase" id="lblCatatanArmada">Catatan Verifikasi</label>
                            <textarea class="form-control" id="catatan_armada_action" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm font-weight-bold" id="btnConfirmArmadaAction">Simpan</button>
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
            var table = $('#tablePeminjamanArmada').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route("admin.peminjaman-armada.datatable") }}',
                    data: function(d) {
                        d.status = currentStatus;
                        d.armada_id = $('#armada_filter_armada').val();
                        d.tanggal = $('#armada_filter_tanggal').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'nomor_tiket', name: 'nomor_tiket' },
                    { data: 'keperluan', name: 'keperluan' },
                    { data: 'armada', name: 'armada.nama_kendaraan' },
                    { data: 'waktu', name: 'tanggal_berangkat' },
                    { data: 'driver', name: 'opsi_driver' },
                    { data: 'status', name: 'status', className: 'text-center' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                language: {
                    emptyTable: 'Tidak ada data permohonan armada',
                    processing: '<div class="spinner-border text-primary" role="status"></div>'
                }
            });

            // Toggle Tampilan Tabel vs Riwayat
            $('#btnToggleArmadaMatrix').click(function() {
                $(this).addClass('btn-teal active').removeClass('btn-outline-secondary');
                $('#btnToggleArmadaList').removeClass('btn-teal active').addClass('btn-outline-secondary');
                $('#sectionArmadaMatrixView').show();
                $('#sectionArmadaListView').hide();
            });

            $('#btnToggleArmadaList').click(function() {
                $(this).addClass('btn-teal active').removeClass('btn-outline-secondary');
                $('#btnToggleArmadaMatrix').removeClass('btn-teal active').addClass('btn-outline-secondary');
                $('#sectionArmadaMatrixView').hide();
                $('#sectionArmadaListView').show();
                table.ajax.reload();
            });

            // Live Search Filter for Left Armada List
            $('#searchArmadaInput').on('keyup', function() {
                var val = $(this).val().toLowerCase();
                $('#armadaListWrapper .armada-list-item').each(function() {
                    var name = $(this).data('armada-name');
                    $(this).toggle(name.indexOf(val) > -1);
                });
            });

            // Reload Matrix by AJAX
            function reloadArmadaMatrix() {
                var tgl = $('#armada_filter_tanggal').val();
                var unit = $('#armada_filter_unit').val();
                var armada = $('#armada_filter_armada').val();

                $.get('{{ route("admin.peminjaman-armada.schedule-matrix") }}', {
                    tanggal: tgl,
                    unit_id: unit,
                    armada_id: armada
                }, function(res) {
                    if (res && res.matrix_rows) {
                        $('#stat-total').text(res.stats.total);
                        $('#stat-tersedia').text(res.stats.tersedia);
                        $('#stat-sedang-bertugas').text(res.stats.sedang_bertugas);
                        $('#stat-terplot-ga').text(res.stats.terplot_ga);

                        // Rebuild left armada list dynamically from master data
                        if (res.armadas) {
                            var armadaListHtml = '';
                            res.armadas.forEach(function(armada) {
                                var badgeHtml = '';
                                if (armada.status_key === 'maintenance') {
                                    badgeHtml = '<span class="badge badge-secondary px-2 py-1" style="font-size: 0.75rem;"><i class="fas fa-wrench mr-1"></i>Maintenance</span>';
                                } else if (armada.status_key === 'terplot_ga') {
                                    badgeHtml = '<span class="badge badge-primary px-2 py-1" style="font-size: 0.75rem;"><i class="fas fa-shield-alt mr-1"></i>Terplot GA</span>';
                                } else if (armada.status_key === 'terpakai') {
                                    badgeHtml = '<span class="badge badge-danger px-2 py-1" style="font-size: 0.75rem;"><i class="fas fa-times-circle mr-1"></i>Terpakai</span>';
                                } else {
                                    badgeHtml = '<span class="badge badge-success px-2 py-1" style="font-size: 0.75rem;"><i class="fas fa-check mr-1"></i>Tersedia</span>';
                                }

                                var photoHtml = armada.foto ?
                                    `<img src="${armada.foto}" alt="${armada.nama}" class="rounded" style="width: 44px; height: 38px; object-fit: cover;">` :
                                    `<div class="rounded bg-light text-secondary d-flex align-items-center justify-content-center" style="width: 44px; height: 38px; font-size: 1.15rem;"><i class="fas fa-car"></i></div>`;

                                armadaListHtml += `
                                    <div class="armada-list-item d-flex align-items-center justify-content-between" data-armada-id="${armada.id}" data-armada-name="${armada.nama.toLowerCase()}" style="cursor: pointer;">
                                        <div class="d-flex align-items-center" style="gap: 10px;">
                                            ${photoHtml}
                                            <div>
                                                <div class="font-weight-bold text-dark" style="font-size: 0.88rem;">${armada.nama}</div>
                                                <div class="small text-muted"><i class="fas fa-user-friends mr-1"></i>${armada.kapasitas} kursi</div>
                                            </div>
                                        </div>
                                        <div>${badgeHtml}</div>
                                    </div>
                                `;
                            });
                            $('#armadaListWrapper').html(armadaListHtml);

                            // Rebuild table header columns matching master data
                            var theadHtml = '<tr><th class="matrix-time-col sticky-top"><i class="far fa-clock mr-1"></i> Waktu</th>';
                            res.armadas.forEach(function(arm) {
                                theadHtml += '<th class="sticky-top"><div>' + arm.nama + '</div><small class="text-muted font-weight-normal">(' + arm.kapasitas + ' kursi)</small></th>';
                            });
                            theadHtml += '</tr>';
                            $('#armadaMatrixTable thead').html(theadHtml);
                        }

                        // Rebuild matrix table body
                        var html = '';
                        res.matrix_rows.forEach(function(row) {
                            html += '<tr>';
                            html += '<td class="matrix-time-col">' + row.slot_label + '</td>';
                            row.cells.forEach(function(cell) {
                                if (cell.is_spanned) {
                                    // omit
                                } else if (cell.is_maintenance) {
                                    html += '<td rowspan="' + cell.rowspan + '" class="slot-maintenance align-middle">';
                                    html += '<i class="fas fa-wrench fa-2x text-secondary d-block mb-1"></i>';
                                    html += '<span class="font-weight-bold text-dark">Servis Berkala</span><br>';
                                    html += '<small class="text-muted">(Maintenance)</small>';
                                    html += '</td>';
                                } else if (cell.is_booked) {
                                    var cls = cell.is_ga_plot ? 'slot-booked-ga' : 'slot-booked-unit';
                                    var prefix = cell.is_ga_plot ? '<span class="badge badge-primary px-1 py-0 mr-1" style="font-size:0.75rem;">GA</span>' : '<i class="fas fa-users mr-1 text-danger"></i>';
                                    var badge = cell.is_ga_plot ? '<span>(GA)</span>' : '<span>(' + cell.unit_nama + ')</span>';
                                    html += '<td rowspan="' + cell.rowspan + '" class="' + cls + ' text-center" data-booking-id="' + cell.booking_id + '" title="Klik untuk detail peminjaman armada">';
                                    html += '<div class="font-weight-bold" style="font-size:0.88rem; line-height:1.2;">' + prefix + cell.keperluan + '</div>';
                                    html += '<div class="small font-weight-bold mt-1">' + badge + '</div>';
                                    html += '<div class="small mt-1 opacity-75"><i class="far fa-clock mr-1"></i>' + cell.jam_label + '</div>';
                                    html += '</td>';
                                } else {
                                    html += '<td class="slot-free" data-armada-id="' + cell.armada_id + '" data-armada-nama="' + cell.armada_nama + '" data-jam-mulai="' + cell.jam_berangkat + '" data-jam-selesai="' + cell.jam_kembali + '" title="Armada Tersedia. Klik untuk mengajukan peminjaman">';
                                    html += '<i class="fas fa-check"></i></td>';
                                }
                            });
                            html += '</tr>';
                        });
                        $('#armadaMatrixTable tbody').html(html);
                    }
                });
            }

            $('#armada_filter_tanggal, #armada_filter_unit, #armada_filter_armada').change(function() {
                reloadArmadaMatrix();
                table.ajax.reload();
            });

            $('#btn-reload').click(function() {
                reloadArmadaMatrix();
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
                var armadaId = $(this).data('armada-id');
                var jMulai = $(this).data('jam-mulai');
                var jSelesai = $(this).data('jam-selesai');
                var tgl = $('#armada_filter_tanggal').val();

                $('#formPeminjamanArmada')[0].reset();
                $('#armadaCollisionAlert, #armadaAvailableAlert').hide();
                $('#armada_id').val(armadaId).trigger('change');
                $('#tanggal_berangkat').val(tgl);
                $('#tanggal_kembali').val(tgl);
                $('#jam_berangkat').val(jMulai);
                $('#jam_kembali').val(jSelesai);

                $('#modalPeminjamanArmada').modal('show');
                triggerCheckArmadaAvailability();
            });

            // Click on Booked Slot to View Detail
            $(document).on('click', '.slot-booked-ga, .slot-booked-unit', function() {
                var id = $(this).data('booking-id');
                if (id) {
                    showArmadaBookingDetail(id);
                }
            });

            // Open Normal Create Modal
            $('#btn-create-peminjaman-armada').click(function() {
                $('#formPeminjamanArmada')[0].reset();
                $('#armadaCollisionAlert, #armadaAvailableAlert').hide();
                $('#tanggal_berangkat').val($('#armada_filter_tanggal').val());
                $('#tanggal_kembali').val($('#armada_filter_tanggal').val());
                $('#modalPeminjamanArmada').modal('show');
            });

            // GA Plot toggle checkbox
            $('#is_ga_plot_armada').change(function() {
                if ($(this).is(':checked')) {
                    $('#wrapperArmadaTargetApproval').hide();
                    $('#target_approval_id_armada').prop('required', false);
                } else {
                    $('#wrapperArmadaTargetApproval').show();
                    $('#target_approval_id_armada').prop('required', true);
                }
            });

            // Live Availability Check
            function triggerCheckArmadaAvailability() {
                var armadaId = $('#armada_id').val();
                var tglBerangkat = $('#tanggal_berangkat').val();
                var jamBerangkat = $('#jam_berangkat').val();
                var tglKembali = $('#tanggal_kembali').val();
                var jamKembali = $('#jam_kembali').val();

                if (!armadaId || !tglBerangkat || !jamBerangkat || !jamKembali) {
                    $('#armadaCollisionAlert, #armadaAvailableAlert').hide();
                    return;
                }

                $.get('{{ route("admin.peminjaman-armada.check-availability") }}', {
                    armada_id: armadaId,
                    tanggal_berangkat: tglBerangkat,
                    jam_berangkat: jamBerangkat,
                    tanggal_kembali: tglKembali,
                    jam_kembali: jamKembali
                }, function(res) {
                    if (res.collision) {
                        $('#armadaAvailableAlert').hide();
                        $('#armadaCollisionAlertText').text(res.message);
                        $('#armadaCollisionAlert').fadeIn(200);
                        $('#btnSubmitPeminjamanArmada').prop('disabled', true);
                    } else {
                        $('#armadaCollisionAlert').hide();
                        $('#armadaAvailableAlertText').text(res.message);
                        $('#armadaAvailableAlert').fadeIn(200);
                        $('#btnSubmitPeminjamanArmada').prop('disabled', false);
                    }
                });
            }

            $('#armada_id, #tanggal_berangkat, #jam_berangkat, #tanggal_kembali, #jam_kembali').on('change', function() {
                triggerCheckArmadaAvailability();
            });

            // Submit Form Peminjaman Armada
            $('#formPeminjamanArmada').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                var btn = $('#btnSubmitPeminjamanArmada');
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Mengirim Permohonan...');

                $.ajax({
                    url: '{{ route("admin.peminjaman-armada.store") }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(res) {
                        btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> Ajukan Peminjaman Armada');
                        $('#modalPeminjamanArmada').modal('hide');
                        Swal.fire({ icon: 'success', title: 'Berhasil Diajukan', text: res.message, timer: 2000, showConfirmButton: false });
                        reloadArmadaMatrix();
                        table.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> Ajukan Peminjaman Armada');
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal mengajukan peminjaman armada.';
                        Swal.fire('Gagal', msg, 'error');
                    }
                });
            });

            // Show Armada Booking Detail
            function showArmadaBookingDetail(id) {
                $('#modalDetailArmadaBody').html('<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>');
                $('#modalDetailArmada').modal('show');

                $.get('{{ url("admin/peminjaman-armada") }}/' + id, function(res) {
                    if (res.status === 'success') {
                        var d = res.data;
                        $('#dt_armada_tiket').text(d.nomor_tiket);
                        var html = `
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <span class="text-muted small font-weight-bold text-uppercase d-block">Tujuan Perjalanan</span>
                                    <div class="font-weight-bold text-dark" style="font-size:1.05rem;">${d.tujuan}</div>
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
                                    <span class="text-muted small font-weight-bold text-uppercase d-block">Unit Armada</span>
                                    <div class="font-weight-bold text-primary">${d.armada ? d.armada.nama_kendaraan : '-'}</div>
                                    <small class="text-muted">Nomor Polisi: <strong>${d.armada ? d.armada.nomor_polisi : '-'}</strong></small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <span class="text-muted small font-weight-bold text-uppercase d-block">Jadwal Tugas</span>
                                    <div class="font-weight-bold text-dark">${d.tanggal_berangkat} s/d ${d.tanggal_kembali}</div>
                                    <small class="text-muted">${d.jam_berangkat} - ${d.jam_kembali} WIB</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <span class="text-muted small font-weight-bold text-uppercase d-block">Pengemudi (Driver)</span>
                                    <div class="font-weight-bold text-dark">${d.opsi_driver === 'lepas_kunci' ? 'Lepas Kunci (Kemudi Sendiri)' : 'Sopir Kampus'}</div>
                                    <small class="text-muted">${d.nama_driver ? (d.nama_driver + ' (' + (d.kontak_driver || '') + ')') : '-'}</small>
                                </div>
                                <div class="col-12 mb-3">
                                    <span class="text-muted small font-weight-bold text-uppercase d-block">Keperluan Dinas</span>
                                    <div class="p-2 border rounded bg-light">${d.keperluan}</div>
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
                        $('#modalDetailArmadaBody').html(html);
                    }
                });
            }

            $(document).on('click', '.btn-detail', function() {
                var id = $(this).data('id');
                showArmadaBookingDetail(id);
            });

            // Action Approve
            $(document).on('click', '.btn-approve', function() {
                var id = $(this).data('id');
                var tiket = $(this).data('tiket');
                $('#action_armada_id').val(id);
                $('#action_armada_type').val('approve');
                $('#action_armada_tiket').text(tiket);
                $('#modalActionArmadaHeader').attr('class', 'modal-header bg-success text-white');
                $('#modalActionArmadaTitle').html('<i class="fas fa-check-circle mr-2"></i> Setujui Peminjaman Armada');
                $('#wrapDriverAssignment').show();
                $('#lblCatatanArmada').text('Catatan Persetujuan (Opsional)');
                $('#catatan_armada_action').val('Disetujui untuk dinas operasional.');
                $('#btnConfirmArmadaAction').attr('class', 'btn btn-sm btn-success font-weight-bold').text('Ya, Setujui Peminjaman');
                $('#modalActionArmada').modal('show');
            });

            // Action Reject
            $(document).on('click', '.btn-reject', function() {
                var id = $(this).data('id');
                var tiket = $(this).data('tiket');
                $('#action_armada_id').val(id);
                $('#action_armada_type').val('reject');
                $('#action_armada_tiket').text(tiket);
                $('#modalActionArmadaHeader').attr('class', 'modal-header bg-danger text-white');
                $('#modalActionArmadaTitle').html('<i class="fas fa-times-circle mr-2"></i> Tolak Permohonan Armada');
                $('#wrapDriverAssignment').hide();
                $('#lblCatatanArmada').text('Alasan Penolakan (Wajib)');
                $('#catatan_armada_action').val('').attr('required', true);
                $('#btnConfirmArmadaAction').attr('class', 'btn btn-sm btn-danger font-weight-bold').text('Tolak Permohonan');
                $('#modalActionArmada').modal('show');
            });

            // Submit Action
            $('#formActionArmada').submit(function(e) {
                e.preventDefault();
                var id = $('#action_armada_id').val();
                var type = $('#action_armada_type').val();
                var catatan = $('#catatan_armada_action').val();
                var url = type === 'approve' ? ('{{ url("admin/peminjaman-armada") }}/' + id + '/approve') : ('{{ url("admin/peminjaman-armada") }}/' + id + '/reject');

                var payload = type === 'approve' ? {
                    catatan_approval: catatan,
                    nama_driver: $('#action_driver_nama').val(),
                    kontak_driver: $('#action_driver_kontak').val()
                } : {
                    alasan_penolakan: catatan
                };

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: payload,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(res) {
                        $('#modalActionArmada').modal('hide');
                        Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1800, showConfirmButton: false });
                        reloadArmadaMatrix();
                        table.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kendala sistem.';
                        Swal.fire('Gagal', msg, 'error');
                    }
                });
            });

            // Mark Departed
            $(document).on('click', '.btn-berangkat', function() {
                var id = $(this).data('id');
                Swal.fire({
                    title: 'Mulai Perjalanan?',
                    text: 'Apakah unit kendaraan dinas sudah berangkat bertugas?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Tandai Berangkat'
                }).then((r) => {
                    if (r.isConfirmed) {
                        $.post('{{ url("admin/peminjaman-armada") }}/' + id + '/depart', {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        }, function(res) {
                            Swal.fire({ icon: 'success', title: 'Bertugas', text: res.message, timer: 1800, showConfirmButton: false });
                            reloadArmadaMatrix();
                            table.ajax.reload(null, false);
                        });
                    }
                });
            });

            // Mark Selesai
            $(document).on('click', '.btn-selesai', function() {
                var id = $(this).data('id');
                Swal.fire({
                    title: 'Selesai & Kendaraan Kembali?',
                    text: 'Apakah perjalanan dinas sudah selesai dan armada telah kembali ke kampus TSU?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Selesai (Unit Kembali)'
                }).then((r) => {
                    if (r.isConfirmed) {
                        $.post('{{ url("admin/peminjaman-armada") }}/' + id + '/complete', {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        }, function(res) {
                            Swal.fire({ icon: 'success', title: 'Selesai', text: res.message, timer: 1800, showConfirmButton: false });
                            reloadArmadaMatrix();
                            table.ajax.reload(null, false);
                        });
                    }
                });
            });
        });
    </script>
@endsection
