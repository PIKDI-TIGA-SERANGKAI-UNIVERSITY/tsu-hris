@extends('system::template.admin.header')
@section('title', $title ?? 'Approval Peminjaman Ruangan')

@section('link_href')
    <style>
        .tsu-stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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
    </style>
@endsection

@section('content')
    <x-tsu-page-header
        title="Approval Peminjaman Ruangan"
        subtitle="Verifikasi dan berikan persetujuan permohonan peminjaman ruangan kampus TSU oleh Kerumahtanggaan"
        :icon="$menuIcon ?? 'fas fa-chalkboard-teacher'"
        :breadcrumb="true"
    >
        <x-slot name="actions">
            <button type="button" class="btn btn-outline-secondary btn-sm" id="btn-reload" title="Refresh Data">
                <i class="fas fa-sync-alt mr-1"></i> Refresh Antrean
            </button>
        </x-slot>
    </x-tsu-page-header>

    <div class="container-fluid px-3">
        {{-- STAT CARDS --}}
        <div class="tsu-stat-grid">
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon bg-warning text-dark">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">Menunggu Verifikasi</div>
                    <div class="h4 mb-0 font-weight-bold text-warning">{{ number_format($stats['menunggu'] ?? 0) }}</div>
                </div>
            </div>
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon bg-success text-white">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">Disetujui</div>
                    <div class="h4 mb-0 font-weight-bold text-success">{{ number_format($stats['disetujui'] ?? 0) }}</div>
                </div>
            </div>
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon bg-danger text-white">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">Ditolak</div>
                    <div class="h4 mb-0 font-weight-bold text-danger">{{ number_format($stats['ditolak'] ?? 0) }}</div>
                </div>
            </div>
            <div class="tsu-stat-card">
                <div class="tsu-stat-icon bg-teal text-white">
                    <i class="fas fa-flag-checkered"></i>
                </div>
                <div>
                    <div class="text-muted small font-weight-bold text-uppercase">Selesai</div>
                    <div class="h4 mb-0 font-weight-bold text-dark">{{ number_format($stats['selesai'] ?? 0) }}</div>
                </div>
            </div>
        </div>

        {{-- FILTER BAR --}}
        <div class="card shadow-sm border-0 mb-3" style="border-radius: 12px;">
            <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="custom-filter-tabs">
                    <button type="button" class="btn-filter-tab active" data-status="menunggu">
                        <i class="fas fa-clock mr-1 text-warning"></i> Antrean Menunggu
                    </button>
                    <button type="button" class="btn-filter-tab" data-status="disetujui">
                        <i class="fas fa-check mr-1 text-success"></i> Sudah Disetujui
                    </button>
                    <button type="button" class="btn-filter-tab" data-status="ditolak">
                        <i class="fas fa-times mr-1 text-danger"></i> Ditolak
                    </button>
                    <button type="button" class="btn-filter-tab" data-status="">Semua Riwayat</button>
                </div>
            </div>
        </div>

        {{-- TABLE CARD --}}
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px; overflow: hidden;">
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-hover table-striped w-100" id="tableApprovalRuangan">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="14%">No Tiket</th>
                                <th width="24%">Kegiatan &amp; Pemohon</th>
                                <th width="18%">Ruangan</th>
                                <th width="18%">Waktu Pelaksanaan</th>
                                <th width="11%">Target Approval</th>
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

    {{-- MODAL DETAIL PEMINJAMAN RUANGAN --}}
    <div class="modal fade" id="modalDetailRuangan" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header text-white" style="background: #094b54 !important;">
                    <h5 class="modal-title font-weight-bold text-white">
                        <i class="fas fa-ticket-alt mr-2 text-warning"></i> Detail Peminjaman Ruangan: <span id="dt_tiket"></span>
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4 bg-white" id="modalDetailBody">
                    <div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL APPROVAL / REJECT --}}
    <div class="modal fade" id="modalActionApproval" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header text-white" id="modalActionHeader">
                    <h5 class="modal-title font-weight-bold text-white" id="modalActionTitle"></h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formActionApproval">
                    <input type="hidden" id="action_peminjaman_id">
                    <input type="hidden" id="action_type">
                    <div class="modal-body p-4 bg-white">
                        <div class="alert alert-info py-2 px-3 small mb-3">
                            Tiket: <strong id="action_tiket"></strong>
                        </div>
                        <div class="form-group mb-0">
                            <label class="font-weight-bold small text-muted text-uppercase" id="lblCatatanApproval">Catatan / Alasan</label>
                            <textarea class="form-control" id="catatan_action" rows="3" placeholder="Tuliskan catatan..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm font-weight-bold text-white" id="btnConfirmAction">Konfirmasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            var currentStatus = 'menunggu';

            var table = $('#tableApprovalRuangan').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route("admin.approval-ruangan.datatable") }}',
                    data: function(d) {
                        d.status = currentStatus;
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'nomor_tiket', name: 'nomor_tiket' },
                    { data: 'nama_kegiatan', name: 'nama_kegiatan' },
                    { data: 'ruangan', name: 'ruangan.nama_ruangan' },
                    { data: 'waktu', name: 'tanggal_mulai' },
                    { data: 'target_approval', name: 'targetApproval.nama' },
                    { data: 'status', name: 'status', className: 'text-center' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                language: {
                    emptyTable: 'Tidak ada antrean approval peminjaman ruangan',
                    processing: '<div class="spinner-border text-primary" role="status"></div>'
                }
            });

            $('.btn-filter-tab').click(function() {
                $('.btn-filter-tab').removeClass('active');
                $(this).addClass('active');
                currentStatus = $(this).data('status');
                table.ajax.reload();
            });

            $('#btn-reload').click(function() {
                table.ajax.reload(null, false);
            });

            // Detail Permohonan
            $(document).on('click', '.btn-detail', function() {
                var id = $(this).data('id');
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
                            table.ajax.reload(null, false);
                        });
                    }
                });
            });
        });
    </script>
@endsection
