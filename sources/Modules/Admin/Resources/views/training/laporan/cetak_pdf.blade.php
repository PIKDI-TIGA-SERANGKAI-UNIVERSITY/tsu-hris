<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>LAPORAN REALISASI RKAT PELATIHAN - TAHUN {{ $tahun }}</title>
    <style>
        @page {
            margin: 25px 35px 25px 35px;
            size: A4 landscape;
        }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 8.5pt;
            color: #111827;
            line-height: 1.35;
        }

        .header-table {
            width: 100%;
            border-bottom: 2px solid #094b54;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .header-logo img {
            height: 48px;
        }
        .header-inst {
            text-align: right;
            vertical-align: middle;
        }
        .header-inst .inst-name {
            font-size: 11pt;
            font-weight: bold;
            color: #094b54;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .header-inst .dept-name {
            font-size: 8.5pt;
            color: #475569;
            margin: 2px 0 0 0;
        }

        .doc-title-block {
            text-align: center;
            margin-bottom: 14px;
        }
        .doc-title-block .title-main {
            font-size: 11.5pt;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            margin: 0;
        }
        .doc-title-block .title-sub {
            font-size: 8.5pt;
            color: #64748b;
            margin-top: 3px;
        }

        /* KPI Box */
        .kpi-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .kpi-table td {
            width: 25%;
            padding: 6px 10px;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            vertical-align: top;
        }
        .kpi-label {
            font-size: 7pt;
            text-transform: uppercase;
            color: #64748b;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .kpi-val {
            font-size: 10.5pt;
            font-weight: bold;
            color: #094b54;
        }
        .kpi-sub {
            font-size: 7pt;
            color: #475569;
            margin-top: 2px;
        }

        /* Main Data Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.8pt;
            margin-bottom: 15px;
        }
        .data-table th {
            background-color: #094b54;
            color: #ffffff;
            font-weight: bold;
            text-align: center;
            padding: 5px 4px;
            border: 1px solid #094b54;
            text-transform: uppercase;
            font-size: 7.2pt;
        }
        .data-table td {
            padding: 4px 5px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
        }
        .data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }

        .badge-pill {
            padding: 1px 4px;
            border-radius: 3px;
            font-size: 6.8pt;
            font-weight: bold;
            display: inline-block;
        }
        .badge-rkat { background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
        .badge-adhoc { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }

        /* Tanda Tangan */
        .sign-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .sign-table td {
            border: none;
            vertical-align: top;
            font-size: 8pt;
        }
        .sign-space {
            height: 50px;
        }
    </style>
