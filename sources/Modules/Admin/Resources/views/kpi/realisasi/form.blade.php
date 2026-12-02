@extends('system::template.admin.header')

@section('title', $title ?? 'Input Detail KPI')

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

        .kpi-form-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid var(--tsu-border);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
            margin-bottom: 1.25rem;
            overflow: hidden;
        }

        .kpi-form-card__header {
            padding: 0.9rem 1.25rem;
            background: #ffffff;
            border-bottom: 1px solid var(--tsu-border);
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--tsu-text-main);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .kpi-form-card__body {
            padding: 1.25rem;
        }

        .form-label-custom {
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 0.35rem;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .score-preview-box {
            background: #f8fafc;
            border: 1px solid var(--tsu-border);
            border-radius: 10px;
            padding: 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .score-pill-card {
            border-radius: 8px;
            padding: 0.65rem 1rem;
            text-align: center;
            flex: 1;
        }

        .score-pill-card--capaian {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .score-pill-card--skor {
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
        }

        .dropzone-box {
            border: 2px dashed #cbd5e1;
            border-radius: 10px;
            padding: 1.5rem 1rem;
            text-align: center;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.2s;
        }

        .dropzone-box:hover {
            border-color: var(--tsu-primary);
            background: #f0fdfa;
        }

        .guide-box {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid var(--tsu-border);
            padding: 1.25rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        }

        .guide-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 1rem;
        }

        .guide-icon {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #ecfdf5;
            color: #059669;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.72rem;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .bottom-action-bar {
            background: #ffffff;
            border-top: 1px solid var(--tsu-border);
            padding: 1rem 1.5rem;
            position: sticky;
            bottom: 0;
            z-index: 10;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 -4px 12px rgba(0,0,0,0.05);
            border-radius: 0 0 12px 12px;
        }
    </style>
@endsection

@section('content')
<form action="{{ $isEdit ? route('admin.kpi.realisasi.update', $kpi->id) : route('admin.kpi.realisasi.store') }}" 
      method="POST" 
      enctype="multipart/form-data" 
      id="kpiDetailForm">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif
    <input type="hidden" name="quarter" value="{{ $quarter }}">
    <input type="hidden" name="periode_id" value="{{ $currentPeriode ? $currentPeriode->id : optional($periodes->first())->id }}">
    <input type="hidden" name="level_kpi" value="{{ $kpi->level_kpi ?? 'unit' }}">
    <input type="hidden" name="action_type" id="form_action_type" value="draft">

    <!-- Header Section with Back Arrow (Mockup Image 6) -->
    <div class="content-header p-0 mb-3">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <a href="{{ route('admin.kpi.realisasi.index', ['quarter' => $quarter]) }}" 
                   class="btn btn-light border mr-3" 
                   style="width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-arrow-left text-dark"></i>
                </a>
                <div>
                    <h1 class="m-0 font-weight-bold" style="color: var(--tsu-primary); font-size: 1.45rem;">
                        {{ $isEdit ? ($kpi->level_kpi === 'rektor' ? 'Input KPI Rektor ' : 'Input KPI Unit ') . (optional($currentPeriode)->tahun ?? '2027') : 'Input KPI Baru ' . (optional($currentPeriode)->tahun ?? '2027') }}
                    </h1>
                    <small class="text-muted">Lengkapi detail indikator, target, bobot, evidence, dan cascading unit</small>
                </div>
            </div>
        </div>
    </div>

    <section class="content pb-4">
        <div class="container-fluid">
            <div class="row">

                <!-- ========================================================= -->
                <!-- KOLOM KIRI (Informasi Umum, Definisi & Formula, Realisasi) -->
                <!-- ========================================================= -->
                <div class="col-lg-5 col-md-12">

                    <!-- 1. Informasi Umum -->
                    <div class="kpi-form-card">
                        <div class="kpi-form-card__header">
                            <i class="fas fa-file-alt text-primary"></i> Informasi Umum
                        </div>
                        <div class="kpi-form-card__body">
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label-custom">Kode KPI <i class="fas fa-info-circle text-muted" title="Kode unik indikator"></i></label>
                                    <input type="text" name="kode_kpi" class="form-control form-control-sm font-weight-bold" 
                                           value="{{ optional($kpi->masterIndikator)->kode_indikator ?? 'RKT-' . (optional($currentPeriode)->tahun ?? '2027') . '-01' }}" 
                                           placeholder="Contoh: RKT-2027-01">
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label-custom">Perspektif BSC <span class="text-danger">*</span></label>
                                    <select name="perspektif_id" class="form-control form-control-sm select2" required>
                                        @foreach($perspektifs as $p)
                                            <option value="{{ $p->id }}" {{ (optional($kpi->masterIndikator)->perspektif_id == $p->id) ? 'selected' : '' }}>
                                                {{ $p->nama_perspektif }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label-custom">Sasaran Strategis <span class="text-danger">*</span></label>
                                    <textarea name="sasaran_strategis" class="form-control form-control-sm" rows="2" required 
                                              placeholder="Meningkatnya kepuasan pemangku kepentingan / reputasi institusi...">{{ $kpi->sasaran_strategis ?? 'Meningkatnya kepuasan pemangku kepentingan' }}</textarea>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label-custom">Indikator KPI <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_indikator" class="form-control form-control-sm font-weight-bold" 
                                           value="{{ optional($kpi->masterIndikator)->nama_indikator ?? '' }}" 
                                           placeholder="Tingkat kepuasan mahasiswa terhadap layanan akademik" required>
                                </div>
                                <div class="col-4 mb-2">
                                    <label class="form-label-custom">Jenis KPI</label>
                                    <select name="jenis_kpi" class="form-control form-control-sm">
                                        <option value="Outcome" selected>Outcome (Hasil)</option>
                                        <option value="Output">Output (Keluaran)</option>
                                        <option value="Impact">Impact (Dampak)</option>
                                    </select>
                                </div>
                                <div class="col-4 mb-2">
                                    <label class="form-label-custom">Tahun</label>
                                    <input type="text" class="form-control form-control-sm bg-light" value="{{ optional($currentPeriode)->tahun ?? '2027' }}" readonly>
                                </div>
                                <div class="col-4 mb-2">
                                    <label class="form-label-custom">Status</label>
                                    <span class="badge badge-success px-2 py-2 d-block text-center" style="border-radius: 6px;">
                                        <i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i> Aktif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Definisi & Formula -->
                    <div class="kpi-form-card">
                        <div class="kpi-form-card__header">
                            <i class="fas fa-subscript text-info"></i> Definisi & Formula
                        </div>
                        <div class="kpi-form-card__body">
                            <div class="form-group mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label-custom mb-0">Definisi Operasional</label>
                                    <small class="text-muted" id="charCountDef">0 / 500</small>
                                </div>
                                <textarea name="definisi_operasional" id="defOperasional" class="form-control form-control-sm" rows="3" 
                                          placeholder="Jelaskan ruang lingkup, objek, metode, dan batasan pengukuran indikator...">{{ optional($kpi->masterIndikator)->deskripsi ?? 'Persentase tingkat kepuasan mahasiswa terhadap layanan akademik, berdasarkan hasil survei kepuasan mahasiswa pada tahun berjalan.' }}</textarea>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label-custom">Rumus Perhitungan</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="formula_pengukuran" class="form-control" 
                                           value="{{ $kpi->formula_pengukuran ?? optional($kpi->masterIndikator)->formula_penghitungan ?? '(Jumlah responden puas / Total responden) * 100%' }}" 
                                           placeholder="(Realisasi / Target) * 100%">
                                    <div class="input-group-append">
                                        <span class="input-group-text font-italic font-weight-bold" style="color: var(--tsu-primary);">fx</span>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-4 mb-3">
                                    <label class="form-label-custom">Satuan <span class="text-danger">*</span></label>
                                    <select name="satuan" id="form_satuan" class="form-control form-control-sm" required>
                                        <option value="%" {{ ($kpi->satuan === '%' || !$kpi->satuan) ? 'selected' : '' }}>% (Persen)</option>
                                        <option value="Skor" {{ $kpi->satuan === 'Skor' ? 'selected' : '' }}>Skor</option>
                                        <option value="Dokumen" {{ $kpi->satuan === 'Dokumen' ? 'selected' : '' }}>Dokumen</option>
                                        <option value="Orang" {{ $kpi->satuan === 'Orang' ? 'selected' : '' }}>Orang</option>
                                        <option value="Hari" {{ $kpi->satuan === 'Hari' ? 'selected' : '' }}>Hari</option>
                                        <option value="Rupiah" {{ $kpi->satuan === 'Rupiah' ? 'selected' : '' }}>Rupiah</option>
                                    </select>
                                </div>
                                <div class="col-4 mb-3">
                                    <label class="form-label-custom">Baseline</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="any" name="baseline" class="form-control" value="88">
                                        <div class="input-group-append"><span class="input-group-text">%</span></div>
                                    </div>
                                </div>
                                <div class="col-4 mb-3">
                                    <label class="form-label-custom">Target {{ optional($currentPeriode)->tahun ?? '2027' }} <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="any" name="target_angka" id="form_target_angka" class="form-control font-weight-bold" 
                                               value="{{ $kpi->target_angka ?? 95 }}" oninput="calcFormScore()" required>
                                        <div class="input-group-append"><span class="input-group-text">%</span></div>
                                    </div>
                                </div>
                                <div class="col-6 mb-2">
                                    <label class="form-label-custom">Sumber Target</label>
                                    <select name="sumber_target" class="form-control form-control-sm">
                                        <option value="Renstra Universitas TSU 2025-2029" selected>Renstra Universitas TSU 2025-2029</option>
                                        <option value="IKU Rektor">IKU Rektor</option>
                                        <option value="Perjanjian Kinerja Unit">Perjanjian Kinerja Unit</option>
                                    </select>
                                </div>
                                <div class="col-6 mb-2">
                                    <label class="form-label-custom">Frekuensi Monitoring</label>
                                    <select name="frekuensi_monitoring" class="form-control form-control-sm">
                                        <option value="Triwulanan" selected>Triwulanan</option>
                                        <option value="Semesteran">Semesteran</option>
                                        <option value="Tahunan">Tahunan</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Realisasi & Penilaian (Mockup Image 6) -->
                    <div class="kpi-form-card">
                        <div class="kpi-form-card__header">
                            <i class="fas fa-chart-line text-success"></i> Realisasi & Penilaian ({{ strtoupper($quarter) }})
                        </div>
                        <div class="kpi-form-card__body">
                            <div class="row align-items-center mb-3">
                                <div class="col-4">
                                    <label class="form-label-custom">Realisasi ({{ strtoupper($quarter) }})</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="any" name="realisasi_angka" id="form_realisasi_angka" 
                                               class="form-control font-weight-bold text-primary" 
                                               value="{{ ($quarter === 'all' ? $kpi->realisasi_angka : ($kpi->{'realisasi_'.$quarter} ?? $kpi->realisasi_angka)) ?? 92 }}" 
                                               placeholder="0" oninput="calcFormScore()">
                                        <div class="input-group-append"><span class="input-group-text">%</span></div>
                                    </div>
                                </div>
                                <div class="col-1 text-center pt-3">
                                    <i class="fas fa-arrow-right text-muted"></i>
                                </div>
                                <div class="col-3 text-center">
                                    <small class="text-muted d-block font-weight-bold mb-1">Persentase Capaian</small>
                                    <div class="score-pill-card score-pill-card--capaian">
                                        <div class="font-weight-bold" id="cardCapaian" style="font-size: 1.15rem;">96.84%</div>
                                        <small class="text-muted" id="formulaCapaianText">(92 &divide; 95) &times; 100%</small>
                                    </div>
                                </div>
                                <div class="col-4 text-center">
                                    <small class="text-muted d-block font-weight-bold mb-1">Preview Skor (Auto)</small>
                                    <div class="score-pill-card score-pill-card--skor">
                                        <div class="font-weight-bold" id="cardSkor" style="font-size: 1.15rem;">
                                            <i class="fas fa-medal mr-1 text-warning"></i> 14.53
                                        </div>
                                        <small class="text-muted">(Bobot <span id="bobotText">{{ $kpi->bobot ?? 15 }}</span>%)</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Toggle Target Terkunci (Mockup Image 6) -->
                    <div class="card p-3 border shadow-sm mb-4" style="border-radius: 10px; background: #ffffff;">
                        <div class="d-flex align-items-center">
                            <div class="custom-control custom-switch mr-3">
                                <input type="checkbox" class="custom-control-input" id="switchTerkunci" name="target_terkunci" value="1" {{ $kpi->target_terkunci ? 'checked' : '' }}>
                                <label class="custom-control-label" for="switchTerkunci"></label>
                            </div>
                            <div>
                                <strong class="text-dark d-block"><i class="fas fa-lock text-muted mr-1"></i> Target Terkunci</strong>
                                <small class="text-muted" style="line-height: 1.3; display: block;">
                                    Aktifkan untuk mengunci target (baseline, target, bobot, dan definisi) setelah disahkan. Perubahan hanya dapat dilakukan melalui persetujuan Biro Perencanaan.
                                </small>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ========================================================= -->
                <!-- KOLOM TENGAH (Bobot & Kepemilikan, Evidence & Validasi)   -->
                <!-- ========================================================= -->
                <div class="col-lg-4 col-md-12">

                    <!-- 1. Bobot & Kepemilikan -->
                    <div class="kpi-form-card">
                        <div class="kpi-form-card__header">
                            <i class="fas fa-users text-primary"></i> Bobot & Kepemilikan
                        </div>
                        <div class="kpi-form-card__body">
                            <div class="form-group mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label-custom mb-0">Bobot (%) <span class="text-danger">*</span></label>
                                    <span class="badge badge-light border text-info px-2 py-0" style="font-size: 0.72rem;">
                                        Total bobot seluruh KPI harus = 100%
                                    </span>
                                </div>
                                <div class="input-group input-group-sm">
                                    <input type="number" step="any" min="1" max="100" name="bobot" id="form_bobot" 
                                           class="form-control font-weight-bold" 
                                           value="{{ $kpi->bobot ?? 15 }}" oninput="calcFormScore()" required>
                                    <div class="input-group-append"><span class="input-group-text">%</span></div>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label-custom">PIC Utama <span class="text-danger">*</span></label>
                                <select name="pic_utama" class="form-control form-control-sm select2">
                                    <option value="Wakil Rektor Bidang Akademik (WR 1)" selected>Wakil Rektor Bidang Akademik (WR 1)</option>
                                    <option value="Wakil Rektor Bidang Keuangan & SDM (WR 2)">Wakil Rektor Bidang Keuangan & SDM (WR 2)</option>
                                    <option value="Wakil Rektor Bidang Kemahasiswaan & Alumni (WR 3)">Wakil Rektor Bidang Kemahasiswaan & Alumni (WR 3)</option>
                                    <option value="Dekan Fakultas Teknik">Dekan Fakultas Teknik</option>
                                    <option value="Kepala BAAK">Kepala BAAK</option>
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label-custom">Unit Terkait (Multi-select)</label>
                                <input type="text" name="unit_terkait" class="form-control form-control-sm" 
                                       value="{{ $kpi->unit_terkait ?? 'Biro Akademik, Fakultas, UPT Layanan Akademik' }}" 
                                       placeholder="Pisahkan dengan koma...">
                            </div>

                            <div class="form-group mb-0">
                                <label class="form-label-custom">Cascading ke Unit (Turunan / Implementasi)</label>
                                <div class="border rounded p-2" style="background: #fafafa; max-height: 160px; overflow-y: auto;">
                                    <div class="custom-control custom-checkbox mb-2">
                                        <input type="checkbox" class="custom-control-input" id="cascWR1" checked>
                                        <label class="custom-control-label small font-weight-bold text-dark" for="cascWR1">WR 1 (Akademik)</label>
                                    </div>
                                    <div class="custom-control custom-checkbox mb-2">
                                        <input type="checkbox" class="custom-control-input" id="cascWR2" checked>
                                        <label class="custom-control-label small font-weight-bold text-dark" for="cascWR2">WR 2 (Keuangan & SDM)</label>
                                    </div>
                                    <div class="custom-control custom-checkbox mb-2">
                                        <input type="checkbox" class="custom-control-input" id="cascWR3" checked>
                                        <label class="custom-control-label small font-weight-bold text-dark" for="cascWR3">WR 3 (Kemahasiswaan & Alumni)</label>
                                    </div>
                                    <div class="custom-control custom-checkbox mb-2">
                                        <input type="checkbox" class="custom-control-input" id="cascSekretaris">
                                        <label class="custom-control-label small text-muted" for="cascSekretaris">Sekretaris Universitas</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="cascSPI">
                                        <label class="custom-control-label small text-muted" for="cascSPI">SPI (Satuan Pengawas Internal)</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Evidence & Validasi -->
                    <div class="kpi-form-card">
                        <div class="kpi-form-card__header">
                            <i class="fas fa-paperclip text-info"></i> Evidence & Validasi
                        </div>
                        <div class="kpi-form-card__body">
                            <label class="form-label-custom">Daftar Bukti (Evidence) <span class="text-danger">*</span></label>
                            
                            <!-- Dropzone Upload Area -->
                            <div class="dropzone-box mb-3" onclick="document.getElementById('fileUploadInput').click();">
                                <i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                                <div class="font-weight-bold text-dark small">Unggah bukti pendukung di sini</div>
                                <div class="text-muted" style="font-size: 0.72rem;">Seret & lepas file atau klik untuk memilih</div>
                                <div class="text-muted mt-1" style="font-size: 0.68rem;">Format: PDF, DOCX, XLSX, JPG, PNG | Maks. 10 MB per file</div>
                                <input type="file" name="file_bukti" id="fileUploadInput" class="d-none" onchange="handleFileChange(this)">
                            </div>

                            <!-- List File yang Sudah Diunggah (Mockup Image 6) -->
                            <div class="list-group list-group-flush mb-3" id="fileUploadedList">
                                @if($kpi->file_bukti)
                                    <div class="list-group-item px-2 py-2 border rounded mb-2 d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-file-pdf fa-lg text-danger mr-2"></i>
                                            <div>
                                                <div class="font-weight-bold text-dark small text-truncate" style="max-width: 170px;">
                                                    {{ basename($kpi->file_bukti) }}
                                                </div>
                                                <small class="text-muted">Diunggah pada data indikator</small>
                                            </div>
                                        </div>
                                        <div>
                                            <a href="{{ asset('storage/' . $kpi->file_bukti) }}" target="_blank" class="btn btn-xs btn-light border text-primary" title="Lihat">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ asset('storage/' . $kpi->file_bukti) }}" download class="btn btn-xs btn-light border text-success" title="Unduh">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    <div class="list-group-item px-2 py-2 border rounded mb-2 d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-file-pdf fa-lg text-danger mr-2"></i>
                                            <div>
                                                <div class="font-weight-bold text-dark small">Laporan_Survei_Kepuasan_2027.pdf</div>
                                                <small class="text-muted">2.8 MB &bull; Diunggah: 24 Jan 2027</small>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="badge badge-light border text-primary px-2 py-1"><i class="fas fa-eye"></i></span>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label-custom">Sumber Data</label>
                                <select name="sumber_data" class="form-control form-control-sm select2">
                                    <option value="Hasil Survei Kepuasan Mahasiswa (IKM)" selected>Hasil Survei Kepuasan Mahasiswa (IKM)</option>
                                    <option value="Sistem Informasi Akademik (SIAKAD)">Sistem Informasi Akademik (SIAKAD)</option>
                                    <option value="Laporan Keuangan Audit">Laporan Keuangan Audit</option>
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label-custom">Verifikator</label>
                                <select name="verifikator" class="form-control form-control-sm select2">
                                    <option value="Biro Perencanaan" selected>Biro Perencanaan / LPM</option>
                                    <option value="Biro SDM & Keuangan">Biro SDM & Keuangan</option>
                                    <option value="Wakil Rektor 1">Wakil Rektor 1</option>
                                </select>
                            </div>

                            <div class="form-group mb-0">
                                <label class="form-label-custom">Catatan Validasi</label>
                                <textarea name="catatan_validasi" class="form-control form-control-sm" rows="2" placeholder="Catatan verifikasi dokumen...">{{ $kpi->catatan_validasi ?? 'Bukti sesuai dan dapat diverifikasi.' }}</textarea>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ========================================================= -->
                <!-- KOLOM KANAN (Panduan Input Sempurna - Mockup Image 6)      -->
                <!-- ========================================================= -->
                <div class="col-lg-3 col-md-12">
                    <div class="guide-box">
                        <h6 class="font-weight-bold text-dark mb-3" style="font-size: 0.95rem; display: flex; align-items: center; gap: 6px;">
                            <i class="fas fa-lightbulb text-warning"></i> Panduan Input Sempurna
                        </h6>

                        <div class="guide-item">
                            <div class="guide-icon"><i class="fas fa-check"></i></div>
                            <div>
                                <strong class="small text-dark d-block">Target harus SMART</strong>
                                <small class="text-muted" style="line-height: 1.35; display: block;">Spesifik, Measurable, Achievable, Relevant, dan Time-bound (berbatas waktu).</small>
                            </div>
                        </div>

                        <div class="guide-item">
                            <div class="guide-icon"><i class="fas fa-check"></i></div>
                            <div>
                                <strong class="small text-dark d-block">Gunakan definisi operasional yang jelas</strong>
                                <small class="text-muted" style="line-height: 1.35; display: block;">Jelaskan ruang lingkup, objek, metode, dan batasan pengukuran indikator.</small>
                            </div>
                        </div>

                        <div class="guide-item">
                            <div class="guide-icon"><i class="fas fa-check"></i></div>
                            <div>
                                <strong class="small text-dark d-block">Hindari duplikasi indikator</strong>
                                <small class="text-muted" style="line-height: 1.35; display: block;">Pastikan indikator unik dan tidak tumpang tindih dengan KPI lain pada level yang sama.</small>
                            </div>
                        </div>

                        <div class="guide-item">
                            <div class="guide-icon"><i class="fas fa-check"></i></div>
                            <div>
                                <strong class="small text-dark d-block">Pastikan evidence terukur</strong>
                                <small class="text-muted" style="line-height: 1.35; display: block;">Unggah bukti yang relevan, valid, dan dapat diverifikasi (laporan, data, notulen, dashboard).</small>
                            </div>
                        </div>

                        <div class="pt-3 border-top mt-3">
                            <h6 class="font-weight-bold small text-dark mb-2">
                                <i class="fas fa-info-circle text-info mr-1"></i> Catatan Penting
                            </h6>
                            <ul class="text-muted small pl-3 mb-0" style="line-height: 1.5;">
                                <li>Total bobot seluruh KPI = 100%.</li>
                                <li>Gunakan satuan yang konsisten (misal: %, jumlah, rasio, nilai).</li>
                                <li>Isi baseline, target, dan realisasi dengan data yang akurat.</li>
                                <li>Aktifkan "Target Terkunci" setelah disahkan agar tidak dapat diubah.</li>
                                <li>Pastikan cascading unit sesuai dengan ruang lingkup indikator.</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Bottom Action Bar (Mockup Image 6) -->
    <div class="bottom-action-bar">
        <div>
            <a href="{{ route('admin.kpi.realisasi.index', ['quarter' => $quarter]) }}" class="btn btn-sm btn-light border font-weight-bold px-3">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
            </a>
        </div>
        <div class="d-flex" style="gap: 10px;">
            <button type="button" class="btn btn-sm btn-light border font-weight-bold px-3" onclick="submitFormWithAction('draft')">
                <i class="fas fa-save mr-1 text-secondary"></i> Simpan Draft
            </button>
            <button type="button" class="btn btn-sm btn-primary font-weight-bold px-3" style="background-color: var(--tsu-primary); border-color: var(--tsu-primary);" onclick="submitFormWithAction('submit')">
                <i class="fas fa-paper-plane mr-1"></i> Kirim Validasi
            </button>
            <button type="button" class="btn btn-sm btn-warning text-dark font-weight-bold px-3" onclick="submitFormWithAction('lock')">
                <i class="fas fa-lock mr-1"></i> Kunci Target
            </button>
        </div>
    </div>
</form>
@endsection

@section('script')
<script src="{{ asset('assets/adminlte/plugins/select2/js/select2.full.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap4'
    });

    $('#defOperasional').on('input', function() {
        $('#charCountDef').text($(this).val().length + ' / 500');
    });

    calcFormScore();
});

