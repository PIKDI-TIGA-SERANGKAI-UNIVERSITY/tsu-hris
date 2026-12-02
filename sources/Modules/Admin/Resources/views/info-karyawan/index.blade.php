@extends('system::template.admin.header')
@section('title', $title)

@section('link_href')
    <style>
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

        /* Detail button styling */
        .btn-detail {
            background-color: var(--tsu-primary, #094b54);
            border-color: var(--tsu-primary, #094b54);
            color: #ffffff !important;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.78rem;
            padding: 0.3rem 0.75rem;
            transition: all 0.2s ease;
        }
        .btn-detail:hover {
            background-color: var(--tsu-primary-dark, #063940);
            border-color: var(--tsu-primary-dark, #063940);
            transform: translateY(-1px);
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
        title="Info Karyawan"
        :icon="$menuIcon ?? 'fas fa-id-card-alt'"
        :breadcrumb="true"
    >
        <x-slot name="actions">
            <button type="button" class="btn btn-sm tsu-btn-reload" id="btn-reload" title="Segarkan Data Tabel">
                <i class="fas fa-sync-alt mr-1"></i> Refresh
            </button>
        </x-slot>
    </x-tsu-page-header>

    {{-- Main Content Section --}}
    <section class="content">
        <div class="container-fluid">
            {{-- Alert Info Penggunaan --}}
            <div class="alert alert-light border mb-3 shadow-sm d-flex align-items-center" style="border-left: 4px solid var(--tsu-primary, #094b54) !important; border-radius: 8px;">
                <div class="mr-3 text-info" style="font-size: 1.3rem;">
                    <i class="fas fa-info-circle" style="color: var(--tsu-primary, #094b54);"></i>
                </div>
                <div>
                    <strong style="color: var(--tsu-primary-dark, #094b54);">Informasi Kepegawaian Kampus</strong>
                    <div class="text-muted small">
                        Halaman ini dapat diakses oleh seluruh Dosen dan Tendik untuk melihat profil, latar belakang pendidikan, gelar akademik, serta jabatan &amp; pangkat kolega guna mempermudah pembuatan surat tugas, permohonan, dan berkas administrasi.
                    </div>
                </div>
            </div>

            <div class="card card-primary card-outline tsu-card">
                <div class="card-header d-flex align-items-center justify-content-between" style="background:transparent;border-bottom:1px solid rgba(0,0,0,.06);padding:0.9rem 1.25rem;">
                    <h5 class="m-0 font-weight-bold" style="color:var(--tsu-primary-dark, #094b54);font-size:.95rem;display:flex;align-items:center;gap:.5rem;">
                        <i class="fas fa-address-book" style="color:var(--tsu-primary, #094b54);"></i>
                        Daftar Pegawai (Dosen &amp; Tendik)
                    </h5>
                    <div class="card-tools m-0">
                        <span class="badge badge-light border text-muted" style="font-size: 0.78rem; font-weight: 600; padding: 0.4rem 0.75rem;">
                            <i class="fas fa-eye mr-1"></i> Mode Read-Only
                        </span>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive p-3">
                        <table id="table-info-karyawan" class="table table-bordered table-striped tsu-table-modern w-100">
                            <thead>
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th width="20%">Nama Lengkap &amp; Kontak</th>
                                    <th width="15%">Identitas</th>
                                    <th width="20%">Homebase &amp; Posisi</th>
                                    <th width="20%">Jabatan &amp; Pangkat/Golongan</th>
                                    <th width="10%">Status</th>
                                    <th width="10%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MODAL DETAIL CONTAINER --}}
    <div class="modal fade" id="modal-detail" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" id="modal-detail-content">
                {{-- Dynamic via Ajax --}}
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            var dtLanguage = {
                emptyTable: '<div class="text-center py-4 text-muted"><i class="fas fa-users-slash fa-3x mb-2" style="opacity:0.35;"></i><p class="mb-0 font-weight-500">Belum ada data pegawai.</p></div>',
                zeroRecords: '<div class="text-center py-4 text-muted"><i class="fas fa-search fa-2x mb-2" style="opacity:0.35;"></i><p class="mb-0">Tidak ditemukan pegawai yang cocok.</p></div>',
                search: "",
                searchPlaceholder: "Cari nama, NIK, NIDN, unit, atau jabatan...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ pegawai",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(disaring dari _MAX_ total pegawai)",
                processing: '<div class="text-center p-3 text-primary"><i class="fas fa-spinner fa-spin fa-2x"></i><p class="mt-2 mb-0 font-weight-bold" style="font-size:.85rem;">Memuat data pegawai...</p></div>',
                paginate: {
                    first: '<i class="fas fa-angle-double-left"></i>',
                    previous: '<i class="fas fa-angle-left"></i>',
                    next: '<i class="fas fa-angle-right"></i>',
                    last: '<i class="fas fa-angle-double-right"></i>'
                }
            };

            var table = $('#table-info-karyawan').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.info-karyawan.json') }}",
                language: dtLanguage,
                order: [],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'nama_lengkap', name: 'nama' },
                    { data: 'identitas', name: 'nik' },
                    { data: 'homebase_posisi', name: 'homebase_posisi' },
                    { data: 'jabatan', name: 'jabatan' },
                    { data: 'status_karyawan', name: 'status_karyawan' },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
                ]
            });

            // Handle Klik Tombol Detail
            $('body').on('click', '.btn-detail', function(e) {
                e.preventDefault();
                var url = $(this).data('url');

                $('#modal-detail').modal('show');
                $('#modal-detail-content').html(`
                    <div class="text-center p-5">
                        <div class="spinner-border text-info" style="color: var(--tsu-primary, #094b54) !important;"></div>
                        <p class="mt-2 font-weight-600 text-muted">Memuat Detail Info Karyawan...</p>
                    </div>
                `);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(res) {
                        $('#modal-detail-content').html(res);
                    },
                    error: function(xhr) {
                        $('#modal-detail-content').html(`
                            <div class="text-center text-danger p-5">
                                <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                                <p class="mb-0 font-weight-bold">Gagal memuat detail karyawan. Silakan coba beberapa saat lagi.</p>
                            </div>
                        `);
                    }
                });
            });

            // Handle Tombol Refresh
            $('#btn-reload').on('click', function() {
                var $btn = $(this);
                var $icon = $btn.find('i');
                $icon.addClass('fa-spin');
                $btn.prop('disabled', true);

                table.ajax.reload(function() {
                    $icon.removeClass('fa-spin');
                    $btn.prop('disabled', false);
                });
            });
        });
    </script>
@endsection

