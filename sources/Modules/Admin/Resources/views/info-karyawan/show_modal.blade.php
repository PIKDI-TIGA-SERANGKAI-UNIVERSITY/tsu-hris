<style>
    #info-tabs .nav-link {
        color: #64748b !important;
        border: none !important;
        border-bottom: 3px solid transparent !important;
        padding: 0.75rem 1.25rem !important;
        font-size: 0.88rem !important;
        font-weight: 600 !important;
        background: transparent !important;
        transition: all 0.2s ease !important;
        border-radius: 0 !important;
    }
    #info-tabs .nav-link:hover {
        color: var(--tsu-primary, #094b54) !important;
    }
    #info-tabs .nav-link.active {
        color: var(--tsu-primary-dark, #094b54) !important;
        border-bottom: 3px solid var(--tsu-primary, #094b54) !important;
        font-weight: 700 !important;
        background: transparent !important;
    }
</style>

{{-- 1. HEADER --}}
<div class="modal-header d-flex align-items-center justify-content-between" style="padding: 1rem 1.35rem; background: #ffffff !important; border-top: 4px solid var(--tsu-primary, #094b54) !important; border-bottom: 2px solid var(--tsu-primary-light, #cce6e9) !important;">
    <div class="d-flex align-items-center" style="gap: .85rem;">
        <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(9, 75, 84, 0.08); color: var(--tsu-primary, #094b54); display: flex; align-items: center; justify-content: center; font-size: 1.25rem; flex-shrink: 0; border: 1px solid rgba(9, 75, 84, 0.15);">
            <i class="fas fa-id-card"></i>
        </div>
        <div>
            <h5 class="modal-title font-weight-bold mb-1" style="color: var(--tsu-primary-dark, #094b54) !important; font-size: 1.1rem; line-height: 1.25;">
                {{ $karyawan->gelar_depan ? $karyawan->gelar_depan . ' ' : '' }}{{ $karyawan->nama }}{{ $karyawan->gelar_belakang ? ', ' . $karyawan->gelar_belakang : '' }}
            </h5>
            <div class="d-flex align-items-center flex-wrap" style="gap: .45rem; font-size: .82rem; color: #475569;">
                <span style="display: inline-flex; align-items: center; gap: .25rem;">
                    <i class="fas fa-id-badge" style="color: var(--tsu-primary, #094b54);"></i>
                    NIK: <strong style="color: #0f172a;">{{ $karyawan->nik ?? '-' }}</strong>
                </span>
                <span class="text-muted">&bull;</span>
                <span class="badge {{ $karyawan->tipe_karyawan == 'Dosen' ? 'badge-primary' : 'badge-warning text-dark' }} font-weight-bold px-2 py-1" style="font-size: .74rem; border-radius: 4px;">
                    {{ strtoupper($karyawan->tipe_karyawan ?? 'Pegawai') }}
                </span>
                @if($karyawan->unit)
                    <span class="text-muted">&bull;</span>
                    <span style="color: #334155; font-weight: 600;">
                        <i class="fas fa-building mr-1" style="color: var(--tsu-primary, #094b54);"></i>
                        {{ $karyawan->unit->nama_unit }}
                    </span>
                @endif
            </div>
        </div>
    </div>
    <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close" style="opacity: .7; font-size: 1.6rem; padding: 0.5rem 0.8rem; margin: -0.5rem -0.5rem -0.5rem auto; transition: opacity .2s ease;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='.7'">
        <span aria-hidden="true">&times;</span>
    </button>
</div>

{{-- 2. BODY --}}
<div class="modal-body p-0">
    <div class="card card-info card-outline card-outline-tabs border-0 shadow-none mb-0">
        {{-- TABS NAVIGATION --}}
        <div class="card-header p-0 border-bottom-0 px-4 pt-2" style="background: #fafbfc; border-bottom: 2px solid #e2e8f0 !important;">
            <ul class="nav nav-tabs" id="info-tabs" role="tablist" style="border-bottom: none;">
                @php
                    $tabIcons = [
                        'tab_profil'      => 'fas fa-university',
                        'tab_pendidikan'  => 'fas fa-graduation-cap',
                        'tab_kepangkatan' => 'fas fa-award',
                    ];
                @endphp

                @foreach($formConfig as $tabKey => $tab)
                    <li class="nav-item">
                        <a class="nav-link {{ $loop->first ? 'active' : '' }}"
                           id="link-{{ $tabKey }}"
                           data-toggle="pill"
                           href="#info-{{ $tabKey }}"
                           role="tab">
                            <i class="{{ $tabIcons[$tabKey] ?? 'fas fa-info-circle' }} mr-1"></i>
                            {{ $tab['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="card-body p-4 bg-white" style="min-height: 380px;">
            <div class="tab-content">
                {{-- LOOPING TABS --}}
                @foreach($formConfig as $tabKey => $tab)
                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="info-{{ $tabKey }}" role="tabpanel">
                        <div class="row">

                            {{-- TAB KEPANGKATAN (JABATAN STRUKTURAL, FUNGSIONAL & PANGKAT) --}}
                            @if($tabKey === 'tab_kepangkatan')
                                {{-- Jabatan Struktural Aktif --}}
                                <div class="col-md-12 mb-4">
                                    <div class="border rounded p-3" style="background: #f8fafc; border-color: #e2e8f0 !important;">
                                        <div class="d-flex align-items-center mb-3">
                                            <div style="width: 32px; height: 32px; border-radius: 6px; background: #094b54; color: #fff; display: flex; align-items: center; justify-content: center; font-size: .85rem;" class="mr-2">
                                                <i class="fas fa-sitemap"></i>
                                            </div>
                                            <div>
                                                <h6 class="font-weight-bold text-dark mb-0" style="font-size: .92rem;">Jabatan Struktural Aktif</h6>
                                                <small class="text-muted">Jabatan pimpinan / struktural organisasi yang sedang diemban</small>
                                            </div>
                                        </div>

                                        @if($karyawan->jabatanStrukturals->isEmpty())
                                            <div class="p-3 bg-white rounded border text-muted font-italic text-center" style="font-size: .85rem;">
                                                <i class="fas fa-info-circle mr-1"></i> Tidak memiliki jabatan struktural aktif saat ini.
                                            </div>
                                        @else
                                            <div class="row">
                                                @foreach($karyawan->jabatanStrukturals as $js)
                                                    @php
                                                        $namaStr = $js->masterStruktural ? $js->masterStruktural->nama_jabatan : 'Unknown';
                                                        $unitStr = $js->unit ? $js->unit->nama_unit : ($karyawan->unit ? $karyawan->unit->nama_unit : '-');
                                                    @endphp
                                                    <div class="col-md-6 mb-2">
                                                        <div class="p-3 bg-white rounded border shadow-sm h-100">
                                                            <div class="font-weight-bold" style="color: #094b54; font-size: .95rem;">
                                                                {{ $namaStr }}
                                                            </div>
                                                            <div class="text-muted small mt-1">
                                                                <i class="fas fa-building mr-1 text-secondary"></i> {{ $unitStr }}
                                                            </div>
                                                            <div class="text-muted small mt-1">
                                                                <i class="far fa-calendar-alt mr-1 text-info"></i>
                                                                Periode: {{ \Carbon\Carbon::parse($js->tgl_mulai)->translatedFormat('d M Y') }} s/d {{ $js->tgl_akhir ? \Carbon\Carbon::parse($js->tgl_akhir)->translatedFormat('d M Y') : 'Sekarang' }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Jabatan Fungsional Aktif --}}
                                <div class="col-md-12 mb-4">
                                    <div class="border rounded p-3" style="background: #f8fafc; border-color: #e2e8f0 !important;">
                                        <div class="d-flex align-items-center mb-3">
                                            <div style="width: 32px; height: 32px; border-radius: 6px; background: #0284c7; color: #fff; display: flex; align-items: center; justify-content: center; font-size: .85rem;" class="mr-2">
                                                <i class="fas fa-medal"></i>
                                            </div>
                                            <div>
                                                <h6 class="font-weight-bold text-dark mb-0" style="font-size: .92rem;">Jabatan Fungsional &amp; Kepangkatan</h6>
                                                <small class="text-muted">Jenjang jabatan fungsional akademik / profesi serta golongan ruang</small>
                                            </div>
                                        </div>

                                        @if($karyawan->jabatanFungsionals->isEmpty())
                                            <div class="p-3 bg-white rounded border text-muted font-italic text-center" style="font-size: .85rem;">
                                                <i class="fas fa-info-circle mr-1"></i> Tidak memiliki jabatan fungsional aktif saat ini.
                                            </div>
                                        @else
                                            <div class="row">
                                                @foreach($karyawan->jabatanFungsionals as $jf)
                                                    @php
                                                        $namaFung = $jf->masterFungsional ? $jf->masterFungsional->nama_jabatan : 'Unknown';
                                                        $namaPangkat = $jf->pangkatGolongan ? $jf->pangkatGolongan->nama_pangkat_golongan : 'Tanpa Pangkat';
                                                    @endphp
                                                    <div class="col-md-6 mb-2">
                                                        <div class="p-3 bg-white rounded border shadow-sm h-100">
                                                            <div class="font-weight-bold text-info" style="font-size: .95rem;">
                                                                {{ $namaFung }}
                                                            </div>
                                                            <div class="text-success small mt-1 font-weight-bold">
                                                                <i class="fas fa-layer-group mr-1"></i> {{ $namaPangkat }}
                                                            </div>
                                                            <div class="text-muted small mt-1">
                                                                <i class="far fa-calendar-alt mr-1 text-info"></i>
                                                                Periode: {{ \Carbon\Carbon::parse($jf->tgl_mulai)->translatedFormat('d M Y') }} s/d {{ $jf->tgl_akhir ? \Carbon\Carbon::parse($jf->tgl_akhir)->translatedFormat('d M Y') : 'Sekarang' }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Pangkat / Golongan Utama --}}
                                @if($karyawan->pangkatGolongan)
                                    <div class="col-md-12">
                                        <div class="p-3 rounded border bg-light d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-shield-alt text-success mr-2 fa-lg"></i>
                                                <div>
                                                    <span class="text-muted small d-block">Pangkat / Golongan Master Terdaftar:</span>
                                                    <strong class="text-success">{{ $karyawan->pangkatGolongan->nama_pangkat_golongan }}</strong>
                                                </div>
                                            </div>
                                            <span class="badge badge-success px-3 py-2">Terverifikasi</span>
                                        </div>
                                    </div>
                                @endif

                            {{-- TAB PROFIL & TAB PENDIDIKAN --}}
                            @else
                                @foreach($tab['fields'] as $field)
                                    @php
                                        // Abaikan pin_absensi karena bersifat privat
                                        if ($field['name'] === 'pin_absensi') {
                                            continue;
                                        }

                                        $value = $karyawan->{$field['name']};

                                        if ($value instanceof \DateTimeInterface) {
                                            $value = \Carbon\Carbon::parse($value)->translatedFormat('d F Y');
                                        }

                                        if ($field['name'] === 'unit_id' && $karyawan->unit) {
                                            $value = $karyawan->unit->nama_unit;
                                        }

                                        if ($field['name'] === 'status_karyawan_id' && $karyawan->statusKaryawan) {
                                            $value = $karyawan->statusKaryawan->nama_status;
                                        }

                                        if ($field['name'] === 'pangkat_golongan_id' && $karyawan->pangkatGolongan) {
                                            $value = $karyawan->pangkatGolongan->nama_pangkat_golongan;
                                        }

                                        $isEmpty = is_null($value) || $value === '' || $value === '-';
                                    @endphp

                                    <div class="col-md-{{ $field['col_size'] ?? 6 }} mb-3">
                                        <div class="p-2 rounded h-100" style="background: #f8fafc; border: 1px solid #eef2f6;">
                                            <div class="text-muted small font-weight-bold text-uppercase mb-1" style="font-size: .72rem; letter-spacing: .03em;">
                                                {{ $field['label'] }}
                                            </div>
                                            <div class="font-weight-600 text-dark" style="font-size: .88rem; line-height: 1.35;">
                                                @if($isEmpty)
                                                    <span class="text-muted font-italic font-weight-normal" style="font-size: .8rem;">- Belum diatur -</span>
                                                @elseif($field['name'] === 'tipe_karyawan')
                                                    <span class="badge {{ $value == 'Dosen' ? 'badge-primary' : 'badge-warning text-dark' }} px-2 py-1">
                                                        {{ $value }}
                                                    </span>
                                                @elseif($field['name'] === 'pendidikan_terakhir')
                                                    <span class="badge badge-info px-2 py-1">
                                                        <i class="fas fa-graduation-cap mr-1"></i> {{ $value }}
                                                    </span>
                                                @else
                                                    {{ $value }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif

                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- 3. FOOTER --}}
<div class="modal-footer bg-light px-4 py-3" style="border-top: 1px solid #dee2e6;">
    <button type="button" class="btn btn-secondary font-weight-bold mr-auto shadow-sm" data-dismiss="modal">
        <i class="fas fa-times mr-1"></i> Tutup
    </button>

    <button type="button" class="btn btn-outline-info font-weight-bold d-none shadow-sm" id="btn-info-prev">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </button>

    <button type="button" class="btn btn-info font-weight-bold shadow-sm" id="btn-info-next" style="background-color: var(--tsu-primary, #094b54); border-color: var(--tsu-primary, #094b54);">
        Lanjut <i class="fas fa-arrow-right ml-1"></i>
    </button>
</div>

{{-- 4. SCRIPT LOGIC TAB WIZARD --}}
<script>
    $(document).ready(function() {
        function updateWizardButtons() {
            var $tabs = $('#info-tabs .nav-link');
            var activeIdx = $tabs.index($tabs.filter('.active'));
            var total = $tabs.length;

            if (activeIdx <= 0) {
                $('#btn-info-prev').addClass('d-none');
            } else {
                $('#btn-info-prev').removeClass('d-none');
            }

            if (activeIdx >= total - 1) {
                $('#btn-info-next').addClass('d-none');
            } else {
                $('#btn-info-next').removeClass('d-none');
            }
        }

        // Action Klik Tombol Lanjut
        $(document).off('click', '#btn-info-next').on('click', '#btn-info-next', function(e) {
            e.preventDefault();
            var $tabs = $('#info-tabs .nav-link');
            var activeIdx = $tabs.index($tabs.filter('.active'));

            if (activeIdx < $tabs.length - 1) {
                $tabs.eq(activeIdx + 1).tab('show');
            }
        });

        // Action Klik Tombol Kembali
        $(document).off('click', '#btn-info-prev').on('click', '#btn-info-prev', function(e) {
            e.preventDefault();
            var $tabs = $('#info-tabs .nav-link');
            var activeIdx = $tabs.index($tabs.filter('.active'));

            if (activeIdx > 0) {
                $tabs.eq(activeIdx - 1).tab('show');
            }
        });

        // Event saat tab berpindah
        $('#info-tabs a[data-toggle="pill"]').on('shown.bs.tab', function(e) {
            updateWizardButtons();
        });

        updateWizardButtons();
    });
</script>