function handleFileChange(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const html = `
            <div class="list-group-item px-2 py-2 border rounded mb-2 d-flex justify-content-between align-items-center bg-light">
                <div class="d-flex align-items-center">
                    <i class="fas fa-file-alt fa-lg text-primary mr-2"></i>
                    <div>
                        <div class="font-weight-bold text-dark small text-truncate" style="max-width: 180px;">${file.name}</div>
                        <small class="text-success font-weight-bold">Siap diunggah (${(file.size / 1024 / 1024).toFixed(2)} MB)</small>
                    </div>
                </div>
                <span class="badge badge-success px-2 py-1"><i class="fas fa-check"></i></span>
            </div>
        `;
        $('#fileUploadedList').html(html);
    }
}

function calcFormScore() {
    const target = parseFloat($('#form_target_angka').val()) || 0;
    const realisasi = parseFloat($('#form_realisasi_angka').val()) || 0;
    const bobot = parseFloat($('#form_bobot').val()) || 0;

    let capaian = 0;
    if (target > 0) {
        capaian = (realisasi / target) * 100.0;
    } else if (realisasi > 0) {
        capaian = 100.0;
    }

    const skor = (capaian * bobot) / 100.0;

    $('#cardCapaian').text(capaian.toFixed(2) + '%');
    $('#formulaCapaianText').html(`(${realisasi} &divide; ${target}) &times; 100%`);
    $('#cardSkor').html(`<i class="fas fa-medal mr-1 text-warning"></i> ${skor.toFixed(2)}`);
    $('#bobotText').text(bobot);
}

function submitFormWithAction(action) {
    $('#form_action_type').val(action);
    if (action === 'lock') {
        $('#switchTerkunci').prop('checked', true);
    }
    document.getElementById('kpiDetailForm').submit();
}
</script>
@endsection
