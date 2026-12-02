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
    }
    .tsu-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    }
</style>
@endsection

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
            <div>
                <h1 class="m-0 text-dark font-weight-bold" style="font-size: 1.5rem;">
                    <i class="fas fa-file-invoice-dollar text-primary mr-2"></i>{{ $title }}
                </h1>
                <p class="text-muted small mb-0">Konsolidasi serapan anggaran pelatihan tahunan, ketercapaian target program RKAT, dan capaian mutu evaluasi 3 tingkat Kirkpatrick (L1, L2, L3).</p>
            </div>
            <div class="mt-2 mt-md-0 d-flex gap-2">
                <a href="{{ route('admin.training-laporan.export-excel', request()->all()) }}" class="btn btn-success rounded-pill px-3 shadow-sm font-weight-bold mr-1">
                    <i class="fas fa-file-excel mr-1"></i> Ekspor Excel
                </a>
                <a href="{{ route('admin.training-laporan.export-pdf', request()->all()) }}" target="_blank" class="btn btn-danger rounded-pill px-3 shadow-sm font-weight-bold">
                    <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        {{-- Filter Card --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3 bg-white rounded">
                <form action="{{ route('admin.training-laporan.index') }}" method="GET" class="form-row align-items-end">
                    <div class="col-lg-3 col-md-4 col-12 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-muted mb-1"><i class="far fa-calendar-alt mr-1"></i> Tahun Anggaran</label>
                        <select name="tahun" class="form-control form-control-sm font-weight-bold text-dark">
                            @foreach($tahunList as $t)
                                <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>Tahun {{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-4 col-md-4 col-12 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-muted mb-1"><i class="fas fa-building mr-1"></i> Unit / Fakultas</label>
                        <select name="unit_id" class="form-control form-control-sm">
                            <option value="">-- Semua Unit / Lintas Fakultas --</option>
                            @foreach($unitList as $u)
                                <option value="{{ $u->id }}" {{ $unitId == $u->id ? 'selected' : '' }}>{{ $u->nama_unit }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-4 col-12 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-muted mb-1"><i class="fas fa-tags mr-1"></i> Kategori Kompetensi</label>
                        <select name="kategori" class="form-control form-control-sm">
                            <option value="">-- Semua Kategori --</option>
                            @foreach($kategoriList as $k)
                                <option value="{{ $k }}" {{ $kategori == $k ? 'selected' : '' }}>{{ $k }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-12 col-12 text-md-right mt-2 mt-lg-0">
                        <button type="submit" class="btn btn-sm btn-primary shadow-sm px-3">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                        <a href="{{ route('admin.training-laporan.index') }}" class="btn btn-sm btn-light border shadow-sm ml-1" title="Reset Filter">
                            <i class="fas fa-undo"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- 4 Stat Cards: Executive Summary --}}
        <div class="row mb-4">
            {{-- Card 1: Serapan Anggaran RKAT --}}
            <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
                <div class="tsu-stat-card h-100" style="border-left: 4px solid #007bff !important;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small font-weight-bold text-uppercase">Serapan Anggaran</span>
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="fas fa-file-invoice-dollar text-primary"></i>
                        </div>
                    </div>
                    <h4 class="font-weight-bold text-dark mb-1">
                        Rp {{ number_format($totalRealisasiBiaya, 0, ',', '.') }}
                    </h4>
                    <div class="small text-muted mb-2">
                        Pagu RKAT: <strong>Rp {{ number_format($totalPaguRkat, 0, ',', '.') }}</strong>
                    </div>
                    <div class="progress progress-sm rounded-pill mb-2" style="height: 6px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ min($persentaseSerapan, 100) }}%"></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center small">
                        <span class="font-weight-bold text-primary">{{ $persentaseSerapan }}% Terealisasi</span>
                        <span class="badge {{ $totalSelisihBiaya >= 0 ? 'badge-success' : 'badge-danger' }} px-2 py-0">
                            {{ $totalSelisihBiaya >= 0 ? 'Hemat Rp ' . number_format($totalSelisihBiaya, 0, ',', '.') : 'Over Rp ' . number_format(abs($totalSelisihBiaya), 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Card 2: Ketercapaian Program --}}
            <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
                <div class="tsu-stat-card h-100" style="border-left: 4px solid #28a745 !important;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small font-weight-bold text-uppercase">Ketercapaian Program</span>
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="fas fa-calendar-check text-success"></i>
                        </div>
                    </div>
                    <h4 class="font-weight-bold text-success mb-1">
                        {{ $planTerlaksanaCount }} / {{ $totalProgramRencana }} Program
                    </h4>
                    <div class="small text-muted mb-2">
                        Ketercapaian: <strong>{{ $persenKetercapaian }}%</strong>
                    </div>
                    <div class="progress progress-sm rounded-pill mb-2" style="height: 6px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ min($persenKetercapaian, 100) }}%"></div>
                    </div>
                    <div class="small text-muted">
                        Total kegiatan: <strong>{{ $reportItems->count() }} agenda terdaftar</strong>
                    </div>
                </div>
            </div>

            {{-- Card 3: Efisiensi Biaya per Peserta --}}
            <div class="col-xl-3 col-md-6 col-12 mb-3 mb-xl-0">
                <div class="tsu-stat-card h-100" style="border-left: 4px solid #17a2b8 !important;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small font-weight-bold text-uppercase">Peserta & Efisiensi</span>
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="fas fa-users-cog text-info"></i>
                        </div>
                    </div>
                    <h4 class="font-weight-bold text-info mb-1">
                        {{ $totalPesertaHadir }} Pegawai
                    </h4>
                    <div class="small text-muted mb-2">
                        Total peserta hadir di pelatihan
                    </div>
                    <div class="p-2 bg-light rounded text-muted small d-flex justify-content-between align-items-center">
                        <span>Cost / Pegawai:</span>
                        <strong class="text-dark">Rp {{ number_format($costPerTrainee, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>

            {{-- Card 4: Indeks Mutu Pelatihan (Kirkpatrick) --}}
            <div class="col-xl-3 col-md-6 col-12">
                <div class="tsu-stat-card h-100" style="border-left: 4px solid #ffc107 !important;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small font-weight-bold text-uppercase">Mutu Kirkpatrick</span>
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="fas fa-award text-warning"></i>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small text-muted">L1: Kepuasan Materi</span>
                        <span class="badge badge-success font-weight-bold">
                            {{ $overallL1Score !== null ? $overallL1Score . ' / 5.0' : '-' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small text-muted">L2: Gain Pemahaman</span>
                        <span class="badge badge-info font-weight-bold">
                            {{ $overallL2Gain !== null ? ($overallL2Gain >= 0 ? '+' : '') . $overallL2Gain . ' pts' : '-' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-muted">L3: Dampak Perilaku</span>
                        <span class="badge badge-purple text-white font-weight-bold" style="background-color: #7c3aed;">
                            {{ $overallL3Pct !== null ? $overallL3Pct . '% Positif' : '-' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Table Section --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="font-weight-bold text-dark mb-0">
                    <i class="fas fa-table mr-1 text-primary"></i> Matriks Konsolidasi Program: Pagu RKAT vs Realisasi Aktual
                </h6>
                <span class="badge badge-light border text-muted">
                    Periode Tahun {{ $tahun }} @if($selectedUnit) &bull; {{ $selectedUnit->nama_unit }} @endif
                </span>
            </div>
            <div class="card-body p-0">
                @if($reportItems->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-file-invoice-dollar fa-3x text-muted mb-3 opacity-50"></i>
                        <h6 class="font-weight-bold text-muted">Tidak Ada Data Pelatihan</h6>
                        <p class="text-muted small mb-0">Belum ada program pelatihan yang tercatat pada filter tahun atau unit yang dipilih.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0" style="font-size: 0.88rem;">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 40px;" class="text-center">#</th>
                                    <th style="width: 140px;">Kode & Sumber</th>
                                    <th>Program Pelatihan & Sasaran</th>
                                    <th style="width: 120px;">Periode / Jadwal</th>
                                    <th style="width: 100px;" class="text-center">Peserta</th>
                                    <th style="width: 130px;" class="text-right">Pagu RKAT</th>
                                    <th style="width: 130px;" class="text-right">Realisasi</th>
                                    <th style="width: 130px;" class="text-right">Selisih</th>
                                    <th style="width: 150px;" class="text-center">Mutu Kirkpatrick</th>
                                    <th style="width: 120px;" class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reportItems as $idx => $item)
                                    <tr>
                                        <td class="text-center font-weight-bold text-muted align-middle">{{ $idx + 1 }}</td>
                                        <td class="align-middle">
                                            <strong class="text-dark">{{ $item['kode'] }}</strong>
                                            <div class="mt-1">
                                                @if($item['is_adhoc'])
                                                    <span class="badge badge-light border text-muted px-2 py-0" style="font-size: 0.72rem;">
                                                        <i class="fas fa-bolt text-warning mr-1"></i>Ad-hoc
                                                    </span>
                                                @else
                                                    <span class="badge badge-info text-white px-2 py-0" style="font-size: 0.72rem;">
                                                        <i class="fas fa-calendar-check mr-1"></i>RKAT Plan
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <div class="font-weight-bold text-dark" style="font-size: 0.95rem;">
                                                {{ $item['nama_program'] }}
                                            </div>
                                            <div class="small text-muted mt-1">
                                                <i class="fas fa-building text-secondary mr-1"></i> {{ $item['unit'] }}
                                                <span class="mx-1">&bull;</span>
                                                <span class="badge badge-secondary px-2 py-0">{{ $item['kategori'] }}</span>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge badge-light border font-weight-bold px-2 py-1">
                                                <i class="far fa-calendar-alt text-primary mr-1"></i> {{ $item['jadwal'] }}
                                            </span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <div><strong class="text-success">{{ $item['peserta_hadir'] }}</strong> <small class="text-muted">hadir</small></div>
                                            <small class="text-muted">Target: {{ $item['target_peserta'] }}</small>
                                        </td>
                                        <td class="align-middle text-right font-weight-bold text-muted">
                                            Rp {{ number_format($item['pagu_rkat'], 0, ',', '.') }}
                                        </td>
                                        <td class="align-middle text-right font-weight-bold text-primary">
                                            Rp {{ number_format($item['realisasi_biaya'], 0, ',', '.') }}
                                        </td>
                                        <td class="align-middle text-right font-weight-bold {{ $item['selisih_biaya'] >= 0 ? 'text-success' : 'text-danger' }}">
                                            {{ $item['selisih_biaya'] >= 0 ? '+' : '' }}Rp {{ number_format($item['selisih_biaya'], 0, ',', '.') }}
                                        </td>
                                        <td class="align-middle text-center">
                                            {{-- Kirkpatrick Mini Indicators --}}
                                            <div class="d-flex justify-content-center flex-column gap-1">
                                                <div class="mb-1">
                                                    @if($item['l1_skor'] !== null)
                                                        <span class="badge badge-success px-2 py-0" title="Skor Kepuasan Materi">
                                                            L1: {{ $item['l1_skor'] }}/5
                                                        </span>
                                                    @else
                                                        <span class="badge badge-light border text-muted px-2 py-0">L1: -</span>
                                                    @endif
                                                </div>
                                                <div class="mb-1">
                                                    @if($item['l2_gain'] !== null)
                                                        <span class="badge badge-info px-2 py-0" title="Rerata Gain Nilai Pre-Post Test">
                                                            L2: {{ $item['l2_gain'] >= 0 ? '+' : '' }}{{ $item['l2_gain'] }}
                                                        </span>
                                                    @else
                                                        <span class="badge badge-light border text-muted px-2 py-0">L2: -</span>
                                                    @endif
                                                </div>
                                                <div>
                                                    @if($item['l3_positif_pct'] !== null)
                                                        <span class="badge badge-purple text-white px-2 py-0" style="background-color: #7c3aed;" title="Persentase Atasan Puas">
                                                            L3: {{ $item['l3_positif_pct'] }}%
                                                        </span>
                                                    @else
                                                        <span class="badge badge-light border text-muted px-2 py-0">L3: -</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle text-center">
                                            @php
                                                $st = $item['status_pelaksanaan'];
                                                $badgeClass = match($st) {
                                                    'Selesai'        => 'badge-success',
                                                    'Sedang Berjalan'=> 'badge-primary',
                                                    'Terjadwal'      => 'badge-warning text-dark',
                                                    'Disetujui'      => 'badge-info',
                                                    'Ditolak'        => 'badge-danger',
                                                    default          => 'badge-secondary'
                                                };
                                            @endphp
                                            <span class="badge {{ $badgeClass }} px-2 py-1">
                                                {{ $st }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-light font-weight-bold" style="font-size: 0.92rem;">
                                <tr>
                                    <td colspan="4" class="text-right">TOTAL KONSOLIDASI:</td>
                                    <td class="text-center text-success">{{ $totalPesertaHadir }} Hadir</td>
                                    <td class="text-right text-muted">Rp {{ number_format($totalPaguRkat, 0, ',', '.') }}</td>
                                    <td class="text-right text-primary">Rp {{ number_format($totalRealisasiBiaya, 0, ',', '.') }}</td>
                                    <td class="text-right {{ $totalSelisihBiaya >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $totalSelisihBiaya >= 0 ? '+' : '' }}Rp {{ number_format($totalSelisihBiaya, 0, ',', '.') }}
                                    </td>
                                    <td colspan="2" class="text-center small text-muted">
                                        Serapan: <strong>{{ $persentaseSerapan }}%</strong>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>
        </div>

    </div>
</section>
@endsection
