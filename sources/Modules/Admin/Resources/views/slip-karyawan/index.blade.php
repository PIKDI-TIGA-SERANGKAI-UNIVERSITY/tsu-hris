@extends('system::template.admin.header')
@section('title', $title)

@section('link_href')
    <style>
        /* TSU Tab Navigation (Underline style matching modern TSU cards) */
        .card-tabs .card-header .nav-tabs.tsu-tab-nav,
        .tsu-tab-nav {
            display: flex;
            align-items: stretch;
            padding: 0 1rem;
            gap: 0.25rem;
            border-bottom: 2px solid var(--tsu-primary-light, #cce6e9) !important;
            margin: 0;
            background: #ffffff;
            list-style: none;
        }
        .tsu-tab-nav .nav-item {
            display: flex;
            margin-bottom: -2px;
        }
        .card-tabs .card-header .nav-tabs.tsu-tab-nav .nav-link,
        .tsu-tab-nav .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.15rem;
            font-size: 0.83rem;
            font-weight: 600;
            color: #64748b !important;
            border: none !important;
            border-bottom: 3px solid transparent !important;
            background: transparent !important;
            border-radius: 0 !important;
            margin-bottom: -2px;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: none !important;
            cursor: pointer;
        }
        .card-tabs .card-header .nav-tabs.tsu-tab-nav .nav-link:hover,
        .tsu-tab-nav .nav-link:hover {
            color: var(--tsu-primary, #094b54) !important;
            background: transparent !important;
            border-bottom: 3px solid transparent !important;
        }
        .card-tabs .card-header .nav-tabs.tsu-tab-nav .nav-link.active,
        .tsu-tab-nav .nav-link.active {
            color: var(--tsu-primary-dark, #094b54) !important;
            border-bottom: 3px solid var(--tsu-primary, #094b54) !important;
            background: transparent !important;
            font-weight: 700;
            box-shadow: none !important;
        }

        /* Modern Table Styles */
        .tsu-table-modern thead th {
            background: #f8fafc !important;
            color: var(--tsu-primary-dark, #094b54) !important;
            font-size: 0.78rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.04em !important;
            border-bottom: 2px solid var(--tsu-primary-light, #cce6e9) !important;
            vertical-align: middle !important;
            padding: 0.75rem 1rem !important;
        }
        .tsu-table-modern tbody td {
            vertical-align: middle !important;
            font-size: 0.84rem;
            padding: 0.75rem 1rem !important;
            border-color: #f1f5f9 !important;
        }
        .tsu-table-modern tbody tr:hover {
            background-color: #f8fafc !important;
        }

        /* Reload button */
        .tsu-btn-reload {
            color: var(--tsu-primary, #094b54);
            background: #ffffff;
            border: 1.5px solid var(--tsu-primary-light, #cce6e9);
            border-radius: var(--tsu-radius, 8px);
            font-weight: 600;
            padding: 0.35rem 0.85rem;
            transition: all 0.2s ease;
        }
        .tsu-btn-reload:hover {
            background: var(--tsu-primary, #094b54);
            color: #ffffff;
            border-color: var(--tsu-primary, #094b54);
        }

        /* Search input styling */
        .dataTables_wrapper .dataTables_filter input {
            border-radius: var(--tsu-radius, 8px) !important;
            border: 1.5px solid #cbd5e1;
            padding: 0.35rem 0.75rem;
            font-size: 0.85rem;
            transition: border-color 0.2s;
        }
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: var(--tsu-primary, #094b54) !important;
            box-shadow: 0 0 0 3px rgba(9, 75, 84, 0.12) !important;
            outline: none;
        }
        .dataTables_wrapper .dataTables_paginate .page-item.active .page-link {
            background-color: var(--tsu-primary, #094b54) !important;
            border-color: var(--tsu-primary, #094b54) !important;
        }
    </style>
@endsection

@section('content')
    {{-- TSU Page Header --}}
    <x-tsu-page-header
        title="Slip Karyawan"
        :icon="$menuIcon ?? 'fas fa-receipt'"
        :breadcrumb="true"
    >
        <x-slot name="actions">
            <button type="button" class="btn btn-sm tsu-btn-reload" id="btn-reload" title="Segarkan Data Tabel">
                <i class="fas fa-sync-alt mr-1"></i> Refresh
            </button>
        </x-slot>
    </x-tsu-page-header>

    @php
        $currentTab = $activeTab ?? request()->query('tab', 'gaji');
        if (!in_array($currentTab, ['gaji', 'absensi', 'lembur', 'thr', 'honorarium'])) {
            $currentTab = 'gaji';
        }
        if (!$isDosen && $currentTab === 'honorarium') {
            $currentTab = 'gaji';
        }
    @endphp

    {{-- Main Content Section --}}
    <section class="content">
        <div class="container-fluid">
            {{-- Alert Info Penggunaan & Ketentuan Download --}}
            <div class="alert alert-light border mb-3 shadow-sm d-flex align-items-center" style="border-left: 4px solid var(--tsu-primary, #094b54) !important; border-radius: 8px;">
                <div class="mr-3 text-info" style="font-size: 1.35rem;">
                    <i class="fas fa-info-circle" style="color: var(--tsu-primary, #094b54);"></i>
                </div>
                <div>
                    <strong style="color: var(--tsu-primary-dark, #094b54); font-size: .92rem;">Layanan Mandiri Cetak Slip Resmi Pegawai (E-Slip)</strong>
                    <div class="text-muted small mt-1" style="line-height: 1.45;">
                        <i class="fas fa-check-circle text-success mr-1"></i> <strong>Slip Absensi:</strong> Dapat diunduh segera setelah data presensi bulanan diunggah oleh Bagian SDM.<br>
                        <i class="fas fa-lock text-warning mr-1"></i> <strong>Slip Gaji, Lembur, THR, &amp; Honorarium:</strong> Tombol unduh akan otomatis terbuka setelah periode disetujui (ACC) oleh pimpinan tertinggi.
                    </div>
                </div>
            </div>

            <div class="card card-primary card-outline card-tabs tsu-card">
                <div class="card-header p-0 border-bottom-0">
                    <ul class="nav nav-tabs tsu-tab-nav" id="slipTabs" role="tablist">
                        {{-- Tab 1: Gaji Pokok --}}
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $currentTab === 'gaji' ? 'active' : '' }}" id="tab-gaji-btn" data-toggle="tab" href="#content-gaji" role="tab" data-tab="gaji" aria-controls="content-gaji" aria-selected="{{ $currentTab === 'gaji' ? 'true' : 'false' }}">
                                <i class="fas fa-money-check-alt mr-2"></i> Slip Gaji
                            </a>
                        </li>

                        {{-- Tab 2: Absensi --}}
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $currentTab === 'absensi' ? 'active' : '' }}" id="tab-absensi-btn" data-toggle="tab" href="#content-absensi" role="tab" data-tab="absensi" aria-controls="content-absensi" aria-selected="{{ $currentTab === 'absensi' ? 'true' : 'false' }}">
                                <i class="fas fa-calendar-check mr-2"></i> Slip Absensi
                            </a>
                        </li>

                        {{-- Tab 3: Lembur --}}
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $currentTab === 'lembur' ? 'active' : '' }}" id="tab-lembur-btn" data-toggle="tab" href="#content-lembur" role="tab" data-tab="lembur" aria-controls="content-lembur" aria-selected="{{ $currentTab === 'lembur' ? 'true' : 'false' }}">
                                <i class="fas fa-business-time mr-2"></i> Slip Lembur
                            </a>
                        </li>

                        {{-- Tab 4: THR --}}
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $currentTab === 'thr' ? 'active' : '' }}" id="tab-thr-btn" data-toggle="tab" href="#content-thr" role="tab" data-tab="thr" aria-controls="content-thr" aria-selected="{{ $currentTab === 'thr' ? 'true' : 'false' }}">
                                <i class="fas fa-gift mr-2"></i> Slip THR
                            </a>
                        </li>

                        {{-- Tab 5: Honorarium (Khusus Dosen) --}}
                        @if($isDosen)
                            <li class="nav-item" role="presentation">
                                <a class="nav-link {{ $currentTab === 'honorarium' ? 'active' : '' }}" id="tab-honorarium-btn" data-toggle="tab" href="#content-honorarium" role="tab" data-tab="honorarium" aria-controls="content-honorarium" aria-selected="{{ $currentTab === 'honorarium' ? 'true' : 'false' }}">
                                    <i class="fas fa-chalkboard-teacher mr-2"></i> Slip Honorarium
                                    <span class="badge badge-light border ml-1 font-weight-bold" style="font-size: .68rem;">Dosen</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="card-body p-0">
                    <div class="tab-content" id="slipTabsContent">
                        {{-- Tab 1: Slip Gaji --}}
                        <div class="tab-pane fade {{ $currentTab === 'gaji' ? 'show active' : '' }} p-3" id="content-gaji" role="tabpanel" aria-labelledby="tab-gaji-btn">
                            <div class="table-responsive">
                                <table id="table-slip-gaji" class="table table-bordered table-striped tsu-table-modern w-100">
                                    <thead>
                                        <tr>
                                            <th width="5%" class="text-center">No</th>
                                            <th width="35%">Nama Periode Payroll</th>
                                            <th width="20%">Gaji Bersih (Take Home Pay)</th>
                                            <th width="22%">Status Approval Pimpinan</th>
                                            <th width="18%" class="text-center">Aksi Unduh</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tab 2: Slip Absensi --}}
                        <div class="tab-pane fade {{ $currentTab === 'absensi' ? 'show active' : '' }} p-3" id="content-absensi" role="tabpanel" aria-labelledby="tab-absensi-btn">
                            <div class="table-responsive">
                                <table id="table-slip-absensi" class="table table-bordered table-striped tsu-table-modern w-100">
                                    <thead>
                                        <tr>
                                            <th width="5%" class="text-center">No</th>
                                            <th width="35%">Periode Presensi</th>
                                            <th width="25%">Waktu Upload Data</th>
                                            <th width="17%">Status Data</th>
                                            <th width="18%" class="text-center">Aksi Unduh</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tab 3: Slip Lembur --}}
                        <div class="tab-pane fade {{ $currentTab === 'lembur' ? 'show active' : '' }} p-3" id="content-lembur" role="tabpanel" aria-labelledby="tab-lembur-btn">
                            <div class="table-responsive">
                                <table id="table-slip-lembur" class="table table-bordered table-striped tsu-table-modern w-100">
                                    <thead>
                                        <tr>
                                            <th width="5%" class="text-center">No</th>
                                            <th width="35%">Nama Periode Lembur</th>
                                            <th width="20%">Total Jam &amp; Upah Lembur</th>
                                            <th width="22%">Status Approval Pimpinan</th>
                                            <th width="18%" class="text-center">Aksi Unduh</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tab 4: Slip THR --}}
                        <div class="tab-pane fade {{ $currentTab === 'thr' ? 'show active' : '' }} p-3" id="content-thr" role="tabpanel" aria-labelledby="tab-thr-btn">
                            <div class="table-responsive">
                                <table id="table-slip-thr" class="table table-bordered table-striped tsu-table-modern w-100">
                                    <thead>
                                        <tr>
                                            <th width="5%" class="text-center">No</th>
                                            <th width="35%">Nama Periode THR</th>
                                            <th width="20%">Nominal THR Bersih</th>
                                            <th width="22%">Status Approval Pimpinan</th>
                                            <th width="18%" class="text-center">Aksi Unduh</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tab 5: Slip Honorarium (Dosen) --}}
                        @if($isDosen)
                            <div class="tab-pane fade {{ $currentTab === 'honorarium' ? 'show active' : '' }} p-3" id="content-honorarium" role="tabpanel" aria-labelledby="tab-honorarium-btn">
                                <div class="table-responsive">
                                    <table id="table-slip-honorarium" class="table table-bordered table-striped tsu-table-modern w-100">
                                        <thead>
                                            <tr>
                                                <th width="5%" class="text-center">No</th>
                                                <th width="35%">Nama Periode Honorarium</th>
                                                <th width="20%">Total Transfer Honor</th>
                                                <th width="22%">Status Approval Pimpinan</th>
                                                <th width="18%" class="text-center">Aksi Unduh</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            var dtLanguage = {
                emptyTable: '<div class="text-center py-4 text-muted"><i class="fas fa-file-invoice fa-3x mb-2" style="opacity:0.35;"></i><p class="mb-0 font-weight-500">Belum ada data slip tercatat untuk akun Anda.</p></div>',
                zeroRecords: '<div class="text-center py-4 text-muted"><i class="fas fa-search fa-2x mb-2" style="opacity:0.35;"></i><p class="mb-0">Tidak ditemukan periode slip yang cocok.</p></div>',
                search: "",
                searchPlaceholder: "Cari periode...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                processing: '<div class="text-center p-3 text-primary"><i class="fas fa-spinner fa-spin fa-2x"></i><p class="mt-2 mb-0 font-weight-bold" style="font-size:.85rem;">Memuat data slip...</p></div>',
                paginate: {
                    first: '<i class="fas fa-angle-double-left"></i>',
                    previous: '<i class="fas fa-angle-left"></i>',
                    next: '<i class="fas fa-angle-right"></i>',
                    last: '<i class="fas fa-angle-double-right"></i>'
                }
            };

            // 1. Table Slip Gaji
            var tableGaji = $('#table-slip-gaji').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.slip-karyawan.json-gaji') }}",
                language: dtLanguage,
                order: [],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'periode', name: 'period.nama_periode' },
                    { data: 'gaji_bersih_formatted', name: 'gaji_bersih' },
                    { data: 'status_approval', name: 'period.status', className: 'text-center' },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
                ]
            });

            // 2. Table Slip Absensi
            var tableAbsensi = $('#table-slip-absensi').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.slip-karyawan.json-absensi') }}",
                language: dtLanguage,
                order: [],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'periode', name: 'periode_bulan' },
                    { data: 'info_upload', name: 'tgl_upload' },
                    { data: 'status', name: 'status', className: 'text-center' },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
                ]
            });

            // 3. Table Slip Lembur
            var tableLembur = $('#table-slip-lembur').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.slip-karyawan.json-lembur') }}",
                language: dtLanguage,
                order: [],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'periode', name: 'period.nama_periode' },
                    { data: 'rincian_lembur', name: 'total_upah_lembur' },
                    { data: 'status_approval', name: 'period.status', className: 'text-center' },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
                ]
            });

            // 4. Table Slip THR
            var tableThr = $('#table-slip-thr').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.slip-karyawan.json-thr') }}",
                language: dtLanguage,
                order: [],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'periode', name: 'period.nama_periode' },
                    { data: 'thr_bersih_formatted', name: 'thr_bersih' },
                    { data: 'status_approval', name: 'period.status', className: 'text-center' },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
                ]
            });

            // 5. Table Slip Honorarium (Khusus Dosen)
            var tableHonorarium = null;
            if ($('#table-slip-honorarium').length) {
                tableHonorarium = $('#table-slip-honorarium').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('admin.slip-karyawan.json-honorarium') }}",
                    language: dtLanguage,
                    order: [],
                    columns: [
                        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                        { data: 'periode', name: 'period.nama_periode' },
                        { data: 'honor_bersih_formatted', name: 'total_transfer' },
                        { data: 'status_approval', name: 'period.status', className: 'text-center' },
                        { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
                    ]
                });
            }

            // Tab switch click handler: sync URL param & adjust columns
            $('#slipTabs a[data-toggle="tab"]').on('click', function(e) {
                e.preventDefault();
                $(this).tab('show');
            });

            $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                var tabKey = $(this).data('tab') || 'gaji';
                if (window.history.replaceState) {
                    var newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?tab=' + tabKey;
                    window.history.replaceState({ path: newUrl }, '', newUrl);
                }
                $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
            });

            // Reload button listener (reloads all initialized tables)
            $('#btn-reload').on('click', function() {
                var $btn = $(this);
                var $icon = $btn.find('i');
                $icon.addClass('fa-spin');
                $btn.prop('disabled', true);

                tableGaji.ajax.reload(function() {
                    tableAbsensi.ajax.reload(function() {
                        tableLembur.ajax.reload(function() {
                            tableThr.ajax.reload(function() {
                                if (tableHonorarium) {
                                    tableHonorarium.ajax.reload(function() {
                                        $icon.removeClass('fa-spin');
                                        $btn.prop('disabled', false);
                                    });
                                } else {
                                    $icon.removeClass('fa-spin');
                                    $btn.prop('disabled', false);
                                }
                            });
                        });
                    });
                });
            });
        });
    </script>
@endsection

