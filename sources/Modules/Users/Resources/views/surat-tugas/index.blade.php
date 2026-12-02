@extends('system::template.admin.header')
@section('title', $title ?? 'Surat Tugas & Dinas Luar Saya')

@section('link_href')
    <style>
        :root {
            --tsu-primary: #094b54;
            --tsu-primary-dark: #07383f;
            --tsu-primary-light: #cce6e9;
            --tsu-primary-faint: #f0f7f8;
            --tsu-accent-green: #047857;
            --tsu-accent-amber: #b45309;
            --tsu-accent-blue: #0284c7;
            --tsu-radius: 8px;
            --tsu-radius-lg: 12px;
        }

        /* Stat Grid */
        .tsu-stat-grid-tugas {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.15rem;
            margin-bottom: 1.5rem;
        }
        @media (max-width: 768px) {
            .tsu-stat-grid-tugas {
                grid-template-columns: 1fr;
            }
        }

        .tsu-stat-card {
            position: relative;
            border-radius: var(--tsu-radius-lg, 12px) !important;
            padding: 1.25rem 1.35rem !important;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(9, 75, 84, 0.08) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            min-height: 110px !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            background: #ffffff;
            border: 1px solid #e2e8f0;
        }
        .tsu-stat-card:hover {
            transform: translateY(-3px) !important;
            box-shadow: 0 8px 22px rgba(9, 75, 84, 0.16) !important;
        }
        .tsu-stat-card__top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }
        .tsu-stat-card__label {
            font-size: 0.8rem !important;
            font-weight: 700 !important;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #475569;
            margin: 0 !important;
        }
        .tsu-stat-card__icon-badge {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }
        .tsu-stat-card__value {
            font-size: 1.85rem !important;
            font-weight: 800 !important;
            line-height: 1.15 !important;
            letter-spacing: -0.02em;
            color: var(--tsu-primary-dark);
        }

        /* Callout */
        .tsu-callout {
            border-left: 4px solid var(--tsu-accent-blue);
            background: #f0f9ff;
            border-radius: var(--tsu-radius);
            padding: 0.85rem 1.15rem;
            margin-bottom: 1.25rem;
            color: #0369a1;
            font-size: 0.88rem;
        }

        /* Card & Table */
        .tsu-card {
            border-radius: var(--tsu-radius-lg, 12px) !important;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05) !important;
            border: 1px solid #e2e8f0 !important;
            overflow: hidden;
            background: #ffffff;
        }
        .tsu-card-header {
            background: #f8fafc;
            border-bottom: 1.5px solid #e2e8f0;
            padding: 1rem 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .tsu-card-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--tsu-primary-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        #tableSuratTugasUser thead th {
            background: var(--tsu-primary-faint) !important;
            color: var(--tsu-primary-dark) !important;
            font-weight: 700 !important;
            font-size: 0.8rem !important;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            border-bottom: 2px solid var(--tsu-primary-light) !important;
            vertical-align: middle;
            text-align: center;
            padding: 0.75rem 0.6rem;
        }
        #tableSuratTugasUser tbody td {
            vertical-align: middle;
            font-size: 0.86rem;
            padding: 0.75rem 0.6rem;
        }

        .badge-status {
            padding: 0.35rem 0.7rem;
            font-size: 0.78rem;
            font-weight: 700;
            border-radius: 6px;
            letter-spacing: 0.02em;
        }
    </style>
@endsection

