@extends('system::template.admin.header')
@section('title', $title ?? 'Master Data Ruangan Kampus')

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
            gap: 1rem;
            transition: all 0.2s ease;
        }
        .tsu-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(9, 75, 84, 0.08);
        }
        .tsu-stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }
        .tsu-card-header-clean {
            background: #ffffff;
            border-bottom: 1.5px solid #edf2f7;
            padding: 1rem 1.25rem;
        }
    </style>
@endsection

@section('content')
    <x-tsu-page-header
        title="Master Data Ruangan Kampus"
        subtitle="Kelola direktori seluruh ruangan kampus, kapasitas, gedung, dan fasilitas untuk peminjaman kegiatan civitas TSU"
        :icon="$menuIcon ?? 'fas fa-door-open'"
        :breadcrumb="true"
    >
        <x-slot name="actions">
            <button type="button" class="btn btn-outline-secondary btn-sm mr-2" id="btn-reload" title="Refresh Data">
                <i class="fas fa-sync-alt mr-1"></i> Refresh
            </button>
            <button type="button" class="btn btn-primary btn-sm font-weight-bold" id="btn-create-ruangan">
                <i class="fas fa-plus mr-1"></i> Tambah Ruangan Baru
            </button>
        </x-slot>
    </x-tsu-page-header>

    <div class="container-fluid px-3">
        {{-- STAT CARDS --}}
        <div class="tsu-stat-grid">
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon bg-info text-white">
                    <i class="fas fa-door-open"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">Total Ruangan</div>
                    <div class="h4 mb-0 font-weight-bold text-dark">{{ number_format($stats['total'] ?? 0) }}</div>
                </div>
            </div>
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon bg-success text-white">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">Ruangan Aktif</div>
                    <div class="h4 mb-0 font-weight-bold text-success">{{ number_format($stats['aktif'] ?? 0) }}</div>
                </div>
            </div>
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon bg-danger text-white">
                    <i class="fas fa-tools"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">Renovasi / Non-Aktif</div>
                    <div class="h4 mb-0 font-weight-bold text-danger">{{ number_format($stats['non_aktif'] ?? 0) }}</div>
                </div>
            </div>
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon bg-warning text-dark">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">Total Kapasitas Kursi</div>
                    <div class="h4 mb-0 font-weight-bold text-dark">{{ number_format($stats['kapasitas'] ?? 0) }}</div>
                </div>
            </div>
        </div>

        {{-- TABLE CARD --}}
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px; overflow: hidden;">
            <div class="tsu-card-header-clean d-flex align-items-center justify-content-between">
                <div class="font-weight-bold text-dark" style="font-size: 1rem;">
                    <i class="fas fa-list mr-2 text-primary"></i>Daftar Ruangan Kampus TSU
                </div>
            </div>
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-hover table-striped w-100" id="tableRuangan">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="12%">Kode</th>
                                <th width="22%">Nama Ruangan &amp; Lokasi</th>
                                <th width="12%">Kapasitas</th>
                                <th width="30%">Fasilitas Bawaan</th>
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

    {{-- MODAL FORM RUANGAN --}}
    <div class="modal fade" id="modalRuangan" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold text-white" id="modalTitleRuangan">
                        <i class="fas fa-door-open mr-2"></i> Tambah Ruangan Baru
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formRuangan">
                    <input type="hidden" id="ruangan_id" name="ruangan_id">
                    <div class="modal-body p-4 bg-white">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Kode Ruangan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="kode_ruangan" name="kode_ruangan" placeholder="Contoh: R-AUDIT" required>
                            </div>
                            <div class="col-md-8 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Nama Ruangan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_ruangan" name="nama_ruangan" placeholder="Contoh: Auditorium Utama TSU" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Gedung</label>
                                <input type="text" class="form-control" id="gedung" name="gedung" placeholder="Gedung Rektorat / Gedung A">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Lantai</label>
                                <input type="text" class="form-control" id="lantai" name="lantai" placeholder="Lantai 2 / Lantai 3">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Kapasitas Kursi (Orang) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="kapasitas" name="kapasitas" min="1" placeholder="50" required>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Fasilitas Standar Ruangan</label>
                                <textarea class="form-control" id="fasilitas" name="fasilitas" rows="2" placeholder="Contoh: AC, LCD Proyektor HD, Sound System, 2 Mic Wireless, Whiteboard"></textarea>
                            </div>

                            <div class="col-md-8 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Keterangan / Aturan Khusus</label>
                                <input type="text" class="form-control" id="keterangan" name="keterangan" placeholder="Catatan aturan pemakaian atau pemeliharaan">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Status Ketersediaan</label>
                                <select class="form-control" id="is_active" name="is_active">
                                    <option value="1">Aktif (Dapat Dipinjam)</option>
                                    <option value="0">Non-Aktif (Renovasi / Tertutup)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm font-weight-bold" id="btnSubmitRuangan">
                            <i class="fas fa-save mr-1"></i> Simpan Data Ruangan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            var table = $('#tableRuangan').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route("admin.master-ruangan.datatable") }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'kode_ruangan', name: 'kode_ruangan' },
                    { data: 'nama_ruangan', name: 'nama_ruangan' },
                    { data: 'kapasitas', name: 'kapasitas' },
                    { data: 'fasilitas', name: 'fasilitas' },
                    { data: 'is_active', name: 'is_active', className: 'text-center' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                language: {
                    emptyTable: 'Belum ada data ruangan',
                    processing: '<div class="spinner-border text-primary" role="status"></div>'
                }
            });

            $('#btn-reload').click(function() {
                table.ajax.reload(null, false);
            });

            // Open Modal Tambah
            $('#btn-create-ruangan').click(function() {
                $('#formRuangan')[0].reset();
                $('#ruangan_id').val('');
                $('#modalTitleRuangan').html('<i class="fas fa-door-open mr-2"></i> Tambah Ruangan Baru');
                $('#modalRuangan').modal('show');
            });

            // Open Modal Edit
            $(document).on('click', '.btn-edit', function() {
                var id = $(this).data('id');
                $.get('{{ url("admin/master-ruangan") }}/' + id, function(res) {
                    if (res.status === 'success') {
                        var d = res.data;
                        $('#ruangan_id').val(d.id);
                        $('#kode_ruangan').val(d.kode_ruangan);
                        $('#nama_ruangan').val(d.nama_ruangan);
                        $('#gedung').val(d.gedung);
                        $('#lantai').val(d.lantai);
                        $('#kapasitas').val(d.kapasitas);
                        $('#fasilitas').val(d.fasilitas);
                        $('#keterangan').val(d.keterangan);
                        $('#is_active').val(d.is_active ? '1' : '0');

                        $('#modalTitleRuangan').html('<i class="fas fa-edit mr-2"></i> Edit Data Ruangan');
                        $('#modalRuangan').modal('show');
                    }
                });
            });

            // Submit Form
            $('#formRuangan').submit(function(e) {
                e.preventDefault();
                var id = $('#ruangan_id').val();
                var url = id ? ('{{ url("admin/master-ruangan") }}/' + id) : '{{ route("admin.master-ruangan.store") }}';
                var method = id ? 'PUT' : 'POST';

                var btn = $('#btnSubmitRuangan');
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

                $.ajax({
                    url: url,
                    type: method,
                    data: $(this).serialize(),
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(res) {
                        btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Data Ruangan');
                        $('#modalRuangan').modal('hide');
                        Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1800, showConfirmButton: false });
                        table.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Data Ruangan');
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.';
                        Swal.fire('Gagal', msg, 'error');
                    }
                });
            });

            // Delete
            $(document).on('click', '.btn-delete', function() {
                var id = $(this).data('id');
                var name = $(this).data('name');

                Swal.fire({
                    title: 'Hapus Ruangan?',
                    text: 'Apakah Anda yakin ingin menghapus ruangan "' + name + '"?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ url("admin/master-ruangan") }}/' + id,
                            type: 'DELETE',
                            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                            success: function(res) {
                                Swal.fire({ icon: 'success', title: 'Terhapus', text: res.message, timer: 1800, showConfirmButton: false });
                                table.ajax.reload(null, false);
                            },
                            error: function(xhr) {
                                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menghapus data.';
                                Swal.fire('Gagal', msg, 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
