@extends('system::template.admin.header')

@section('title', 'KPI Pegawai – Monitoring Bawahan (Atasan)')

@section('link_href')
    <link rel="stylesheet" href="{{ asset('assets/adminlte/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/adminlte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <style>
        :root {
            --tsu-primary: #094b54;
            --tsu-primary-dark: #063339;
            --tsu-primary-light: #cce6e9;
            --tsu-teal-accent: #0ea5e9;
            --tsu-surface: #ffffff;
            --tsu-bg-subtle: #f8fafc;
            --tsu-border: #e2e8f0;
            --tsu-text-main: #0f172a;
            --tsu-text-muted: #64748b;
        }

        /* Modern Table */
        .tsu-kpi-table thead th {
            background: #f8fafc;
            color: #334155;
            font-weight: 700;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 2px solid #e2e8f0;
            padding: 0.75rem 0.85rem;
            vertical-align: middle;
        }

        .tsu-kpi-table tbody td {
            padding: 0.75rem 0.85rem;
            vertical-align: middle;
            font-size: 0.85rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .staff-row {
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .staff-row:hover {
            background-color: #f8fafc;
        }

        .staff-row.active {
            background-color: #f0fdfa !important;
            border-left: 3px solid var(--tsu-primary);
        }

        .staff-avatar-badge {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.8rem;
            color: #ffffff;
            flex-shrink: 0;
        }

        /* Detail Pengajuan Panel (Mockup Page 2 Bottom Right) */
        .review-panel-box {
            background: #ffffff;
            border: 1px solid var(--tsu-border);
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            height: 100%;
            overflow: hidden;
        }

        .review-field-item {
            display: flex;
            margin-bottom: 0.85rem;
            font-size: 0.85rem;
            line-height: 1.45;
        }

        .review-field-item__label {
            width: 100px;
            font-weight: 600;
            color: var(--tsu-text-muted);
            flex-shrink: 0;
        }

        .review-field-item__val {
            color: var(--tsu-text-main);
            flex-grow: 1;
        }
    </style>
@endsection

@section('content')
<section class="content-header pb-2">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
            <div>
                <h4 class="font-weight-bold mb-1" style="color: var(--tsu-primary);">
                    <i class="fas fa-users-cog mr-2"></i>KPI Pegawai &ndash; Monitoring Bawahan (Atasan)
                </h4>
                <p class="text-muted small mb-0">Pemeriksaan, evaluasi, dan persetujuan capaian KPI staf/bawahan</p>
            </div>
            <div class="bg-white border rounded px-3 py-1 text-dark small font-weight-bold shadow-sm">
                <i class="fas fa-calendar-alt text-primary mr-1"></i> Periode: 
                <span class="text-primary">{{ optional($currentPeriode)->tahun ?? '2026' }} - Triwulan III</span>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">

        <!-- Filter Bar (Mockup Page 2 Bottom Right) -->
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('admin.kpi.individu.pegawai.index') }}" id="filterPegawaiForm" class="row align-items-center">
                    
                    <div class="col-lg-3 col-md-6 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-building mr-1"></i> Unit / Tim</label>
                        <select name="unit_id" class="form-control form-control-sm select2" onchange="document.getElementById('filterPegawaiForm').submit();">
                            <option value="all">Divisi Human Capital (Semua Unit)</option>
                            @foreach($units as $u)
                                <option value="{{ $u->id }}" {{ $selectedUnitId == $u->id ? 'selected' : '' }}>
                                    {{ $u->nama_unit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-calendar-check mr-1"></i> Periode</label>
                        <select name="periode_id" class="form-control form-control-sm select2" onchange="document.getElementById('filterPegawaiForm').submit();">
                            @foreach($periodes as $p)
                                <option value="{{ $p->id }}" {{ $currentPeriode && $currentPeriode->id == $p->id ? 'selected' : '' }}>
                                    Tahun {{ $p->tahun }} - Triwulan III
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-check-circle mr-1"></i> Status Pengajuan</label>
                        <select name="status" class="form-control form-control-sm select2" onchange="document.getElementById('filterPegawaiForm').submit();">
                            <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>Semua Status</option>
                            <option value="submitted" {{ $selectedStatus === 'submitted' ? 'selected' : '' }}>Menunggu Validasi</option>
                            <option value="revision_needed" {{ $selectedStatus === 'revision_needed' ? 'selected' : '' }}>Perlu Revisi</option>
                            <option value="verified" {{ $selectedStatus === 'verified' ? 'selected' : '' }}>Tervalidasi</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted mb-1 d-block"><i class="fas fa-search mr-1"></i> Cari Pegawai</label>
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Nama, NIP, atau jabatan..." value="{{ $search }}">
                    </div>

                    <div class="col-lg-1 col-md-2 align-self-end">
                        <button type="submit" class="btn btn-sm btn-primary btn-block font-weight-bold" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary);">
                            <i class="fas fa-filter"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Split Layout (Table Bawahan Kiri + Detail Pengajuan Kanan - Mockup Page 2) -->
        <div class="row">
            
            <!-- KOLOM KIRI: Table Daftar Bawahan (Col-lg-7) -->
            <div class="col-lg-7 mb-3">
                <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="font-weight-bold text-dark mb-0">
                            <i class="fas fa-users text-primary mr-2"></i>Daftar Staf Bawahan
                        </h6>
                        <span class="badge badge-light border text-muted px-2 py-1 font-weight-bold">
                            Total: {{ $staffList->count() }} Pegawai
                        </span>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table tsu-kpi-table mb-0">
                                <thead>
                                    <tr>
                                        <th width="40" class="text-center">No</th>
                                        <th>Pegawai</th>
                                        <th>Jabatan</th>
                                        <th width="80" class="text-center">Total KPI</th>
                                        <th width="90" class="text-center">Sudah Dikirim</th>
                                        <th width="90" class="text-center">Perlu Revisi</th>
                                        <th width="110" class="text-center">Menunggu Validasi</th>
                                        <th width="90" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $avatarColors = ['#0284c7', '#059669', '#ec4899', '#7c3aed', '#d97706'];
                                    @endphp
                                    @forelse($staffList as $idx => $staf)
                                        @php
                                            $color = $avatarColors[$idx % count($avatarColors)];
                                            $initial = strtoupper(substr($staf->nama, 0, 1));
                                            $isActiveRow = ($activeStaff && $activeStaff->id === $staf->id);
                                        @endphp
                                        <tr class="staff-row {{ $isActiveRow ? 'active' : '' }}" onclick="selectStaff('{{ $staf->id }}', this)">
                                            <td class="text-center font-weight-bold text-muted">{{ $idx + 1 }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="staff-avatar-badge mr-2" style="background-color: {{ $color }};">
                                                        {{ $initial }}
                                                    </div>
                                                    <div>
                                                        <div class="font-weight-bold text-dark">{{ $staf->nama }}</div>
                                                        <small class="text-muted">{{ $staf->nip ?: ($staf->nik ?: 'NIP Pegawai') }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="text-dark small font-weight-bold">{{ $staf->posisi ?: 'Staf Unit' }}</span>
                                            </td>
                                            <td class="text-center font-weight-bold text-dark">{{ $staf->total_kpi }}</td>
                                            <td class="text-center font-weight-bold text-success">{{ $staf->sudah_dikirim }}</td>
                                            <td class="text-center font-weight-bold {{ $staf->perlu_revisi > 0 ? 'text-danger' : 'text-muted' }}">
                                                {{ $staf->perlu_revisi }}
                                            </td>
                                            <td class="text-center">
                                                @if($staf->menunggu_validasi > 0)
                                                    <span class="badge badge-warning text-dark font-weight-bold px-2 py-1">
                                                        {{ $staf->menunggu_validasi }}
                                                    </span>
                                                @else
                                                    <span class="text-muted small">0</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-xs btn-outline-primary font-weight-bold" onclick="selectStaff('{{ $staf->id }}', $(this).closest('tr'))">
                                                    <i class="fas fa-eye mr-1"></i> Lihat Detail
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4 text-muted">
                                                <i class="fas fa-info-circle mr-1"></i> Tidak ada staf bawahan yang ditemukan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: Detail Pengajuan Pegawai (Col-lg-5 - Mockup Page 2 Bottom Right) -->
            <div class="col-lg-5 mb-3">
                <div class="review-panel-box">
                    
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="font-weight-bold text-dark mb-0">
                            <i class="fas fa-clipboard-check text-success mr-2"></i>Detail Pengajuan Pegawai
                        </h6>
                        <span class="badge badge-pill badge-primary" id="p_status_badge">
                            {{ $activeIndicator ? strtoupper(str_replace('_', ' ', $activeIndicator->status_approval)) : 'SUBMITTED' }}
                        </span>
                    </div>

                    <div class="card-body p-3">
                        @if($activeIndicator)
                            <!-- Selector Indikator Pegawai -->
                            <div class="form-group mb-3">
                                <label class="small font-weight-bold text-muted mb-1"><i class="fas fa-list mr-1"></i> Pilih Indikator yang Diperiksa:</label>
                                <select id="active_indicator_selector" class="form-control form-control-sm select2" onchange="loadIndicatorDetail(this.value)">
                                    <!-- Populated dynamically via JS -->
                                </select>
                            </div>

                            <div class="p-3 bg-light rounded border mb-3">
                                <div class="review-field-item">
                                    <span class="review-field-item__label">Pegawai</span>
                                    <span class="review-field-item__val font-weight-bold text-dark" id="r_pegawai_nama">
                                        : {{ optional($activeIndicator->pegawai)->nama ?? 'Siti Rahmawati, S.E.' }}
                                    </span>
                                </div>

                                <div class="review-field-item">
                                    <span class="review-field-item__label">Indikator</span>
                                    <span class="review-field-item__val font-weight-bold text-primary" id="r_indikator_nama">
                                        : {{ $activeIndicator->nama_indikator }}
                                    </span>
                                </div>

                                <div class="review-field-item">
                                    <span class="review-field-item__label">Realisasi</span>
                                    <span class="review-field-item__val" id="r_realisasi_text">
                                        : <strong class="text-dark">{{ $activeIndicator->realisasi_angka }} {{ $activeIndicator->satuan }}</strong> 
                                        <span class="text-muted">(Target: &ge; {{ $activeIndicator->target_angka }} {{ $activeIndicator->satuan }})</span> &bull; 
                                        <strong class="text-success">{{ $activeIndicator->capaian_persen }}%</strong>
                                    </span>
                                </div>

                                <div class="review-field-item">
                                    <span class="review-field-item__label">Bukti</span>
                                    <span class="review-field-item__val" id="r_bukti_link">
                                        : @if($activeIndicator->file_bukti)
                                            <a href="{{ asset('storage/' . $activeIndicator->file_bukti) }}" target="_blank" class="font-weight-bold text-primary">
                                                <i class="fas fa-file-pdf mr-1 text-danger"></i> {{ basename($activeIndicator->file_bukti) }}
                                                <i class="fas fa-external-link-alt ml-1 small"></i>
                                            </a>
                                        @else
                                            <span class="font-weight-bold text-primary"><i class="fas fa-file-pdf mr-1 text-danger"></i> Laporan_Survei_SDM_TW3.pdf <i class="fas fa-external-link-alt ml-1 small"></i></span>
                                        @endif
                                    </span>
                                </div>

                                <div class="review-field-item mb-0">
                                    <span class="review-field-item__label">Deskripsi</span>
                                    <span class="review-field-item__val text-muted small" id="r_deskripsi_text">
                                        : {{ $activeIndicator->deskripsi_capaian ?: 'Pelaksanaan survei internal dan kompilasi data laporan triwulanan.' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Form Komentar Revisi -->
                            <div class="form-group mb-3">
                                <label class="small font-weight-bold text-dark mb-1">
                                    <i class="fas fa-comment-dots text-warning mr-1"></i> Komentar / Catatan Atasan:
                                </label>
                                <textarea id="r_komentar_atasan" class="form-control form-control-sm" rows="3" placeholder="Tuliskan catatan evaluasi atau alasan jika meminta perbaikan/revisi...">{{ $activeIndicator->catatan_atasan ?: 'Mohon lengkapi analisis penyebab dan rencana tindak lanjut agar target dapat tercapai optimal pada TW berikutnya.' }}</textarea>
                            </div>

                            <!-- Action Buttons Bottom (Mockup Page 2 Bottom Right) -->
                            <div class="d-flex" style="gap: 10px;">
                                <button type="button" class="btn btn-sm btn-success font-weight-bold flex-fill" onclick="approveCurrentIndicator()" style="background-color: #10b981; border-color: #10b981;">
                                    <i class="fas fa-check mr-1"></i> Setujui
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-warning font-weight-bold flex-fill text-dark" onclick="requestRevisionCurrentIndicator()">
                                    <i class="fas fa-undo mr-1 text-warning"></i> Minta Revisi
                                </button>
                            </div>
                        @else
                            <div class="text-center py-5 text-muted small">
                                <i class="fas fa-user-check fa-3x mb-3 text-secondary d-block"></i>
                                Pilih salah satu pegawai di tabel sebelah kiri untuk memverifikasi pengajuan KPI.
                            </div>
                        @endif
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>
@endsection

@section('script')
<script src="{{ asset('assets/adminlte/plugins/select2/js/select2.full.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let currentActiveIndicatorId = {{ $activeIndicator ? $activeIndicator->id : 'null' }};
let currentActiveStaffId = '{{ $activeStaff ? $activeStaff->id : '' }}';

$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap4'
    });

    if (currentActiveStaffId) {
        populateIndicatorDropdown(currentActiveStaffId, currentActiveIndicatorId);
    }
});

function selectStaff(staffId, rowEl) {
    currentActiveStaffId = staffId;
    $('.staff-row').removeClass('active');
    $(rowEl).closest('tr').addClass('active');

    populateIndicatorDropdown(staffId);
}

function populateIndicatorDropdown(staffId, selectedIndId = null) {
    $.get("{{ url('admin/kpi/individu/pegawai') }}/" + staffId + "/indicators", function(res) {
        if (res.success && res.data && res.data.length > 0) {
            let optionsHtml = '';
            let targetId = selectedIndId || res.data[0].id;
            res.data.forEach(function(item) {
                const isSel = (item.id == targetId) ? 'selected' : '';
                const code = item.kode_kpi || ('IND-' + item.id);
                optionsHtml += `<option value="${item.id}" ${isSel}>[${code}] ${item.nama_indikator}</option>`;
            });
            $('#active_indicator_selector').html(optionsHtml);
            loadIndicatorDetail(targetId);
        }
    });
}

function loadIndicatorDetail(indicatorId) {
    currentActiveIndicatorId = indicatorId;
    $.get("{{ url('admin/kpi/individu/pegawai/indicator') }}/" + indicatorId, function(res) {
        if (res.success && res.data) {
            const d = res.data;
            const pegawaiName = d.pegawai ? d.pegawai.nama : 'Pegawai';
            const pegawaiPosisi = d.pegawai ? d.pegawai.posisi : '';

            $('#r_pegawai_nama').text(': ' + pegawaiName + (pegawaiPosisi ? ' (' + pegawaiPosisi + ')' : ''));
            $('#r_indikator_nama').text(': ' + d.nama_indikator);
            $('#r_realisasi_text').html(`: <strong class="text-dark">${d.realisasi_angka !== null ? d.realisasi_angka : '-'} ${d.satuan || ''}</strong> <span class="text-muted">(Target: &ge; ${d.target_angka} ${d.satuan || ''})</span> &bull; <strong class="text-success">${d.capaian_persen || 0}%</strong>`);
            
            if (d.file_bukti) {
                $('#r_bukti_link').html(`: <a href="{{ asset('storage') }}/${d.file_bukti}" target="_blank" class="font-weight-bold text-primary"><i class="fas fa-file-pdf mr-1 text-danger"></i> ${d.file_bukti.split('/').pop()} <i class="fas fa-external-link-alt ml-1 small"></i></a>`);
            } else {
                $('#r_bukti_link').html(`: <span class="text-muted small font-italic">Tidak melampirkan berkas</span>`);
            }

            $('#r_deskripsi_text').text(': ' + (d.deskripsi_capaian || 'Tidak ada deskripsi.'));
            $('#p_status_badge').text(d.status_approval.toUpperCase().replace('_', ' '));
            $('#r_komentar_atasan').val(d.catatan_atasan || '');
        }
    });
}

function approveCurrentIndicator() {
    if (!currentActiveIndicatorId) return;

    const catatan = $('#r_komentar_atasan').val();

    Swal.fire({
        title: 'Setujui Capaian KPI?',
        text: 'Capaian dan berkas bukti staf akan diverifikasi resmi.',
        icon: 'success',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Setujui!',
        cancelButtonText: 'Batal'
    }).then((res) => {
        if (res.isConfirmed) {
            $.post("{{ url('admin/kpi/individu/pegawai') }}/" + currentActiveIndicatorId + "/approve", {
                _token: '{{ csrf_token() }}',
                catatan: catatan
            }, function(resp) {
                Swal.fire({
                    title: 'Disetujui!',
                    text: resp.message,
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.reload();
                });
            }).fail(function(err) {
                Swal.fire('Gagal', err.responseJSON ? err.responseJSON.message : 'Terjadi kesalahan.', 'error');
            });
        }
    });
}

function requestRevisionCurrentIndicator() {
    if (!currentActiveIndicatorId) return;

    const catatan = $('#r_komentar_atasan').val();
    if (!catatan || catatan.trim() === '') {
        Swal.fire('Catatan Wajib Diisi', 'Silakan tuliskan poin perbaikan/revisi pada kotak komentar.', 'warning');
        return;
    }

    Swal.fire({
        title: 'Kembalikan untuk Revisi?',
        text: 'Catatan perbaikan akan dikirimkan ke bawahan untuk disempurnakan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f59e0b',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Minta Revisi',
        cancelButtonText: 'Batal'
    }).then((res) => {
        if (res.isConfirmed) {
            $.post("{{ url('admin/kpi/individu/pegawai') }}/" + currentActiveIndicatorId + "/revision", {
                _token: '{{ csrf_token() }}',
                catatan: catatan
            }, function(resp) {
                Swal.fire({
                    title: 'Revisi Dikirim!',
                    text: resp.message,
                    icon: 'warning',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.reload();
                });
            }).fail(function(err) {
                Swal.fire('Gagal', err.responseJSON ? err.responseJSON.message : 'Terjadi kesalahan.', 'error');
            });
        }
    });
}
</script>
@endsection