@section('content')
    {{-- TSU Page Header --}}
    <x-tsu-page-header
        title="Surat Tugas & Dinas Luar Saya"
        subtitle="Daftar penugasan dinas luar resmi dari universitas yang otomatis tersinkron ke kehadiran (Status DL) Anda"
        :icon="$menuIcon ?? 'fas fa-briefcase'"
        :breadcrumb="true"
    />

    {{-- Main Content Section --}}
    <section class="content">
        <div class="container-fluid">

            {{-- Informasi Callout --}}
            <div class="tsu-callout">
                <div class="d-flex align-items-center">
                    <i class="fas fa-info-circle fa-lg mr-2"></i>
                    <div>
                        <strong>Integrasi Presensi Otomatis:</strong> Hari di mana Anda memiliki Surat Tugas resmi otomatis tercatat sebagai <strong>Dinas Luar (DL)</strong> sehingga presensi Anda diakui valid penuh (1.0) dan tidak terhitung alpa / kurang durasi.
                    </div>
                </div>
            </div>

            {{-- Table Card --}}
            <div class="card card-primary card-outline tsu-card">
                <div class="tsu-card-header">
                    <h3 class="tsu-card-title">
                        <i class="fas fa-list-alt text-primary"></i> Riwayat &amp; Status Surat Penugasan
                    </h3>
                    <div class="d-flex align-items-center" style="gap: 0.5rem;">
                        <button type="button" class="btn btn-sm btn-primary font-weight-bold shadow-sm" data-toggle="modal" data-target="#modalAjukanSuratTugas" style="background-color: #094b54; border-color: #094b54; border-radius: 8px;">
                            <i class="fas fa-paper-plane mr-1"></i> Ajukan Surat Tugas Mandiri
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btnReloadTable" title="Muat Ulang Data">
                            <i class="fas fa-sync-alt mr-1"></i> Refresh
                        </button>
                    </div>
                </div>
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover w-100" id="tableSuratTugasUser">
                            <thead>
                                <tr>
                                    <th width="4%" class="text-center">No</th>
                                    <th width="18%">Nomor Surat</th>
                                    <th width="14%">Kategori</th>
                                    <th width="18%">Rentang Tanggal</th>
                                    <th width="24%">Keperluan &amp; Lokasi</th>
                                    <th width="12%">Pemberi Tugas</th>
                                    <th width="10%" class="text-center">Status</th>
                                    <th width="8%" class="text-center">Berkas</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- MODAL AJUKAN SURAT TUGAS MANDIRI -->
    <div class="modal fade" id="modalAjukanSuratTugas" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
                <form id="formAjukanSuratTugas" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header text-white" style="background-color: #094b54;">
                        <h5 class="modal-title font-weight-bold">
                            <i class="fas fa-paper-plane mr-2"></i>Pengajuan Surat Tugas &amp; Dinas Luar Mandiri
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="alert alert-info small border-0 mb-3" style="border-radius: 8px;">
                            <i class="fas fa-info-circle mr-1"></i> <strong>Catatan Penugasan:</strong> Pengajuan ini akan diverifikasi oleh General Affair &amp; SDM. Setelah disetujui, kehadiran Anda otomatis tercatat sebagai <strong>Dinas Luar (DL)</strong> serta berhak memperoleh transport dinas luar.
                        </div>

                        <div class="row">
                            <!-- Kategori Penugasan -->
                            <div class="col-md-6 col-12 mb-3">
                                <label class="font-weight-bold text-dark small">Kategori Penugasan <span class="text-danger">*</span></label>
                                <select name="kategori_penugasan" id="kategori_penugasan" class="form-control" required>
                                    @if(isset($profile) && $profile->tipe_karyawan === 'Dosen')
                                        <option value="Inisiasi Universitas">Inisiasi Universitas (Penugasan Resmi Rektorat)</option>
                                        <option value="Urusan Pribadi ke Fakultas">Urusan Pribadi ke Fakultas (Rekomendasi Dekan)</option>
                                    @else
                                        <option value="Permohonan Mandiri (Request Tendik)">Permohonan Mandiri (Request Tendik)</option>
                                        <option value="Inisiasi Universitas">Inisiasi Universitas (Penugasan Resmi Pimpinan)</option>
                                    @endif
                                </select>
                                <small class="text-muted">Dosen: Inisiasi universitas / urusan fakultas. Tendik: Request tugas luar.</small>
                            </div>

                            <!-- Nomor Surat (Opsional) -->
                            <div class="col-md-6 col-12 mb-3">
                                <label class="font-weight-bold text-dark small">Nomor Surat Tugas (Opsional)</label>
                                <input type="text" name="nomor_surat" class="form-control" placeholder="Kosongkan jika ingin digenerate oleh General Affair">
                                <small class="text-muted">Isi jika surat tugas telah diterbitkan secara fisik/fakultas.</small>
                            </div>

                            <!-- Tanggal Mulai & Selesai -->
                            <div class="col-md-6 col-12 mb-3">
                                <label class="font-weight-bold text-dark small">Tanggal Mulai Tugas <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_mulai" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6 col-12 mb-3">
                                <label class="font-weight-bold text-dark small">Tanggal Selesai Tugas <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_selesai" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>

                            <!-- Keperluan Tugas -->
                            <div class="col-12 mb-3">
                                <label class="font-weight-bold text-dark small">Keperluan / Agenda Dinas Luar <span class="text-danger">*</span></label>
                                <textarea name="keperluan" class="form-control" rows="2" placeholder="Contoh: Menjadi Narasumber Pelatihan AI di LLDIKTI VI / Mengikuti Rakornas..." required></textarea>
                            </div>

                            <!-- Lokasi Tugas -->
                            <div class="col-md-6 col-12 mb-3">
                                <label class="font-weight-bold text-dark small">Lokasi / Tempat Tugas <span class="text-danger">*</span></label>
                                <input type="text" name="lokasi_tugas" class="form-control" placeholder="Contoh: Hotel Sahid Solo / Kantor LLDIKTI VI" required>
                            </div>

                            <!-- Pejabat Pemberi Tugas -->
                            <div class="col-md-6 col-12 mb-3">
                                <label class="font-weight-bold text-dark small">Pejabat / Instansi Pemberi Tugas</label>
                                <input type="text" name="pejabat_pemberi_tugas" class="form-control" placeholder="Contoh: Rektor / Dekan Fakultas / Pimpinan Unit">
                            </div>

                            <!-- Unggah Berkas Bukti -->
                            <div class="col-md-6 col-12 mb-3">
                                <label class="font-weight-bold text-dark small">Unggah Berkas Bukti / Undangan (Opsional)</label>
                                <input type="file" name="file_surat_tugas" class="form-control-file" accept=".pdf,.jpg,.jpeg,.png">
                                <small class="text-muted">PDF / JPG / PNG, Max 10MB.</small>
                            </div>

                            <!-- Catatan Tambahan -->
                            <div class="col-md-6 col-12 mb-3">
                                <label class="font-weight-bold text-dark small">Catatan Tambahan (Opsional)</label>
                                <input type="text" name="catatan" class="form-control" placeholder="Catatan internal pengajuan...">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm font-weight-bold px-3" style="background-color: #094b54; border-color: #094b54;">
                            <i class="fas fa-paper-plane mr-1"></i> Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
