@extends('system::template.admin.header')
@section('title', $title)

@section('link_href')
    <style>
        /* TSU Tab Navigation (Underline style matching Lembur Karyawan) */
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
            padding: 0.75rem 1.1rem;
            font-size: 0.83rem;
            font-weight: 600;
            color: #6c757d !important;
            border: none !important;
            border-bottom: 3px solid transparent !important;
            background: transparent !important;
            background-color: transparent !important;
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
            background-color: transparent !important;
            border-bottom: 3px solid transparent !important;
        }
        .card-tabs .card-header .nav-tabs.tsu-tab-nav .nav-link.active,
        .tsu-tab-nav .nav-link.active {
            color: var(--tsu-primary-dark, #094b54) !important;
            border-bottom: 3px solid var(--tsu-primary, #094b54) !important;
            background: transparent !important;
            background-color: transparent !important;
            font-weight: 700;
            box-shadow: none !important;
        }

        /* Modern Table */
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

        /* Export button */
        .tsu-btn-export {
            background: linear-gradient(135deg, #166534 0%, #22c55e 100%);
            color: #ffffff !important;
            border: none;
            border-radius: var(--tsu-radius, 8px);
            font-weight: 600;
            padding: 0.35rem 0.85rem;
            font-size: 0.82rem;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(22, 101, 52, 0.2);
            display: inline-flex;
            align-items: center;
        }
        .tsu-btn-export:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(22, 101, 52, 0.3);
            color: #ffffff !important;
        }

        /* === TSU Stat Cards Grid === */
        .tsu-stat-grid-lembur {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1.25rem;
        }
        @media (max-width: 992px) {
            .tsu-stat-grid-lembur {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 576px) {
            .tsu-stat-grid-lembur {
                grid-template-columns: 1fr;
            }
        }
        .tsu-stat-card {
            border-radius: var(--tsu-radius-lg, 12px);
            padding: 1.15rem 1.25rem;
            box-shadow: 0 4px 14px rgba(9, 75, 84, 0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .tsu-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(9, 75, 84, 0.15);
        }
        .tsu-stat-card__top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.65rem;
        }
        .tsu-stat-card__label {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            opacity: 0.95;
            margin: 0;
        }
        .tsu-stat-card__icon-badge {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            flex-shrink: 0;
        }
        .tsu-stat-card__value {
            font-size: 1.85rem;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.02em;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: baseline;
            gap: 0.35rem;
        }
        .tsu-stat-card__unit {
            font-size: 0.9rem;
            font-weight: 600;
            opacity: 0.85;
        }
        .tsu-stat-card__subtext {
            font-size: 0.75rem;
            font-weight: 500;
            opacity: 0.85;
            line-height: 1.25;
        }

        /* Pagination & Search tweaks */
        .dataTables_wrapper .dataTables_paginate .page-item.active .page-link {
            background-color: var(--tsu-primary, #094b54) !important;
            border-color: var(--tsu-primary, #094b54) !important;
        }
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
    </style>
@endsection

@section('content')
    {{-- TSU Page Header --}}
    <x-tsu-page-header
        title="Riwayat Cuti, Izin & Lembur"
        :icon="$menuIcon ?? 'fas fa-history'"
        :breadcrumb="true"
    >
        <x-slot name="actions">
            <button type="button" class="btn btn-sm tsu-btn-reload" id="btn-reload" title="Segarkan Data Tabel">
                <i class="fas fa-sync-alt mr-1"></i> Refresh
            </button>
        </x-slot>
    </x-tsu-page-header>

    @php
        $currentTab = $activeTab ?? request()->query('tab', 'cuti');
        if (!in_array($currentTab, ['cuti', 'izin', 'lembur'])) {
            $currentTab = 'cuti';
        }
    @endphp

    {{-- Main Content Section --}}
    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary card-outline card-tabs tsu-card">
                <div class="card-header p-0 border-bottom-0">
                    <ul class="nav nav-tabs tsu-tab-nav" id="riwayatTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $currentTab === 'cuti' ? 'active' : '' }}" id="tab-cuti-btn" data-toggle="tab" href="#content-cuti" role="tab" data-tab="cuti" aria-controls="content-cuti" aria-selected="{{ $currentTab === 'cuti' ? 'true' : 'false' }}">
                                <i class="fas fa-calendar-minus mr-2"></i> Riwayat Cuti
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $currentTab === 'izin' ? 'active' : '' }}" id="tab-izin-btn" data-toggle="tab" href="#content-izin" role="tab" data-tab="izin" aria-controls="content-izin" aria-selected="{{ $currentTab === 'izin' ? 'true' : 'false' }}">
                                <i class="fas fa-envelope-open-text mr-2"></i> Riwayat Izin
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $currentTab === 'lembur' ? 'active' : '' }}" id="tab-lembur-btn" data-toggle="tab" href="#content-lembur" role="tab" data-tab="lembur" aria-controls="content-lembur" aria-selected="{{ $currentTab === 'lembur' ? 'true' : 'false' }}">
                                <i class="fas fa-clock mr-2"></i> Riwayat Lembur
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-0">
                    <div class="tab-content" id="riwayatTabsContent">
                        {{-- Tab 1: Cuti --}}
                        <div class="tab-pane fade {{ $currentTab === 'cuti' ? 'show active' : '' }} p-3" id="content-cuti" role="tabpanel" aria-labelledby="tab-cuti-btn">
                            <div class="table-responsive">
                                <table id="table-cuti" class="table table-bordered table-hover tsu-table-modern w-100">
                                    <thead>
                                        <tr>
                                            <th width="5%" class="text-center">No</th>
                                            <th width="18%">Nama Pegawai</th>
                                            <th width="13%">Jenis Cuti</th>
                                            <th width="15%">Tanggal Cuti</th>
                                            <th width="16%">Keterangan</th>
                                            <th width="11%" class="text-center">Berkas Bukti</th>
                                            <th width="11%">Approval Atasan</th>
                                            <th width="11%">Approval SDM</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tab 2: Izin --}}
                        <div class="tab-pane fade {{ $currentTab === 'izin' ? 'show active' : '' }} p-3" id="content-izin" role="tabpanel" aria-labelledby="tab-izin-btn">
                            <div class="table-responsive">
                                <table id="table-izin" class="table table-bordered table-hover tsu-table-modern w-100">
                                    <thead>
                                        <tr>
                                            <th width="5%" class="text-center">No</th>
                                            <th width="18%">Nama Pegawai</th>
                                            <th width="13%">Jenis Izin</th>
                                            <th width="15%">Tanggal Izin</th>
                                            <th width="16%">Keterangan</th>
                                            <th width="11%" class="text-center">Berkas Bukti</th>
                                            <th width="11%">Approval Atasan</th>
                                            <th width="11%">Approval SDM</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tab 3: Lembur --}}
                        <div class="tab-pane fade {{ $currentTab === 'lembur' ? 'show active' : '' }} p-3" id="content-lembur" role="tabpanel" aria-labelledby="tab-lembur-btn">
                            {{-- Stat Cards: Summary Metrics Lembur --}}
                            <div class="tsu-stat-grid-lembur">
                                <!-- Total Lembur -->
                                <div class="tsu-stat-card text-white" style="background: linear-gradient(135deg, #094b54 0%, #0c6170 100%);">
                                    <div class="tsu-stat-card__top">
                                        <span class="tsu-stat-card__label">Total Pengajuan</span>
                                        <div class="tsu-stat-card__icon-badge">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="tsu-stat-card__value">
                                            {{ $totalLembur ?? 0 }} <span class="tsu-stat-card__unit">Data</span>
                                        </div>
                                        <div class="tsu-stat-card__subtext">Seluruh riwayat lembur</div>
                                    </div>
                                </div>

                                <!-- Menunggu Approval -->
                                <div class="tsu-stat-card text-white" style="background: linear-gradient(135deg, #b45309 0%, #d97706 100%);">
                                    <div class="tsu-stat-card__top">
                                        <span class="tsu-stat-card__label">Menunggu Proses</span>
                                        <div class="tsu-stat-card__icon-badge">
                                            <i class="fas fa-hourglass-half"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="tsu-stat-card__value">
                                            {{ $totalWaitingLembur ?? 0 }} <span class="tsu-stat-card__unit">Data</span>
                                        </div>
                                        <div class="tsu-stat-card__subtext">Menunggu atasan / SDM</div>
                                    </div>
                                </div>

                                <!-- Disetujui -->
                                <div class="tsu-stat-card text-white" style="background: linear-gradient(135deg, #166534 0%, #22c55e 100%);">
                                    <div class="tsu-stat-card__top">
                                        <span class="tsu-stat-card__label">Disetujui</span>
                                        <div class="tsu-stat-card__icon-badge">
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="tsu-stat-card__value">
                                            {{ $totalApprovedLembur ?? 0 }} <span class="tsu-stat-card__unit">Data</span>
                                        </div>
                                        <div class="tsu-stat-card__subtext">Disetujui atasan &amp; SDM</div>
                                    </div>
                                </div>

                                <!-- Ditolak -->
                                <div class="tsu-stat-card text-white" style="background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%);">
                                    <div class="tsu-stat-card__top">
                                        <span class="tsu-stat-card__label">Ditolak</span>
                                        <div class="tsu-stat-card__icon-badge">
                                            <i class="fas fa-times-circle"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="tsu-stat-card__value">
                                            {{ $totalRejectedLembur ?? 0 }} <span class="tsu-stat-card__unit">Data</span>
                                        </div>
                                        <div class="tsu-stat-card__subtext">Ditolak atasan / SDM</div>
                                    </div>
                                </div>
                            </div>

                            {{-- Toolbar Lembur --}}
                            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap" style="gap: .75rem;">
                                <h6 class="m-0 font-weight-bold" style="color:var(--tsu-primary-dark, #094b54);font-size:.92rem;display:flex;align-items:center;gap:.45rem;">
                                    <i class="fas fa-business-time" style="color:var(--tsu-primary, #094b54);"></i>
                                    Daftar Pengajuan Lembur Karyawan
                                </h6>
                                <div class="d-flex align-items-center" style="gap:.5rem;">
                                    <button type="button" class="btn btn-sm tsu-btn-export" id="btn-export-excel" title="Export data riwayat lembur ke Excel">
                                        <i class="fas fa-file-excel mr-1"></i> Export Excel
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="table-lembur" class="table table-bordered table-hover tsu-table-modern w-100">
                                    <thead>
                                        <tr>
                                            <th width="5%" class="text-center">No</th>
                                            <th width="18%">Nama Pegawai</th>
                                            <th width="14%">Jenis Lembur</th>
                                            <th width="16%">Tanggal &amp; Waktu</th>
                                            <th width="9%" class="text-center">Total Jam</th>
                                            <th width="16%">Keterangan</th>
                                            <th width="11%" class="text-center">Approval Atasan</th>
                                            <th width="11%" class="text-center">Approval SDM</th>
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

    {{-- Container Modal (for future details/actions) --}}
    <div class="modal fade" id="modal-edit" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" id="modal-edit-content">
                {{-- Dynamic via Ajax --}}
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            // CSRF Setup
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var dtLanguage = {
                emptyTable: '<div class="text-center py-4 text-muted"><i class="fas fa-inbox fa-3x mb-2" style="opacity:0.35;"></i><p class="mb-0 font-weight-500">Belum ada data riwayat tercatat.</p></div>',
                zeroRecords: '<div class="text-center py-4 text-muted"><i class="fas fa-search fa-2x mb-2" style="opacity:0.35;"></i><p class="mb-0">Tidak ditemukan data yang sesuai.</p></div>',
                search: "",
                searchPlaceholder: "Cari riwayat...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                processing: '<div class="text-center p-3 text-primary"><i class="fas fa-spinner fa-spin fa-2x"></i><p class="mt-2 mb-0 font-weight-bold" style="font-size:.85rem;">Memuat data...</p></div>',
                paginate: {
                    first: '<i class="fas fa-angle-double-left"></i>',
                    previous: '<i class="fas fa-angle-left"></i>',
                    next: '<i class="fas fa-angle-right"></i>',
                    last: '<i class="fas fa-angle-double-right"></i>'
                }
            };

            // Inisialisasi DataTable Cuti
            var tableCuti = $('#table-cuti').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.riwayat-izincuti.jsoncuti') }}",
                language: dtLanguage,
                order: [],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'nama', name: 'user.nama' },
                    { data: 'jeniscuti', name: 'masterCuti.jeniscuti' },
                    { data: 'tanggalcuti', name: 'tanggalmulai' },
                    { data: 'keterangan', name: 'keterangan' },
                    { data: 'file_bukti', name: 'file_bukti', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'approvalatasan', name: 'statusatasan' },
                    { data: 'approvalsdm', name: 'statushrd' }
                ]
            });

            // Inisialisasi DataTable Izin
            var tableIzin = $('#table-izin').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.riwayat-izincuti.jsonizin') }}",
                language: dtLanguage,
                order: [],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'nama', name: 'user.nama' },
                    { data: 'jenisizin', name: 'masterIzin.jenisizin' },
                    { data: 'tanggalizin', name: 'tanggalmulai' },
                    { data: 'keterangan', name: 'keterangan' },
                    { data: 'file_bukti', name: 'file_bukti', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'approvalatasan', name: 'statusatasan' },
                    { data: 'approvalsdm', name: 'statushrd' }
                ]
            });

            // Inisialisasi DataTable Lembur
            var tableLembur = $('#table-lembur').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.riwayat-izincuti.jsonlembur') }}",
                language: dtLanguage,
                order: [],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'nama', name: 'user.nama' },
                    { data: 'jenislembur', name: 'masterLembur.jenislembur' },
                    { data: 'tanggalwaktu', name: 'tanggalmulai' },
                    { data: 'total_jam', name: 'total_jam', className: 'text-center' },
                    { data: 'keterangan', name: 'keterangan' },
                    { data: 'approvalatasan', name: 'statusatasan', className: 'text-center' },
                    { data: 'approvalsdm', name: 'statushrd', className: 'text-center' }
                ]
            });

            // Tab switch click handler: sync URL param & adjust columns
            $('#riwayatTabs a[data-toggle="tab"]').on('click', function(e) {
                e.preventDefault();
                $(this).tab('show');
            });

            $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                var tabKey = $(this).data('tab') || 'cuti';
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

                tableCuti.ajax.reload(function() {
                    tableIzin.ajax.reload(function() {
                        tableLembur.ajax.reload(function() {
                            $icon.removeClass('fa-spin');
                            $btn.prop('disabled', false);
                        });
                    });
                });
            });

            // Handle Export Lembur Excel
            $('#btn-export-excel').on('click', function(e) {
                e.preventDefault();
                var btn = $(this);
                var originalHtml = btn.html();
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');

                if (typeof window.exportTimeout !== 'undefined') {
                    clearTimeout(window.exportTimeout);
                }

                $.ajax({
                    url: "{{ route('admin.riwayat-izincuti.export-lembur') }}",
                    type: "GET",
                    success: function(response) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: response.message || 'Export sedang diproses di background.',
                            showConfirmButton: false,
                            timer: 5000,
                            timerProgressBar: true
                        });
                        btn.prop('disabled', false).html(originalHtml);

                        // UX Stopwatch 45 detik
                        window.exportTimeout = setTimeout(function() {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Antrean Terhenti?',
                                html: 'Waktu tunggu terlalu lama. <i>Server</i> tampak sangat sibuk atau <b>Worker Queue</b> sedang mati. <br><br>Pesanan Export Anda sedang tertunda. Harap lapor ke tim IT.',
                                showConfirmButton: true,
                                confirmButtonText: 'Mengerti',
                                confirmButtonColor: '#ffc107'
                            });
                        }, 45000);
                    },
                    error: function(xhr) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: 'Terjadi kesalahan saat meminta export.',
                            showConfirmButton: false,
                            timer: 5000
                        });
                        btn.prop('disabled', false).html(originalHtml);
                    }
                });
            });
        });
    </script>
@endsection