</head>
<body>

    @php
        $logoPath = public_path('assetsku/img/logotsu.png');
        if (!file_exists($logoPath)) {
            $logoPath = public_path('assetsku/img/Logo_TSU_Transparan.png');
        }
        $logoBase64 = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : null;
    @endphp

    <!-- Header Letterhead -->
    <table class="header-table">
        <tr>
            <td style="width: 20%;" class="header-logo">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" alt="Logo TSU">
                @else
                    <strong style="color: #094b54; font-size: 13pt;">UNIVERSITAS TSU</strong>
                @endif
            </td>
            <td style="width: 80%;" class="header-inst">
                <div class="inst-name">UNIVERSITAS TUNAS SEMBADA</div>
                <div class="dept-name">Biro Sumber Daya Manusia &bull; Sistem Informasi Manajemen SDM (HRIS)</div>
            </td>
        </tr>
    </table>

    <!-- Document Title -->
    <div class="doc-title-block">
        <div class="title-main">LAPORAN KONSOLIDASI REALISASI PROGRAM PELATIHAN & RKAT PENGEMBANGAN SDM</div>
        <div class="title-sub">
            Tahun Anggaran: <strong>{{ $tahun }}</strong> &bull; 
            Unit Kerja: <strong>{{ $selectedUnit ? $selectedUnit->nama_unit : 'Semua Unit (Konsolidasi Institusi)' }}</strong> &bull; 
            Dicetak: {{ date('d F Y, H:i') }} WIB
        </div>
    </div>

    <!-- 4 Summary KPI Cards in Table Form -->
    <table class="kpi-table">
        <tr>
            <td>
                <div class="kpi-label">Serapan Anggaran RKAT</div>
                <div class="kpi-val">Rp {{ number_format($totalRealisasiBiaya, 0, ',', '.') }}</div>
                <div class="kpi-sub">
                    Pagu: Rp {{ number_format($totalPaguRkat, 0, ',', '.') }} (<strong>{{ $persentaseSerapan }}%</strong>)
                </div>
            </td>
            <td>
                <div class="kpi-label">Ketercapaian Program</div>
                <div class="kpi-val">{{ $planTerlaksanaCount }} / {{ $totalProgramRencana }} Program</div>
                <div class="kpi-sub">
                    Tingkat Ketercapaian: <strong>{{ $persenKetercapaian }}%</strong>
                </div>
            </td>
            <td>
                <div class="kpi-label">Peserta & Efisiensi Biaya</div>
                <div class="kpi-val">{{ $totalPesertaHadir }} Pegawai Hadir</div>
                <div class="kpi-sub">
                    Cost/Pegawai: <strong>Rp {{ number_format($costPerTrainee, 0, ',', '.') }}</strong>
                </div>
            </td>
            <td>
                <div class="kpi-label">Mutu Evaluasi (Kirkpatrick)</div>
                <div class="kpi-val" style="font-size: 8.5pt;">
                    L1: <strong>{{ $overallL1Score ? $overallL1Score . '/5' : '-' }}</strong> | 
                    L2: <strong>{{ $overallL2Gain ? ($overallL2Gain >= 0 ? '+' : '') . $overallL2Gain : '-' }}</strong> | 
                    L3: <strong>{{ $overallL3Pct ? $overallL3Pct . '%' : '-' }}</strong>
                </div>
                <div class="kpi-sub">Kepuasan | Gain Skor | Efektivitas Kerja</div>
            </td>
        </tr>
    </table>

    <!-- Main Comparison Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 20px;">No</th>
                <th style="width: 70px;">Kode</th>
                <th style="width: 60px;">Sumber</th>
                <th>Program Pelatihan & Sasaran</th>
                <th style="width: 70px;">Kategori</th>
                <th style="width: 55px;">Jadwal</th>
                <th style="width: 45px;">Peserta</th>
                <th style="width: 75px;">Pagu RKAT</th>
                <th style="width: 75px;">Realisasi</th>
                <th style="width: 70px;">Selisih</th>
                <th style="width: 85px;">Kirkpatrick</th>
                <th style="width: 60px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reportItems as $idx => $item)
                <tr>
                    <td class="text-center font-bold">{{ $idx + 1 }}</td>
                    <td class="text-center">{{ $item['kode'] }}</td>
                    <td class="text-center">
                        <span class="badge-pill {{ $item['is_adhoc'] ? 'badge-adhoc' : 'badge-rkat' }}">
                            {{ $item['is_adhoc'] ? 'Ad-hoc' : 'RKAT' }}
                        </span>
                    </td>
                    <td class="text-left">
                        <div class="font-bold">{{ $item['nama_program'] }}</div>
                        <div style="font-size: 7pt; color: #64748b;">{{ $item['unit'] }}</div>
                    </td>
                    <td class="text-center">{{ $item['kategori'] }}</td>
                    <td class="text-center">{{ $item['jadwal'] }}</td>
                    <td class="text-center">
                        <span class="font-bold">{{ $item['peserta_hadir'] }}</span>
                        <span style="font-size: 6.8pt; color: #64748b;">/{{ $item['target_peserta'] }}</span>
                    </td>
                    <td class="text-right">Rp {{ number_format($item['pagu_rkat'], 0, ',', '.') }}</td>
                    <td class="text-right font-bold">Rp {{ number_format($item['realisasi_biaya'], 0, ',', '.') }}</td>
                    <td class="text-right {{ $item['selisih_biaya'] >= 0 ? '' : 'text-danger' }}">
                        {{ $item['selisih_biaya'] >= 0 ? '+' : '' }}Rp {{ number_format($item['selisih_biaya'], 0, ',', '.') }}
                    </td>
                    <td class="text-center" style="font-size: 7pt;">
                        L1: {{ $item['l1_skor'] ?? '-' }} | 
                        L2: {{ $item['l2_gain'] !== null ? ($item['l2_gain'] >= 0 ? '+' : '') . $item['l2_gain'] : '-' }} | 
                        L3: {{ $item['l3_positif_pct'] !== null ? $item['l3_positif_pct'] . '%' : '-' }}
                    </td>
                    <td class="text-center font-bold" style="font-size: 7pt;">
                        {{ $item['status_pelaksanaan'] }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" class="text-center" style="padding: 15px; color: #94a3b8;">
                        Tidak ada data kegiatan pelatihan pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #f1f5f9; font-weight: bold;">
                <td colspan="6" class="text-right">TOTAL KONSOLIDASI:</td>
                <td class="text-center">{{ $totalPesertaHadir }}</td>
                <td class="text-right">Rp {{ number_format($totalPaguRkat, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($totalRealisasiBiaya, 0, ',', '.') }}</td>
                <td class="text-right">
                    {{ $totalSelisihBiaya >= 0 ? '+' : '' }}Rp {{ number_format($totalSelisihBiaya, 0, ',', '.') }}
                </td>
                <td colspan="2" class="text-center" style="font-size: 7.2pt;">
                    Serapan: {{ $persentaseSerapan }}%
                </td>
            </tr>
        </tfoot>
    </table>

    <!-- Tanda Tangan Pengesahan -->
    <table class="sign-table">
        <tr>
            <td style="width: 60%;">
                <div style="font-size: 7.5pt; color: #64748b; line-height: 1.4;">
                    <strong>Catatan Dokumen:</strong><br>
                    1. Laporan ini merupakan dokumen resmi pertanggungjawaban realisasi RKAT & pengembangan kompetensi SDM TSU.<br>
                    2. Data capaian evaluasi 3 tingkat Kirkpatrick bersumber otomatis dari rekam jejak sistem HRIS TSU.<br>
                    3. Dokumen ini sah dan dapat dilampirkan pada instrumen akreditasi dan audit mutu institusi.
                </div>
            </td>
            <td style="width: 40%; text-align: center;">
                <div>Kuningan, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y') }}</div>
                <div style="font-weight: bold; margin-top: 3px;">
                    {{ $pejabatTtd ? $pejabatTtd->jabatan : 'Kepala Biro Sumber Daya Manusia' }}
                </div>

                <div class="sign-space">
                    @if($pejabatTtd && $pejabatTtd->file_ttd)
                        @php
                            $ttdPath = storage_path('app/public/' . $pejabatTtd->file_ttd);
                            $ttdBase64 = file_exists($ttdPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($ttdPath)) : null;
                        @endphp
                        @if($ttdBase64)
                            <img src="{{ $ttdBase64 }}" style="max-height: 48px; display: block; margin: 0 auto;">
                        @endif
                    @endif
                </div>

                <div style="font-weight: bold; text-decoration: underline;">
                    {{ $pejabatTtd ? $pejabatTtd->nama_pejabat : 'Dr. H. Ahmad Fauzi, M.Pd.' }}
                </div>
                <div style="font-size: 7.5pt; color: #475569;">
                    NIP / NIDN: {{ $pejabatTtd ? ($pejabatTtd->nip_nik ?: '-') : '198205122010121001' }}
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
