<div class="modal-header bg-success text-white">
    <h5 class="modal-title font-weight-bold text-white" style="color: #ffffff !important;">
        <i class="fas fa-check-circle mr-2"></i> Terbitkan & Selesaikan Surat: {{ $surat->nomor_tiket }}
    </h5>
    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>

<form id="form-admin-selesai-surat" action="{{ route('admin.request-surat.admin-store-selesai', $surat->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="modal-body p-4 bg-white">
        <div class="alert alert-light border py-2 px-3 mb-3">
            <div class="small text-muted font-weight-bold">PEMOHON:</div>
            <strong>{{ $surat->pegawai->nama ?? '-' }}</strong> ({{ $surat->pegawai->nik ?? '-' }}) — 
            <span class="text-primary font-weight-bold">{{ $surat->jenis_surat }}</span>
        </div>

        <div class="form-group mb-3">
            <label class="font-weight-bold text-dark">Nomor Surat Resmi SDM / Keluar <span class="text-danger">*</span></label>
            <div class="input-group">
                <input type="text" name="nomor_surat_keluar" id="nomor_surat_keluar" class="form-control" placeholder="Contoh: 001.A/SKet/SDM/X/2026" required>
                <div class="input-group-append">
                    <button type="button" class="btn btn-outline-secondary" id="btnAutoNoSuratKeluar" title="Generate nomor resmi otomatis dari Buku Register">
                        <i class="fas fa-bolt text-warning mr-1"></i> Auto No
                    </button>
                </div>
            </div>
            <small class="text-muted">Klik <strong>Auto No</strong> untuk mengisi format nomor resmi sesuai Buku Register TSU.</small>
        </div>

        <div class="form-group mb-3">
            <label class="font-weight-bold text-dark">Unggah Berkas Surat Resmi Bertanda Tangan / Cap (PDF) <span class="text-danger">*</span></label>
            <input type="file" name="file_surat_hasil" class="form-control-file" accept=".pdf" required>
            <small class="text-muted d-block mt-1">Berkas PDF ini akan dapat langsung diunduh oleh dosen/tendik bersangkutan. Maksimal 10 MB.</small>
        </div>

        <div class="form-group mb-0">
            <label class="font-weight-bold text-dark">Catatan Petugas SDM (Opsional)</label>
            <textarea name="catatan_petugas" class="form-control" rows="2" placeholder="Contoh: Surat asli bertanda tangan basah dapat diambil di Ruang SDM Kampus A pada jam kerja."></textarea>
        </div>
    </div>

    <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
            <i class="fas fa-times mr-1"></i> Batal
        </button>
        <button type="submit" class="btn btn-success px-4 font-weight-bold">
            <i class="fas fa-check-circle mr-1"></i> Terbitkan & Selesaikan
        </button>
    </div>
</form>

<script>
    $('#btnAutoNoSuratKeluar').click(function() {
        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
        $.get("{{ route('admin.nomor-surat.preview') }}", {
            kode_tujuan: 'A',
            kode_jenis_surat: 'SKet',
            kode_unit: 'SDM',
            tanggal_surat: new Date().toISOString().slice(0, 10)
        }, function(res) {
            if (res.success && res.data) {
                $('#nomor_surat_keluar').val(res.data.nomor_surat_lengkap);
            }
        }).always(function() {
            btn.prop('disabled', false).html('<i class="fas fa-bolt text-warning mr-1"></i> Auto No');
        });
    });
</script>