<!-- SweetAlert2 -->
<script src="{{ asset('public/assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
<script>
    $(document).ready(function() {
        var table = $('#tableSuratTugasUser').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('users.surat-tugas.json') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                { data: 'nomor_surat', name: 'nomor_surat', className: 'font-weight-bold text-dark font-monospace' },
                { data: 'kategori_badge', name: 'kategori_penugasan', className: 'text-center' },
                { data: 'rentang_tanggal', name: 'rentang_tanggal' },
                { data: 'keperluan', name: 'keperluan' },
                { data: 'pejabat_pemberi_tugas', name: 'pejabat_pemberi_tugas', defaultContent: '-' },
                { data: 'status_badge', name: 'status_badge', className: 'text-center' },
                { data: 'berkas_btn', name: 'berkas_btn', className: 'text-center', orderable: false, searchable: false }
            ],
            language: {
                search: "Cari Surat Tugas:",
                lengthMenu: "Tampilkan _MENU_ data",
                zeroRecords: "Belum ada pengajuan surat tugas",
                info: "Menampilkan _START_ s/d _END_ dari _TOTAL_ surat tugas",
                infoEmpty: "Tidak ada data",
                paginate: { first: "Pertama", last: "Terakhir", next: "Lanjut", previous: "Kembali" }
            }
        });

        $('#btnReloadTable').click(function() {
            table.ajax.reload(null, false);
        });

        // Submit Pengajuan Mandiri
        $('#formAjukanSuratTugas').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);

            Swal.fire({
                title: 'Kirim Pengajuan Surat Tugas?',
                text: 'Pengajuan akan dikirimkan ke General Affair dan SDM untuk verifikasi.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#094b54',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Kirimkan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Mengirim Pengajuan...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });

                    $.ajax({
                        url: "{{ route('users.surat-tugas.store') }}",
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(res) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil Diajukan!',
                                text: res.message,
                                confirmButtonColor: '#094b54'
                            });
                            $('#modalAjukanSuratTugas').modal('hide');
                            $('#formAjukanSuratTugas')[0].reset();
                            table.ajax.reload(null, false);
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
    });
</script>
@endsection
