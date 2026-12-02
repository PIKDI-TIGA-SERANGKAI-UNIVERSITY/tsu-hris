@extends('system::template.admin.header')

@section('title', $title)

@section('style')
<style>
    .tsu-stat-card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        background: #ffffff;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .tsu-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    }
    .tsu-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
</style>
@endsection

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
            <div>
                <h1 class="m-0 text-dark font-weight-bold" style="font-size: 1.5rem;">
                    <i class="fas fa-calendar-alt text-primary mr-2"></i>{{ $title }}
                </h1>
                <p class="text-muted small mb-0">Penyusunan rencana pelatihan tahunan, jadwal kuartal (Q1–Q4), dan alokasi anggaran biaya pelatihan berbasis pagu RKAT.</p>
            </div>
            <div class="mt-2 mt-md-0 d-flex gap-2">
                <a href="{{ route('admin.training-laporan.index') }}" class="btn btn-outline-primary rounded-pill px-3 shadow-sm font-weight-bold mr-1">
                    <i class="fas fa-file-invoice-dollar mr-1"></i> Laporan Realisasi RKAT
                </a>
                <button type="button" class="btn btn-primary rounded-pill px-3 shadow-sm font-weight-bold" id="btnTambahPlan">
                    <i class="fas fa-plus-circle mr-1"></i> Tambah Program Pelatihan
                </button>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        {{-- 4 STAT CARDS SUMMARY TRAINING PLAN --}}
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
                <div class="tsu-stat-card">
                    <div class="tsu-stat-icon bg-primary text-white">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div>
                        <div class="text-muted small font-weight-bold text-uppercase">Total Rencana Program ({{ $tahun }})</div>
                        <div class="h4 mb-0 font-weight-bold text-dark">{{ number_format($stats['total'] ?? 0) }} Program</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
                <div class="tsu-stat-card">
                    <div class="tsu-stat-icon bg-success text-white">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <div>
                        <div class="text-muted small font-weight-bold text-uppercase">Program Disetujui</div>
                        <div class="h4 mb-0 font-weight-bold text-success">{{ number_format($stats['disetujui'] ?? 0) }} Program</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
                <div class="tsu-stat-card">
                    <div class="tsu-stat-icon bg-info text-white">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div>
                        <div class="text-muted small font-weight-bold text-uppercase">Target Peserta Disetujui</div>
                        <div class="h4 mb-0 font-weight-bold text-info">{{ number_format($stats['total_peserta'] ?? 0) }} Orang</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
                <div class="tsu-stat-card">
                    <div class="tsu-stat-icon text-white" style="background-color: #0d9488;">
                        <i class="fas fa-money-check-alt"></i>
                    </div>
                    <div>
                        <div class="text-muted small font-weight-bold text-uppercase">Total Pagu Anggaran Disetujui</div>
                        <div class="h5 mb-0 font-weight-bold text-dark">Rp {{ number_format($stats['total_anggaran'] ?? 0, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- FILTER CARD --}}
        <div class="card shadow-sm border-0 mb-3" style="border-radius: 12px;">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-md-3 col-6 mb-2 mb-md-0">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Tahun Periode</label>
                        <select class="form-control form-control-sm" id="filter_tahun">
                            @for($y = date('Y') + 1; $y >= 2022; $y--)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-3 col-6 mb-2 mb-md-0">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Jadwal Kuartal</label>
                        <select class="form-control form-control-sm" id="filter_kuartal">
                            <option value="">-- Semua Kuartal --</option>
                            <option value="Q1">Q1 (Januari - Maret)</option>
                            <option value="Q2">Q2 (April - Juni)</option>
                            <option value="Q3">Q3 (Juli - September)</option>
                            <option value="Q4">Q4 (Oktober - Desember)</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-6 mb-2 mb-md-0">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Status Program</label>
                        <select class="form-control form-control-sm" id="filter_status">
                            <option value="">-- Semua Status --</option>
                            <option value="Disetujui">Disetujui</option>
                            <option value="Diusulkan">Diusulkan</option>
                            <option value="Direviu">Direviu</option>
                            <option value="Ditunda">Ditunda</option>
                            <option value="Ditolak">Ditolak</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-12 d-flex align-items-end mt-2 mt-md-0">
                        <button type="button" class="btn btn-secondary btn-sm btn-block" id="btnResetFilter" title="Reset Filter">
                            <i class="fas fa-undo mr-1"></i> Reset Filter
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABLE CARD --}}
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px; overflow: hidden;">
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-hover table-striped w-100" id="tablePlan">
                        <thead class="thead-light">
                            <tr>
                                <th width="4%" class="text-center">No</th>
                                <th width="12%">No. Program</th>
                                <th width="22%">Nama Program Pelatihan</th>
                                <th width="15%">Referensi TNA</th>
                                <th width="10%">Kuartal</th>
                                <th width="14%">Target Peserta</th>
                                <th width="13%">Est. Anggaran</th>
                                <th width="8%" class="text-center">Status</th>
                                <th width="8%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- MODAL TAMBAH / EDIT TRAINING PLAN --}}
