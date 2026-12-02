@extends('system::template.admin.header')
@section('title', $title)

@section('link_href')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('public/assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="{{ asset('public/assets/plugins/sweetalert2/sweetalert2.min.css') }}">
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('public/assets/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">

    <style>
        .tsu-stat-grid-surat {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        @media (max-width: 991.98px) {
            .tsu-stat-grid-surat { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 575.98px) {
            .tsu-stat-grid-surat { grid-template-columns: 1fr; }
        }
        .stat-card-surat {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            padding: 1.15rem 1.25rem;
            display: flex;
            align-items: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card-surat:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
        }
        .stat-icon-surat {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-right: 1rem;
            flex-shrink: 0;
        }
        .stat-icon--cyan { background: #e0f2fe; color: #0284c7; }
        .stat-icon--indigo { background: #e0e7ff; color: #4f46e5; }
        .stat-icon--green { background: #dcfce7; color: #16a34a; }
        .stat-icon--amber { background: #fef3c7; color: #d97706; }
        .preview-box-nomor {
            background: linear-gradient(135deg, #094b54 0%, #0d626e 100%);
            border-radius: 10px;
            padding: 1rem;
            color: #ffffff;
            text-align: center;
            margin-bottom: 1.25rem;
            box-shadow: 0 4px 12px rgba(9, 75, 84, 0.15);
        }
    </style>
@endsection

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="d-flex align-items-center justify-content-between flex-wrap">
                <div>
                    <h1 class="m-0 font-weight-bold text-dark" style="font-size: 1.5rem;">
                        <i class="fas fa-file-signature text-primary mr-2"></i>Buku Register &amp; Generator Nomor Surat
                    </h1>
                    <p class="text-muted small mb-0 mt-1">
                        Sistem Penomoran Surat Resmi Universitas Tiga Serangkai (Sesuai Standar Tata Persuratan General Affair)
                    </p>
                </div>
                <div class="mt-2 mt-sm-0">
                    <button type="button" class="btn btn-primary font-weight-bold shadow-sm px-3" data-toggle="modal" data-target="#modalGenerateNomor" style="background-color: #094b54; border-color: #094b54; border-radius: 8px;">
                        <i class="fas fa-plus-circle mr-1"></i> Terbitkan Nomor Surat Baru
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">

            <!-- 4 Stat Cards Ringkasan -->
            <div class="tsu-stat-grid-surat">
                <div class="stat-card-surat">
                    <div class="stat-icon-surat stat-icon--cyan">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div>
                        <div class="text-muted small font-weight-600">Terbit Bulan Ini</div>
                        <div class="font-weight-bold" style="font-size: 1.6rem; color: #0f172a;">{{ $totalBulanIni }}</div>
                        <div class="text-muted small" style="font-size: 0.72rem;">Bulan {{ now()->translatedFormat('F Y') }}</div>
                    </div>
                </div>

                <div class="stat-card-surat">
                    <div class="stat-icon-surat stat-icon--indigo">
                        <i class="fas fa-archive"></i>
                    </div>
                    <div>
                        <div class="text-muted small font-weight-600">Total Tahun Ini</div>
                        <div class="font-weight-bold" style="font-size: 1.6rem; color: #0f172a;">{{ $totalTahunIni }}</div>
                        <div class="text-muted small" style="font-size: 0.72rem;">Tahun {{ $currentYear }}</div>
                    </div>
                </div>

                <div class="stat-card-surat">
                    <div class="stat-icon-surat stat-icon--green">
                        <i class="fas fa-building"></i>
                    </div>
                    <div>
                        <div class="text-muted small font-weight-600">Internal Bulan Ini (A)</div>
                        <div class="font-weight-bold text-success" style="font-size: 1.6rem;">{{ $totalInternalBulanIni }}</div>
                        <div class="text-muted small" style="font-size: 0.72rem;">Kode A (Kalangan Internal)</div>
                    </div>
                </div>

                <div class="stat-card-surat">
                    <div class="stat-icon-surat stat-icon--amber">
                        <i class="fas fa-globe-asia"></i>
                    </div>
                    <div>
                        <div class="text-muted small font-weight-600">Eksternal Bulan Ini (B)</div>
                        <div class="font-weight-bold text-warning" style="font-size: 1.6rem;">{{ $totalEksternalBulanIni }}</div>
                        <div class="text-muted small" style="font-size: 0.72rem;">Kode B (Pihak Eksternal)</div>
                    </div>
                </div>
            </div>

            <!-- Tabel Register Surat -->
            <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <h6 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-list-ol mr-1 text-primary"></i> Daftar Register Nomor Surat Keluar
                        </h6>

                        <!-- Filter Bar -->
                        <div class="d-flex flex-wrap align-items-center" style="gap: 0.5rem;">
                            <select id="filter_tahun" class="form-control form-control-sm border" style="width: 100px; border-radius: 6px;">
                                @for($y = $currentYear; $y >= $currentYear - 3; $y--)
                                    <option value="{{ $y }}" {{ $y == $currentYear ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>

                            <select id="filter_bulan" class="form-control form-control-sm border" style="width: 130px; border-radius: 6px;">
                                <option value="all">Semua Bulan</option>
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ $m == $currentMonth ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
                                    </option>
                                @endfor
                            </select>

                            <select id="filter_tujuan" class="form-control form-control-sm border" style="width: 130px; border-radius: 6px;">
                                <option value="all">Semua Tujuan</option>
                                <option value="A">Internal (A)</option>
                                <option value="B">Eksternal (B)</option>
                            </select>

                            <select id="filter_jenis" class="form-control form-control-sm border" style="width: 150px; border-radius: 6px;">
                                <option value="all">Semua Jenis Surat</option>
                                @foreach($jenisSurats as $js)
                                    <option value="{{ $js->kode }}">{{ $js->kode }} - {{ $js->nama_jenis }}</option>
                                @endforeach
                            </select>

                            <select id="filter_unit" class="form-control form-control-sm border" style="width: 140px; border-radius: 6px;">
                                <option value="all">Semua Unit</option>
                                @foreach($units as $u)
                                    <option value="{{ $u->kode }}">{{ $u->kode }} - {{ $u->nama_unit }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table id="table-nomor-surat" class="table table-hover table-striped w-100 align-middle">
                            <thead class="bg-light text-dark">
                                <tr>
                                    <th width="4%" class="text-center align-middle">No</th>
                                    <th width="28%" class="align-middle">Nomor Surat Resmi</th>
                                    <th width="10%" class="align-middle text-center">Tgl Surat</th>
                                    <th width="26%" class="align-middle">Perihal &amp; Tujuan</th>
                                    <th width="16%" class="align-middle">Pemohon / PIC</th>
                                    <th width="8%" class="align-middle text-center">Arsip</th>
                                    <th width="8%" class="align-middle text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- MODAL GENERATE NOMOR SURAT BARU -->
    <div class="modal fade" id="modalGenerateNomor" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
                <form id="formGenerateNomor" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header text-white" style="background-color: #094b54;">
                        <h5 class="modal-title font-weight-bold">
                            <i class="fas fa-hashtag mr-2"></i>Terbitkan Nomor Surat Baru
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body p-4">
                        <!-- Live Preview Card -->
                        <div class="preview-box-nomor">
                            <small class="text-white-50 text-uppercase letter-spacing-1 font-weight-bold d-block mb-1">
                                <i class="fas fa-magic mr-1"></i> Format Nomor Surat Resmi TSU
                            </small>
                            <h3 class="font-weight-bold mb-1 font-monospace" id="liveNomorPreview" style="letter-spacing: 0.5px;">
                                001.A/SK/REK/X/2026
                            </h3>
                            <small class="text-white-50" id="liveFormulaDesc">
                                Rumus: &lt;Nomor Urut&gt;.&lt;Tujuan&gt;/&lt;Jenis Surat&gt;/&lt;Unit&gt;/&lt;Bulan Romawi&gt;/&lt;Tahun&gt;
                            </small>
                        </div>

                        <div class="row">
                            <!-- Kode Tujuan -->
                            <div class="col-md-4 col-12 mb-3">
                                <label class="font-weight-bold text-dark small">Tujuan Penerima <span class="text-danger">*</span></label>
                                <div class="d-flex align-items-center" style="gap: 0.75rem;">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="tujuan_a" name="kode_tujuan" value="A" class="custom-control-input input-trigger-preview" checked>
                                        <label class="custom-control-label font-weight-600" for="tujuan_a">A (Internal)</label>
                                    </div>
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="tujuan_b" name="kode_tujuan" value="B" class="custom-control-input input-trigger-preview">
                                        <label class="custom-control-label font-weight-600" for="tujuan_b">B (Eksternal)</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Kode Jenis Surat (28 Jenis) -->
                            <div class="col-md-4 col-12 mb-3">
                                <label class="font-weight-bold text-dark small">Jenis Surat <span class="text-danger">*</span></label>
                                <select name="kode_jenis_surat" id="gen_kode_jenis" class="form-control select2-gen input-trigger-preview" style="width: 100%;" required>
                                    @foreach($jenisSurats as $js)
                                        <option value="{{ $js->kode }}" {{ $js->kode === 'SK' ? 'selected' : '' }}>
                                            {{ $js->kode }} - {{ $js->nama_jenis }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Kode Unit Pembuat (35 Unit) -->
                            <div class="col-md-4 col-12 mb-3">
                                <label class="font-weight-bold text-dark small">Unit / Bidang Pembuat <span class="text-danger">*</span></label>
                                <select name="kode_unit" id="gen_kode_unit" class="form-control select2-gen input-trigger-preview" style="width: 100%;" required>
                                    @foreach($units as $u)
                                        <option value="{{ $u->kode }}" {{ $u->kode === 'REK' ? 'selected' : '' }}>
                                            {{ $u->kode }} - {{ $u->nama_unit }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Tanggal Surat -->
                            <div class="col-md-4 col-12 mb-3">
                                <label class="font-weight-bold text-dark small">Tanggal Surat <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_surat" id="gen_tanggal_surat" class="form-control input-trigger-preview" value="{{ date('Y-m-d') }}" required>
                            </div>

                            <!-- Pemohon / PIC -->
                            <div class="col-md-8 col-12 mb-3">
                                <label class="font-weight-bold text-dark small">Pemohon / Penanggung Jawab (Opsional)</label>
                                <select name="pemohon_id" id="gen_pemohon_id" class="form-control select2-gen" style="width: 100%;">
                                    <option value="">-- Bukan Penugasan Pegawai Spesifik / Lembaga --</option>
                                    @foreach($karyawans as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama }} ({{ $k->nik ?: '-' }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Perihal Surat -->
                            <div class="col-12 mb-3">
                                <label class="font-weight-bold text-dark small">Perihal / Hal Surat <span class="text-danger">*</span></label>
                                <textarea name="perihal" class="form-control" rows="2" placeholder="Contoh: Pengangkatan Tim Pelaksana Akreditasi Prodi..." required></textarea>
                            </div>

                            <!-- Tujuan / Penerima Surat -->
                            <div class="col-md-6 col-12 mb-3">
                                <label class="font-weight-bold text-dark small">Tujuan / Penerima Surat (Opsional)</label>
                                <input type="text" name="tujuan_surat" class="form-control" placeholder="Contoh: Dekan Fakultas Teknik / LLDIKTI Wilayah VI">
                            </div>

                            <!-- Unggah Berkas Arsip -->
                            <div class="col-md-6 col-12 mb-3">
                                <label class="font-weight-bold text-dark small">Unggah Berkas Arsip (Opsional)</label>
                                <input type="file" name="file_arsip" class="form-control-file" accept=".pdf,.jpg,.jpeg,.png">
                                <small class="text-muted">Format: PDF/JPG/PNG, Max 10MB.</small>
                            </div>

                            <!-- Keterangan -->
                            <div class="col-12 mb-0">
                                <label class="font-weight-bold text-dark small">Catatan Tambahan (Opsional)</label>
                                <input type="text" name="keterangan" class="form-control" placeholder="Catatan internal arsip...">
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm font-weight-bold px-3" style="background-color: #094b54; border-color: #094b54;">
                            <i class="fas fa-check-circle mr-1"></i> Terbitkan &amp; Ambil Nomor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <!-- DataTables -->
    <script src="{{ asset('public/assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <!-- SweetAlert2 -->
    <script src="{{ asset('public/assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
    <!-- Select2 -->
    <script src="{{ asset('public/assets/plugins/select2/js/select2.full.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.select2-gen').select2({
                theme: 'bootstrap4',
                dropdownParent: $('#modalGenerateNomor')
            });

            let table = $('#table-nomor-surat').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                pageLength: 25,
                ajax: {
                    url: "{{ route('admin.nomor-surat.datatable') }}",
                    data: function(d) {
                        d.filter_tahun = $('#filter_tahun').val();
                        d.filter_bulan = $('#filter_bulan').val();
                        d.filter_tujuan = $('#filter_tujuan').val();
                        d.filter_jenis = $('#filter_jenis').val();
                        d.filter_unit = $('#filter_unit').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'nomor_surat_badge', name: 'nomor_surat_lengkap' },
                    { data: 'tanggal_format', name: 'tanggal_surat', className: 'text-center' },
                    { data: 'perihal', name: 'perihal' },
                    { data: 'pemohon_info', name: 'nama_pemohon' },
                    { data: 'file_arsip_btn', name: 'file_arsip', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
                ],
                order: [[2, 'desc']],
                language: {
                    search: "Cari Nomor / Perihal:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    zeroRecords: "Data penomoran surat tidak ditemukan",
                    info: "Menampilkan _START_ s/d _END_ dari _TOTAL_ surat",
                    infoEmpty: "Tidak ada data",
                    paginate: { first: "Pertama", last: "Terakhir", next: "Lanjut", previous: "Kembali" }
                }
            });

            $('#filter_tahun, #filter_bulan, #filter_tujuan, #filter_jenis, #filter_unit').on('change', function() {
                table.draw();
            });

            // Live Preview Calculation
            function updateLivePreview() {
                let kodeTujuan = $('input[name="kode_tujuan"]:checked').val() || 'A';
                let kodeJenis = $('#gen_kode_jenis').val() || 'SK';
                let kodeUnit = $('#gen_kode_unit').val() || 'REK';
                let tanggal = $('#gen_tanggal_surat').val();

                $.ajax({
                    url: "{{ route('admin.nomor-surat.preview') }}",
                    type: "GET",
                    data: {
                        kode_tujuan: kodeTujuan,
                        kode_jenis_surat: kodeJenis,
                        kode_unit: kodeUnit,
                        tanggal_surat: tanggal
                    },
                    success: function(res) {
                        if (res.success) {
                            $('#liveNomorPreview').text(res.data.nomor_surat_lengkap);
                        }
                    }
                });
            }

            $('.input-trigger-preview').on('change keyup', function() {
                updateLivePreview();
            });

            $('#modalGenerateNomor').on('shown.bs.modal', function () {
                updateLivePreview();
            });

            // Form Submit Store
            $('#formGenerateNomor').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);

                Swal.fire({
                    title: 'Terbitkan Nomor Surat?',
                    text: 'Nomor surat resmi akan dicatat secara permanen di buku register universitas.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#094b54',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Terbitkan',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Menerbitkan Nomor...',
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });

                        $.ajax({
                            url: "{{ route('admin.nomor-surat.store') }}",
                            type: "POST",
                            data: formData,
                            contentType: false,
                            processData: false,
                            success: function(res) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil Terbit!',
                                    html: '<strong>' + res.data.nomor_surat_lengkap + '</strong><br><small class="text-muted">Nomor surat resmi telah teregister.</small>',
                                    confirmButtonColor: '#094b54'
                                });
                                $('#modalGenerateNomor').modal('hide');
                                $('#formGenerateNomor')[0].reset();
                                table.ajax.reload();
                                setTimeout(() => window.location.reload(), 1500);
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: xhr.responseJSON?.message || 'Terjadi kesalahan sistem.'
                                });
                            }
                        });
                    }
                });
            });

            // Delete Record
            $(document).on('click', '.btn-delete-nomor', function() {
                let id = $(this).data('id');
                let nomor = $(this).data('nomor');

                Swal.fire({
                    title: 'Hapus Nomor Surat?',
                    html: 'Nomor <strong>' + nomor + '</strong> akan dihapus dari register. Nomor yang telah dihapus tidak dapat dipulihkan kembali.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ url('admin/general-affair/nomor-surat') }}/" + id,
                            type: "DELETE",
                            data: { _token: '{{ csrf_token() }}' },
                            success: function(res) {
                                Swal.fire('Terhapus!', res.message, 'success');
                                table.ajax.reload();
                            },
                            error: function(xhr) {
                                Swal.fire('Gagal!', xhr.responseJSON?.message || 'Gagal menghapus.', 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
