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
    .badge-teal {
        background-color: #0d9488;
        color: #ffffff;
    }
</style>
@endsection

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
            <div>
                <h1 class="m-0 text-dark font-weight-bold" style="font-size: 1.5rem;">
                    <i class="fas fa-clipboard-list text-primary mr-2"></i>{{ $title }}
                </h1>
                <p class="text-muted small mb-0">Identifikasi kebutuhan &amp; prioritas pelatihan berdasarkan gap kompetensi, usulan unit, dan arah strategis universitas.</p>
            </div>
            <div class="mt-2 mt-md-0 d-flex gap-2">
                <button type="button" class="btn btn-primary rounded-pill px-3 shadow-sm font-weight-bold" id="btnTambahTna">
                    <i class="fas fa-plus-circle mr-1"></i> Usulkan TNA Baru
                </button>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        {{-- 4 STAT CARDS SUMMARY TNA --}}
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
                <div class="tsu-stat-card">
                    <div class="tsu-stat-icon bg-primary text-white">
                        <i class="fas fa-folder-open"></i>
                    </div>
                    <div>
                        <div class="text-muted small font-weight-bold text-uppercase">Total Usulan ({{ $tahun }})</div>
                        <div class="h4 mb-0 font-weight-bold text-dark">{{ number_format($stats['total'] ?? 0) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
                <div class="tsu-stat-card">
                    <div class="tsu-stat-icon bg-warning text-white">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <div class="text-muted small font-weight-bold text-uppercase">Menunggu Verifikasi</div>
                        <div class="h4 mb-0 font-weight-bold text-warning">{{ number_format($stats['diajukan'] ?? 0) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
                <div class="tsu-stat-card">
                    <div class="tsu-stat-icon bg-success text-white">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <div class="text-muted small font-weight-bold text-uppercase">Disetujui SDM</div>
                        <div class="h4 mb-0 font-weight-bold text-success">{{ number_format($stats['disetujui'] ?? 0) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
                <div class="tsu-stat-card">
                    <div class="tsu-stat-icon bg-teal text-white" style="background-color: #0d9488;">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div>
                        <div class="text-muted small font-weight-bold text-uppercase">Estimasi Anggaran Disetujui</div>
                        <div class="h5 mb-0 font-weight-bold text-dark">Rp {{ number_format($stats['total_biaya'] ?? 0, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- FILTER CARD --}}
        <div class="card shadow-sm border-0 mb-3" style="border-radius: 12px;">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-md-2 col-6 mb-2 mb-md-0">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Tahun Periode</label>
                        <select class="form-control form-control-sm" id="filter_tahun">
                            @for($y = date('Y') + 1; $y >= 2022; $y--)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-3 col-6 mb-2 mb-md-0">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Status Usulan</label>
                        <select class="form-control form-control-sm" id="filter_status">
                            <option value="">-- Semua Status --</option>
                            <option value="Diajukan">Diajukan</option>
                            <option value="Diverifikasi">Diverifikasi</option>
                            <option value="Disetujui">Disetujui</option>
                            <option value="Ditolak">Ditolak</option>
                            <option value="Draft">Draft</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-6 mb-2 mb-md-0">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Prioritas</label>
                        <select class="form-control form-control-sm" id="filter_prioritas">
                            <option value="">-- Semua Prioritas --</option>
                            <option value="Tinggi">Tinggi (High)</option>
                            <option value="Sedang">Sedang (Medium)</option>
                            <option value="Rendah">Rendah (Low)</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-6 mb-2 mb-md-0">
                        <label class="small text-muted font-weight-bold text-uppercase mb-1">Unit Pengusul</label>
                        <select class="form-control form-control-sm" id="filter_unit">
                            <option value="">-- Semua Unit Kerja --</option>
                            @foreach($units as $u)
                                <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1 col-12 d-flex align-items-end mt-2 mt-md-0">
                        <button type="button" class="btn btn-secondary btn-sm btn-block" id="btnResetFilter" title="Reset Filter">
                            <i class="fas fa-undo"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABLE CARD --}}
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px; overflow: hidden;">
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-hover table-striped w-100" id="tableTna">
                        <thead class="thead-light">
                            <tr>
                                <th width="4%" class="text-center">No</th>
                                <th width="12%">No. TNA</th>
                                <th width="24%">Kebutuhan Pelatihan</th>
                                <th width="16%">Unit Pengusul</th>
                                <th width="14%">Target Peserta</th>
                                <th width="9%" class="text-center">Prioritas</th>
                                <th width="11%">Est. Biaya</th>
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

{{-- MODAL TAMBAH / EDIT TNA --}}
<div class="modal fade" id="modalFormTna" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold text-white" id="modalFormTnaTitle">
                    <i class="fas fa-plus-circle mr-2"></i> Usulkan Analisis Kebutuhan Pelatihan (TNA)
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formTna">
                <input type="hidden" id="tna_id">
                <div class="modal-body p-4 bg-white">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Tahun Periode <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="tna_tahun" name="tahun" value="{{ date('Y') }}" min="2020" max="2035" required>
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Unit Kerja Pengusul <span class="text-danger">*</span></label>
                            <select class="form-control" id="tna_unit_id" name="unit_id">
                                <option value="">-- Pilih Unit / Fakultas / Prodi --</option>
                                @foreach($units as $u)
                                    <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Nama Pengusul</label>
                            <input type="text" class="form-control" id="tna_nama_pengusul" name="nama_pengusul" value="{{ Auth::user()->name ?? '' }}" placeholder="Nama PIC Pengusul">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Nama / Topik Kebutuhan Pelatihan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="tna_nama_kebutuhan" name="nama_kebutuhan" placeholder="Contoh: Pelatihan Analisis Big Data Menggunakan Python &amp; SPSS" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Kategori Kompetensi <span class="text-danger">*</span></label>
                            <select class="form-control" id="tna_kategori_kompetensi" name="kategori_kompetensi" required>
                                <option value="Teknis">Teknis (Hard Skills)</option>
                                <option value="Perilaku">Perilaku (Soft Skills / Integritas)</option>
                                <option value="Digital">Digital / Teknologi Informasi</option>
                                <option value="Kepemimpinan">Kepemimpinan / Manajerial</option>
                                <option value="Pedagogik">Pedagogik / Sertifikasi Dosen</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Sumber Kebutuhan <span class="text-danger">*</span></label>
                            <select class="form-control" id="tna_sumber_kebutuhan" name="sumber_kebutuhan" required>
                                <option value="Assessment">Assessment Pegawai</option>
                                <option value="KPI">Evaluasi Kinerja / KPI</option>
                                <option value="Usulan Atasan">Usulan Atasan / Fakultas</option>
                                <option value="Audit">Audit Mutu Internal (AMI)</option>
                                <option value="Regulasi">Regulasi / Kebijakan Kemdikbud</option>
                                <option value="Renstra">Renstra Universitas</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Rekomendasi Solusi <span class="text-danger">*</span></label>
                            <select class="form-control" id="tna_rekomendasi_solusi" name="rekomendasi_solusi" required>
                                <option value="Training">Training / Pelatihan</option>
                                <option value="Workshop">Workshop / Lokakarya</option>
                                <option value="Coaching">Coaching / Mentoring</option>
                                <option value="Sertifikasi">Sertifikasi Profesi</option>
                                <option value="Perbaikan Proses">Perbaikan Proses Kerja</option>
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Kondisi / Kesenjangan (Gap) Saat Ini <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="tna_gap_kompetensi" name="gap_kompetensi" rows="2" placeholder="Uraikan kendala, masalah di unit, atau kesenjangan kompetensi yang dihadapi saat ini" required></textarea>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Tujuan Pengembangan yang Ingin Dicapai <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="tna_tujuan_pengembangan" name="tujuan_pengembangan" rows="2" placeholder="Hasil konkret atau kompetensi yang diharapkan setelah pelatihan" required></textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Target Peserta <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="tna_target_peserta" name="target_peserta" placeholder="Misal: Seluruh Dosen Prodi TI / Tendik Keuangan" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Est. Peserta <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="tna_estimasi_peserta" name="estimasi_peserta" min="1" value="10" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Estimasi Biaya (Rp)</label>
                            <input type="number" class="form-control" id="tna_estimasi_biaya" name="estimasi_biaya" min="0" step="50000" placeholder="0">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Tingkat Prioritas <span class="text-danger">*</span></label>
                            <select class="form-control" id="tna_prioritas" name="prioritas" required>
                                <option value="Tinggi">Tinggi (Mendesak / Prioritas Utama)</option>
                                <option value="Sedang" selected>Sedang (Diprogramkan Normal)</option>
                                <option value="Rendah">Rendah (Dapat Ditunda)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold small text-muted text-uppercase">Status Usulan <span class="text-danger">*</span></label>
                            <select class="form-control" id="tna_status" name="status" required>
                                <option value="Draft">Draft (Simpan Sementara)</option>
                                <option value="Diajukan" selected>Diajukan ke SDM</option>
                                <option value="Diverifikasi">Diverifikasi SDM</option>
                                <option value="Disetujui">Disetujui</option>
                                <option value="Ditolak">Ditolak</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm font-weight-bold" id="btnSaveTna">
                        <i class="fas fa-save mr-1"></i> Simpan Usulan TNA
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL DETAIL TNA --}}
<div class="modal fade" id="modalDetailTna" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title font-weight-bold text-white">
                    <i class="fas fa-file-alt mr-2"></i> Rincian Usulan Training Needs Analysis (<span id="dt_tna_nomor"></span>)
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4 bg-white" id="modalDetailTnaBody">
                <div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL VERIFIKASI / APPROVAL TNA --}}
<div class="modal fade" id="modalVerifyTna" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title font-weight-bold text-white">
                    <i class="fas fa-check-circle mr-2"></i> Verifikasi Usulan TNA
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formVerifyTna">
                <input type="hidden" id="verify_tna_id">
                <div class="modal-body p-4 bg-white">
                    <div class="alert alert-info py-2 px-3 small mb-3">
                        Nomor TNA: <strong id="verify_tna_nomor"></strong>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold small text-muted text-uppercase">Keputusan Verifikasi <span class="text-danger">*</span></label>
                        <select class="form-control" id="verify_status" name="status" required>
                            <option value="Disetujui">Setujui Usulan (Diteruskan ke Training Plan)</option>
                            <option value="Diverifikasi">Diverifikasi (Perlu Kajian Lanjutan)</option>
                            <option value="Ditolak">Tolak Usulan</option>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label class="font-weight-bold small text-muted text-uppercase">Catatan Verifikasi / Alasan</label>
                        <textarea class="form-control" id="verify_catatan" rows="3" placeholder="Tuliskan catatan verifikasi atau saran rekomendasi untuk pengusul..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm font-weight-bold" id="btnConfirmVerify">
                        <i class="fas fa-check mr-1"></i> Simpan Keputusan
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
        var table = $('#tableTna').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route("admin.training-tna.datatable") }}',
                data: function(d) {
                    d.tahun = $('#filter_tahun').val();
                    d.status = $('#filter_status').val();
                    d.prioritas = $('#filter_prioritas').val();
                    d.unit_id = $('#filter_unit').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                { data: 'nomor_tna', name: 'nomor_tna' },
                { data: 'nama_kebutuhan', name: 'nama_kebutuhan' },
                { data: 'unit', name: 'unit.nama_unit' },
                { data: 'target_peserta', name: 'target_peserta' },
                { data: 'prioritas', name: 'prioritas', className: 'text-center' },
                { data: 'estimasi_biaya', name: 'estimasi_biaya' },
                { data: 'status', name: 'status', className: 'text-center' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
            ],
            language: {
                emptyTable: 'Belum ada data usulan Training Needs Analysis',
                processing: '<div class="spinner-border text-primary" role="status"></div>'
            }
        });

        $('#filter_tahun, #filter_status, #filter_prioritas, #filter_unit').change(function() {
            table.ajax.reload();
        });

        $('#btnResetFilter').click(function() {
            $('#filter_status').val('');
            $('#filter_prioritas').val('');
            $('#filter_unit').val('');
            table.ajax.reload();
        });

        // Modal Tambah
        $('#btnTambahTna').click(function() {
            $('#formTna')[0].reset();
            $('#tna_id').val('');
            $('#modalFormTnaTitle').html('<i class="fas fa-plus-circle mr-2"></i> Usulkan Analisis Kebutuhan Pelatihan (TNA)');
            $('#tna_tahun').val('{{ $tahun }}');
            $('#modalFormTna').modal('show');
        });

        // Submit Form Tambah / Edit
        $('#formTna').submit(function(e) {
            e.preventDefault();
            var id = $('#tna_id').val();
            var url = id ? ('{{ url("admin/training-tna") }}/' + id) : '{{ route("admin.training-tna.store") }}';
            var method = id ? 'PUT' : 'POST';

            var btn = $('#btnSaveTna');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

            $.ajax({
                url: url,
                type: method,
                data: $(this).serialize(),
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(res) {
                    btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Usulan TNA');
                    $('#modalFormTna').modal('hide');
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
                    btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Usulan TNA');
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.';
                    Swal.fire('Gagal', msg, 'error');
                }
            });
        });

        // Detail TNA
        $(document).on('click', '.btn-detail', function() {
            var id = $(this).data('id');
            $('#modalDetailTnaBody').html('<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>');
            $('#modalDetailTna').modal('show');

            $.get('{{ url("admin/training-tna") }}/' + id, function(res) {
                if (res.status === 'success') {
                    var d = res.data;
                    $('#dt_tna_nomor').text(d.nomor_tna);
                    var html = `
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Topik Pelatihan</span>
                                <div class="font-weight-bold text-dark" style="font-size:1.1rem;">${d.nama_kebutuhan}</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Status Usulan</span>
                                <div>${d.status_badge || d.status}</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Unit Pengusul</span>
                                <div class="font-weight-bold text-secondary">${d.unit ? d.unit.nama_unit : (d.nama_pengusul || '-')}</div>
                                <small class="text-muted">Periode Tahun: ${d.tahun}</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Kategori & Sumber</span>
                                <div class="font-weight-bold text-info">${d.kategori_kompetensi}</div>
                                <small class="text-muted">Sumber: ${d.sumber_kebutuhan}</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Prioritas & Solusi</span>
                                <div>${d.prioritas_badge || d.prioritas}</div>
                                <small class="text-muted">Solusi: ${d.rekomendasi_solusi}</small>
                            </div>
                            <div class="col-12 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Kondisi / Kesenjangan (Gap) Saat Ini</span>
                                <div class="p-2 border rounded bg-light">${d.gap_kompetensi}</div>
                            </div>
                            <div class="col-12 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Tujuan Pengembangan</span>
                                <div class="p-2 border rounded bg-light">${d.tujuan_pengembangan}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Target Peserta</span>
                                <div class="font-weight-bold text-dark">${d.target_peserta} (~${d.estimasi_peserta} Orang)</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Estimasi Biaya</span>
                                <div class="font-weight-bold text-teal" style="font-size:1.05rem;">${d.formatted_biaya || 'Rp ' + Number(d.estimasi_biaya).toLocaleString('id-ID')}</div>
                            </div>
                            ${d.catatan_verifikasi ? `
                            <div class="col-12 mb-2">
                                <span class="text-muted small font-weight-bold text-uppercase d-block">Catatan Verifikasi SDM</span>
                                <div class="p-2 border rounded bg-warning-light text-dark font-weight-bold">${d.catatan_verifikasi}</div>
                                <small class="text-muted">Diverifikasi oleh: ${d.verifier ? d.verifier.nama : (d.verified_by || 'SDM')} (${d.verified_at || ''})</small>
                            </div>` : ''}
                        </div>
                    `;
                    $('#modalDetailTnaBody').html(html);
                }
            });
        });

        // Edit TNA
        $(document).on('click', '.btn-edit', function() {
            var id = $(this).data('id');
            $.get('{{ url("admin/training-tna") }}/' + id, function(res) {
                if (res.status === 'success') {
                    var d = res.data;
                    $('#tna_id').val(d.id);
                    $('#tna_tahun').val(d.tahun);
                    $('#tna_unit_id').val(d.unit_id);
                    $('#tna_nama_pengusul').val(d.nama_pengusul);
                    $('#tna_nama_kebutuhan').val(d.nama_kebutuhan);
                    $('#tna_kategori_kompetensi').val(d.kategori_kompetensi);
                    $('#tna_sumber_kebutuhan').val(d.sumber_kebutuhan);
                    $('#tna_rekomendasi_solusi').val(d.rekomendasi_solusi);
                    $('#tna_gap_kompetensi').val(d.gap_kompetensi);
                    $('#tna_tujuan_pengembangan').val(d.tujuan_pengembangan);
                    $('#tna_target_peserta').val(d.target_peserta);
                    $('#tna_estimasi_peserta').val(d.estimasi_peserta);
                    $('#tna_estimasi_biaya').val(d.estimasi_biaya);
                    $('#tna_prioritas').val(d.prioritas);
                    $('#tna_status').val(d.status);

                    $('#modalFormTnaTitle').html('<i class="fas fa-edit mr-2"></i> Edit Usulan TNA (' + d.nomor_tna + ')');
                    $('#modalFormTna').modal('show');
                }
            });
        });

        // Verifikasi TNA
        $(document).on('click', '.btn-verify', function() {
            var id = $(this).data('id');
            var nomor = $(this).data('nomor');
            $('#verify_tna_id').val(id);
            $('#verify_tna_nomor').text(nomor);
            $('#verify_status').val('Disetujui');
            $('#verify_catatan').val('Usulan TNA telah diverifikasi dan disetujui untuk masuk dalam Training Plan tahunan.');
            $('#modalVerifyTna').modal('show');
        });

        $('#formVerifyTna').submit(function(e) {
            e.preventDefault();
            var id = $('#verify_tna_id').val();
            var btn = $('#btnConfirmVerify');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');

            $.ajax({
                url: '{{ url("admin/training-tna") }}/' + id + '/verify',
                type: 'POST',
                data: $(this).serialize(),
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(res) {
                    btn.prop('disabled', false).html('<i class="fas fa-check mr-1"></i> Simpan Keputusan');
                    $('#modalVerifyTna').modal('hide');
                    table.ajax.reload(null, false);
                    Swal.fire('Sukses', res.message, 'success');
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="fas fa-check mr-1"></i> Simpan Keputusan');
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal memproses verifikasi.';
                    Swal.fire('Gagal', msg, 'error');
                }
            });
        });

        // Delete TNA
        $(document).on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            var nomor = $(this).data('nomor');

            Swal.fire({
                title: 'Hapus Usulan TNA?',
                text: 'Usulan nomor ' + nomor + ' akan dihapus dari sistem.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ url("admin/training-tna") }}/' + id,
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