<div class="modal fade" id="modalFormPlan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold text-white" id="modalFormPlanTitle">
                    <i class="fas fa-calendar-plus mr-2"></i> Tambah Program Training Plan &amp; Budget
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formPlan">
                <input type="hidden" id="plan_id">
                <div class="modal-body p-4 bg-white">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Tahun Anggaran <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="plan_tahun" name="tahun" value="{{ date('Y') }}" min="2020" max="2035" required>
                        </div>
                        <div class="col-md-9 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Hubungkan dengan Usulan TNA (Opsional)</label>
                            <select class="form-control" id="plan_tna_id" name="tna_id">
                                <option value="">-- Program Mandiri (Bukan Turunan TNA) --</option>
                                @foreach($tnaList as $tna)
                                    <option value="{{ $tna->id }}"
                                            data-nama="{{ $tna->nama_kebutuhan }}"
                                            data-kategori="{{ $tna->kategori_kompetensi }}"
                                            data-target="{{ $tna->target_peserta }}"
                                            data-peserta="{{ $tna->estimasi_peserta }}"
                                            data-biaya="{{ $tna->estimasi_biaya }}"
                                            data-tujuan="{{ $tna->tujuan_pengembangan }}">
                                        {{ $tna->nomor_tna }} - {{ $tna->nama_kebutuhan }} ({{ $tna->unit->nama_unit ?? 'Umum' }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Jika memilih TNA, beberapa form di bawah otomatis terisi.</small>
                        </div>

                        <div class="col-md-8 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Nama Program Pelatihan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="plan_nama_program" name="nama_program" placeholder="Nama pelatihan yang direncanakan" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Kategori Kompetensi</label>
                            <select class="form-control" id="plan_kategori_kompetensi" name="kategori_kompetensi">
                                <option value="Teknis">Teknis (Hard Skills)</option>
                                <option value="Perilaku">Perilaku (Soft Skills / Integritas)</option>
                                <option value="Digital">Digital / Teknologi Informasi</option>
                                <option value="Kepemimpinan">Kepemimpinan / Manajerial</option>
                                <option value="Pedagogik">Pedagogik / Dosen</option>
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Tujuan &amp; Kompetensi Sasaran <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="plan_tujuan_kompetensi" name="tujuan_kompetensi" rows="2" placeholder="Hasil konkret atau kemampuan yang diharapkan setelah pelatihan selesai" required></textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Target Peserta <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="plan_target_peserta" name="target_peserta" placeholder="Contoh: Dosen Prodi Informatika / Tenaga Kependidikan BAU" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Target Peserta <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="plan_estimasi_peserta" name="estimasi_peserta" min="1" value="10" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Metode Pelaksanaan <span class="text-danger">*</span></label>
                            <select class="form-control" id="plan_metode" name="metode" required>
                                <option value="Internal">In-House / Internal Offline</option>
                                <option value="Online">Online / Webinar / LMS</option>
                                <option value="Hybrid">Hybrid (Online &amp; Offline)</option>
                                <option value="Workshop">Workshop / Praktek Kerja</option>
                                <option value="Eksternal">Eksternal (Dikirim ke Lembaga Luar)</option>
                            </select>
                        </div>

                        <div class="col-md-5 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Penyelenggara / Trainer <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="plan_penyelenggara" name="penyelenggara" value="Internal TSU" placeholder="Internal TSU / Vendor Lembaga Luar" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Rencana Kuartal <span class="text-danger">*</span></label>
                            <select class="form-control" id="plan_kuartal" name="kuartal" required>
                                <option value="Q1">Q1 (Jan - Mar)</option>
                                <option value="Q2">Q2 (Apr - Jun)</option>
                                <option value="Q3">Q3 (Jul - Sep)</option>
                                <option value="Q4">Q4 (Okt - Des)</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Jadwal Rencana Pelaksanaan</label>
                            <input type="text" class="form-control" id="plan_jadwal_rencana" name="jadwal_rencana" placeholder="Contoh: Akhir Februari 2026 / Minggu ke-2">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Estimasi Anggaran Biaya (Rp)</label>
                            <input type="number" class="form-control" id="plan_estimasi_biaya" name="estimasi_biaya" min="0" step="50000" placeholder="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Referensi Akun / Kode RKAT</label>
                            <input type="text" class="form-control" id="plan_referensi_rkat" name="referensi_rkat" placeholder="Contoh: RKAT-2026-SDM-TR01">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Indikator Keberhasilan Pelatihan</label>
                            <textarea class="form-control" id="plan_indikator_keberhasilan" name="indikator_keberhasilan" rows="2" placeholder="Contoh: Minimal 90% peserta lulus uji kompetensi / peningkatan skor layanan"></textarea>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Status Program <span class="text-danger">*</span></label>
                            <select class="form-control" id="plan_status" name="status" required>
                                <option value="Diusulkan" selected>Diusulkan</option>
                                <option value="Direviu">Direviu Tim Anggaran</option>
                                <option value="Disetujui">Disetujui</option>
                                <option value="Ditunda">Ditunda</option>
                                <option value="Ditolak">Ditolak</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm font-weight-bold" id="btnSavePlan">
                        <i class="fas fa-save mr-1"></i> Simpan Program Rencana
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL DETAIL TRAINING PLAN --}}
<div class="modal fade" id="modalDetailPlan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title font-weight-bold text-white">
                    <i class="fas fa-calendar-check mr-2"></i> Rincian Training Plan &amp; Budget (<span id="dt_plan_nomor"></span>)
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4 bg-white" id="modalDetailPlanBody">
                <div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL APPROVAL TRAINING PLAN --}}
