@extends('system::template.admin.header')
@section('title', $title ?? 'Master Data Armada Kendaraan Kampus')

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
        title="Master Data Armada Kendaraan Kampus"
        subtitle="Kelola data unit kendaraan dinas operasional universitas, nomor polisi, kapasitas kursi, dan kelaikan jalan"
        :icon="$menuIcon ?? 'fas fa-car'"
        :breadcrumb="true"
    >
        <x-slot name="actions">
            <button type="button" class="btn btn-outline-secondary btn-sm mr-2" id="btn-reload" title="Refresh Data">
                <i class="fas fa-sync-alt mr-1"></i> Refresh
            </button>
            <button type="button" class="btn btn-primary btn-sm font-weight-bold" id="btn-create-armada">
                <i class="fas fa-plus mr-1"></i> Tambah Armada Baru
            </button>
        </x-slot>
    </x-tsu-page-header>

    <div class="container-fluid px-3">
        {{-- STAT CARDS --}}
        <div class="tsu-stat-grid">
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon bg-info text-white">
                    <i class="fas fa-car"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">Total Armada</div>
                    <div class="h4 mb-0 font-weight-bold text-dark">{{ number_format($stats['total'] ?? 0) }}</div>
                </div>
            </div>
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon bg-success text-white">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">Siap Jalan</div>
                    <div class="h4 mb-0 font-weight-bold text-success">{{ number_format($stats['siap_pakai'] ?? 0) }}</div>
                </div>
            </div>
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon bg-warning text-dark">
                    <i class="fas fa-tools"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">Perbaikan / Servis</div>
                    <div class="h4 mb-0 font-weight-bold text-warning">{{ number_format($stats['perbaikan'] ?? 0) }}</div>
                </div>
            </div>
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon bg-teal text-white">
                    <i class="fas fa-chair"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">Total Kursi Penumpang</div>
                    <div class="h4 mb-0 font-weight-bold text-dark">{{ number_format($stats['total_seat'] ?? 0) }}</div>
                </div>
            </div>
        </div>

        {{-- TABLE CARD --}}
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px; overflow: hidden;">
            <div class="tsu-card-header-clean d-flex align-items-center justify-content-between">
                <div class="font-weight-bold text-dark" style="font-size: 1rem;">
                    <i class="fas fa-list mr-2 text-primary"></i>Daftar Armada Kendaraan Dinas TSU
                </div>
            </div>
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-hover table-striped w-100" id="tableArmada">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="12%">Kode</th>
                                <th width="24%">Nama Kendaraan &amp; Kategori</th>
                                <th width="15%">Nomor Polisi</th>
                                <th width="12%">Kapasitas</th>
                                <th width="14%">Kondisi</th>
                                <th width="9%" class="text-center">Status</th>
                                <th width="9%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL FORM ARMADA --}}
    <div class="modal fade" id="modalArmada" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold text-white" id="modalTitleArmada">
                        <i class="fas fa-car mr-2"></i> Tambah Armada Baru
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formArmada">
                    <input type="hidden" id="armada_id" name="armada_id">
                    <div class="modal-body p-4 bg-white">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Kode Armada <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="kode_armada" name="kode_armada" placeholder="Contoh: ARM-01" required>
                            </div>
                            <div class="col-md-5 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Nama Kendaraan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_kendaraan" name="nama_kendaraan" placeholder="Toyota HiAce Commuter" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Nomor Polisi (Plat) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nomor_polisi" name="nomor_polisi" placeholder="AD 7012 TSU" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Jenis Kendaraan <span class="text-danger">*</span></label>
                                <select class="form-control" id="jenis_kendaraan" name="jenis_kendaraan" required>
                                    <option value="MPV">MPV / Minivan (Avanza, Innova)</option>
                                    <option value="Minibus">Minibus (HiAce, Elf)</option>
                                    <option value="Bus">Bus Kampus</option>
                                    <option value="Sedan">Sedan Tamu VIP</option>
                                    <option value="Pickup">Operasional / Pickup</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Kapasitas Kursi (Seat) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="kapasitas_penumpang" name="kapasitas_penumpang" min="1" placeholder="7" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Kondisi Kelaikan <span class="text-danger">*</span></label>
                                <select class="form-control" id="kondisi" name="kondisi" required>
                                    <option value="siap_pakai">Siap Pakai</option>
                                    <option value="perbaikan">Dalam Perbaikan / Servis</option>
                                    <option value="tidak_layak">Tidak Layak</option>
                                </select>
                            </div>

                            <div class="col-md-8 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Keterangan / Spesifikasi</label>
                                <input type="text" class="form-control" id="keterangan" name="keterangan" placeholder="Contoh: Transmisi manual, AC dingin, audio, bagasi lega">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold small text-muted text-uppercase">Status Keaktifan</label>
                                <select class="form-control" id="is_active" name="is_active">
                                    <option value="1">Aktif</option>
                                    <option value="0">Non-Aktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm font-weight-bold" id="btnSubmitArmada">
                            <i class="fas fa-save mr-1"></i> Simpan Data Armada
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
            var table = $('#tableArmada').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route("admin.master-armada.datatable") }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'kode_armada', name: 'kode_armada' },
                    { data: 'nama_kendaraan', name: 'nama_kendaraan' },
                    { data: 'nomor_polisi', name: 'nomor_polisi' },
                    { data: 'kapasitas_penumpang', name: 'kapasitas_penumpang' },
                    { data: 'kondisi', name: 'kondisi' },
                    { data: 'is_active', name: 'is_active', className: 'text-center' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                language: {
                    emptyTable: 'Belum ada data armada kendaraan',
                    processing: '<div class="spinner-border text-primary" role="status"></div>'
                }
            });

            $('#btn-reload').click(function() {
                table.ajax.reload(null, false);
            });

            // Open Modal Tambah
            $('#btn-create-armada').click(function() {
                $('#formArmada')[0].reset();
                $('#armada_id').val('');
                $('#modalTitleArmada').html('<i class="fas fa-car mr-2"></i> Tambah Armada Baru');
                $('#modalArmada').modal('show');
            });

            // Open Modal Edit
            $(document).on('click', '.btn-edit', function() {
                var id = $(this).data('id');
                $.get('{{ url("admin/master-armada") }}/' + id, function(res) {
                    if (res.status === 'success') {
                        var d = res.data;
                        $('#armada_id').val(d.id);
                        $('#kode_armada').val(d.kode_armada);
                        $('#nama_kendaraan').val(d.nama_kendaraan);
                        $('#nomor_polisi').val(d.nomor_polisi);
                        $('#jenis_kendaraan').val(d.jenis_kendaraan);
                        $('#kapasitas_penumpang').val(d.kapasitas_penumpang);
                        $('#kondisi').val(d.kondisi);
                        $('#keterangan').val(d.keterangan);
                        $('#is_active').val(d.is_active ? '1' : '0');

                        $('#modalTitleArmada').html('<i class="fas fa-edit mr-2"></i> Edit Data Armada');
                        $('#modalArmada').modal('show');
                    }
                });
            });

            // Submit Form
            $('#formArmada').submit(function(e) {
                e.preventDefault();
                var id = $('#armada_id').val();
                var url = id ? ('{{ url("admin/master-armada") }}/' + id) : '{{ route("admin.master-armada.store") }}';
                var method = id ? 'PUT' : 'POST';

                var btn = $('#btnSubmitArmada');
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

                $.ajax({
                    url: url,
                    type: method,
                    data: $(this).serialize(),
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(res) {
                        btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Data Armada');
                        $('#modalArmada').modal('hide');
                        Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1800, showConfirmButton: false });
                        table.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Data Armada');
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
                    title: 'Hapus Armada?',
                    text: 'Apakah Anda yakin ingin menghapus armada "' + name + '"?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ url("admin/master-armada") }}/' + id,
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