<div class="modal fade" id="modalApprovePlan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title font-weight-bold text-white">
                    <i class="fas fa-check-circle mr-2"></i> Persetujuan Training Plan &amp; Budget
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formApprovePlan">
                <input type="hidden" id="approve_plan_id">
                <div class="modal-body p-4 bg-white">
                    <div class="alert alert-info py-2 px-3 small mb-3">
                        Program: <strong id="approve_plan_nomor"></strong>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold small text-muted text-uppercase">Keputusan Persetujuan <span class="text-danger">*</span></label>
                        <select class="form-control" id="approve_status" name="status" required>
                            <option value="Disetujui">Setujui Program &amp; Alokasi Pagu</option>
                            <option value="Direviu">Direviu (Kaji Ulang)</option>
                            <option value="Ditunda">Tunda Pelaksanaan</option>
                            <option value="Ditolak">Tolak Program</option>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label class="font-weight-bold small text-muted text-uppercase">Catatan Persetujuan</label>
                        <textarea class="form-control" id="approve_catatan" rows="3" placeholder="Tuliskan catatan arahan persetujuan anggaran atau revisi..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm font-weight-bold" id="btnConfirmApprovePlan">
                        <i class="fas fa-check mr-1"></i> Simpan Persetujuan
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
        var table = $('#tablePlan').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route("admin.training-plan.datatable") }}',
                data: function(d) {
                    d.tahun = $('#filter_tahun').val();
                    d.status = $('#filter_status').val();
                    d.kuartal = $('#filter_kuartal').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                { data: 'nomor_program', name: 'nomor_program' },
                { data: 'nama_program', name: 'nama_program' },
                { data: 'tna_ref', name: 'tna.nama_kebutuhan' },
                { data: 'jadwal_kuartal', name: 'kuartal' },
                { data: 'target_peserta', name: 'target_peserta' },
                { data: 'estimasi_biaya', name: 'estimasi_biaya' },
                { data: 'status', name: 'status', className: 'text-center' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
            ],
            language: {
                emptyTable: 'Belum ada data rencana program pelatihan tahunan',
                processing: '<div class="spinner-border text-primary" role="status"></div>'
            }
        });

        $('#filter_tahun, #filter_status, #filter_kuartal').change(function() {
            table.ajax.reload();
        });

        $('#btnResetFilter').click(function() {
            $('#filter_status').val('');
            $('#filter_kuartal').val('');
            table.ajax.reload();
        });

        // Auto-fill jika memilih TNA
        $('#plan_tna_id').change(function() {
            var selected = $(this).find('option:selected');
            if (selected.val()) {
                $('#plan_nama_program').val(selected.data('nama'));
                if (selected.data('kategori')) $('#plan_kategori_kompetensi').val(selected.data('kategori'));
                if (selected.data('target')) $('#plan_target_peserta').val(selected.data('target'));
                if (selected.data('peserta')) $('#plan_estimasi_peserta').val(selected.data('peserta'));
                if (selected.data('biaya')) $('#plan_estimasi_biaya').val(selected.data('biaya'));
                if (selected.data('tujuan')) $('#plan_tujuan_kompetensi').val(selected.data('tujuan'));
            }
        });

        // Tambah Program Plan
        $('#btnTambahPlan').click(function() {
            $('#formPlan')[0].reset();
            $('#plan_id').val('');
            $('#modalFormPlanTitle').html('<i class="fas fa-calendar-plus mr-2"></i> Tambah Program Training Plan &amp; Budget');
            $('#plan_tahun').val('{{ $tahun }}');
            $('#modalFormPlan').modal('show');
        });

        // Submit Form Plan
        $('#formPlan').submit(function(e) {
            e.preventDefault();
            var id = $('#plan_id').val();
            var url = id ? ('{{ url("admin/training-plan") }}/' + id) : '{{ route("admin.training-plan.store") }}';
            var method = id ? 'PUT' : 'POST';

            var btn = $('#btnSavePlan');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

            $.ajax({
                url: url,
                type: method,
                data: $(this).serialize(),
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(res) {
                    btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Program Rencana');
                    $('#modalFormPlan').modal('hide');
                    table.ajax.reload(null, false);
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Program Rencana');
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.';
                    Swal.fire('Gagal', msg, 'error');
                }
            });
        });

        // Detail Plan
        $(document).on('click', '.btn-detail', function() {
            var id = $(this).data('id');
            $('#modalDetailPlanBody').html('<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>');
            $('#modalDetailPlan').modal('show');

            $.get('{{ url("admin/training-plan") }}/' + id, function(res) {
                if (res.status === 'success') {
                    var d = res.data;
                    $('#dt_plan_nomor').text(d.nomor_program);
                    var html = `
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Nama Program Pelatihan</span>
                                <div class="font-weight-bold text-dark" style="font-size:1.1rem;">${d.nama_program}</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Status Persetujuan</span>
                                <div>${d.status_badge || d.status}</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Tahun & Kuartal</span>
                                <div class="font-weight-bold text-primary">${d.kuartal_badge || d.kuartal}</div>
                                <small class="text-muted">Tahun: ${d.tahun} | ${d.jadwal_rencana || ''}</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Metode & Trainer</span>
                                <div class="font-weight-bold text-teal">${d.metode}</div>
                                <small class="text-muted">${d.penyelenggara}</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Dasar Kebutuhan TNA</span>
                                <div>${d.tna ? ('<span class="badge badge-info">' + d.tna.nomor_tna + '</span>') : '<span class="text-muted small">Mandiri</span>'}</div>
                                <small class="text-muted">${d.tna ? d.tna.nama_kebutuhan : '-'}</small>
                            </div>
                            <div class="col-12 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Tujuan & Kompetensi Sasaran</span>
                                <div class="p-2 border rounded bg-light">${d.tujuan_kompetensi}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Target Peserta</span>
                                <div class="font-weight-bold text-dark">${d.target_peserta} (~${d.estimasi_peserta} Orang)</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Estimasi Anggaran & RKAT</span>
                                <div class="font-weight-bold text-teal" style="font-size:1.05rem;">${d.formatted_biaya || 'Rp ' + Number(d.estimasi_biaya).toLocaleString('id-ID')}</div>
                                <small class="text-muted">Referensi RKAT: ${d.referensi_rkat || '-'}</small>
                            </div>
                            ${d.indikator_keberhasilan ? `
                            <div class="col-12 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Indikator Keberhasilan</span>
                                <div class="p-2 border rounded bg-light font-italic small">${d.indikator_keberhasilan}</div>
                            </div>` : ''}
                            ${d.catatan_persetujuan ? `
                            <div class="col-12 mb-2">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Catatan Persetujuan SDM</span>
                                <div class="p-2 border rounded bg-warning-light text-dark font-weight-bold">${d.catatan_persetujuan}</div>
                                <small class="text-muted">Disetujui oleh: ${d.approver ? d.approver.nama : (d.approved_by || 'SDM')} (${d.approved_at || ''})</small>
                            </div>` : ''}
                        </div>
                    `;
                    $('#modalDetailPlanBody').html(html);
                }
            });
        });

        // Edit Plan
        $(document).on('click', '.btn-edit', function() {
            var id = $(this).data('id');
            $.get('{{ url("admin/training-plan") }}/' + id, function(res) {
                if (res.status === 'success') {
                    var d = res.data;
                    $('#plan_id').val(d.id);
                    $('#plan_tahun').val(d.tahun);
                    $('#plan_tna_id').val(d.tna_id);
                    $('#plan_nama_program').val(d.nama_program);
                    $('#plan_kategori_kompetensi').val(d.kategori_kompetensi);
                    $('#plan_tujuan_kompetensi').val(d.tujuan_kompetensi);
                    $('#plan_target_peserta').val(d.target_peserta);
                    $('#plan_estimasi_peserta').val(d.estimasi_peserta);
                    $('#plan_metode').val(d.metode);
                    $('#plan_penyelenggara').val(d.penyelenggara);
                    $('#plan_kuartal').val(d.kuartal);
                    $('#plan_jadwal_rencana').val(d.jadwal_rencana);
                    $('#plan_estimasi_biaya').val(d.estimasi_biaya);
                    $('#plan_referensi_rkat').val(d.referensi_rkat);
                    $('#plan_indikator_keberhasilan').val(d.indikator_keberhasilan);
                    $('#plan_status').val(d.status);

                    $('#modalFormPlanTitle').html('<i class="fas fa-edit mr-2"></i> Edit Program Plan (' + d.nomor_program + ')');
                    $('#modalFormPlan').modal('show');
                }
            });
        });

        // Approve Plan
        $(document).on('click', '.btn-approve', function() {
            var id = $(this).data('id');
            var nomor = $(this).data('nomor');
            $('#approve_plan_id').val(id);
            $('#approve_plan_nomor').text(nomor);
            $('#approve_status').val('Disetujui');
            $('#approve_catatan').val('Disetujui untuk dilaksanakan pada periode anggaran terkait.');
            $('#modalApprovePlan').modal('show');
        });

        $('#formApprovePlan').submit(function(e) {
            e.preventDefault();
            var id = $('#approve_plan_id').val();
            var btn = $('#btnConfirmApprovePlan');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');

            $.ajax({
                url: '{{ url("admin/training-plan") }}/' + id + '/approve',
                type: 'POST',
                data: $(this).serialize(),
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(res) {
                    btn.prop('disabled', false).html('<i class="fas fa-check mr-1"></i> Simpan Persetujuan');
                    $('#modalApprovePlan').modal('hide');
                    table.ajax.reload(null, false);
                    Swal.fire('Sukses', res.message, 'success');
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="fas fa-check mr-1"></i> Simpan Persetujuan');
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal memproses persetujuan.';
                    Swal.fire('Gagal', msg, 'error');
                }
            });
        });

        // Delete Plan
        $(document).on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            var nomor = $(this).data('nomor');

            Swal.fire({
                title: 'Hapus Program Rencana?',
                text: 'Program nomor ' + nomor + ' akan dihapus dari sistem.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ url("admin/training-plan") }}/' + id,
                        type: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        success: function(res) {
                            table.ajax.reload(null, false);
                            Swal.fire('Terhapus', res.message, 'success');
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
