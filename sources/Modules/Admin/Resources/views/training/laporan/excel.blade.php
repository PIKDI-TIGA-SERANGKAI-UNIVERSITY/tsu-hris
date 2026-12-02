<table>
    <thead>
        <tr>
            <th colspan="12" style="font-size: 14pt; font-weight: bold; text-align: center;">UNIVERSITAS TUNAS SEMBADA (TSU)</th>
        </tr>
        <tr>
            <th colspan="12" style="font-size: 12pt; font-weight: bold; text-align: center;">LAPORAN KONSOLIDASI REALISASI PROGRAM PELATIHAN & RKAT PENGEMBANGAN SDM</th>
        </tr>
        <tr>
            <th colspan="12" style="font-size: 10pt; font-style: italic; text-align: center;">
                Periode Tahun Anggaran: {{ $tahun }} | Unit Kerja: {{ $selectedUnit ? $selectedUnit->nama_unit : 'Semua Unit' }} | Dicetak: {{ date('d/m/Y H:i') }}
            </th>
        </tr>
        <tr><th colspan="12"></th></tr>

        {{-- KPI Summary Box in Excel --}}
        <tr>
            <th colspan="3" style="background-color: #f1f5f9; font-weight: bold;">RINGKASAN EKSEKUTIF</th>
            <th colspan="9" style="background-color: #f1f5f9;"></th>
        </tr>
        <tr>
            <td colspan="3">Total Pagu RKAT Rencana</td>
            <td colspan="3" style="font-weight: bold;">Rp {{ number_format($totalPaguRkat, 0, ',', '.') }}</td>
            <td colspan="3">Total Program Terencana</td>
            <td colspan="3" style="font-weight: bold;">{{ $totalProgramRencana }} Program</td>
        </tr>
        <tr>
            <td colspan="3">Total Realisasi Biaya</td>
            <td colspan="3" style="font-weight: bold;">Rp {{ number_format($totalRealisasiBiaya, 0, ',', '.') }}</td>
            <td colspan="3">Program Terealisasi</td>
            <td colspan="3" style="font-weight: bold;">{{ $planTerlaksanaCount }} Program ({{ $persenKetercapaian }}%)</td>
        </tr>
        <tr>
            <td colspan="3">Persentase Serapan Anggaran</td>
            <td colspan="3" style="font-weight: bold;">{{ $persentaseSerapan }}%</td>
            <td colspan="3">Total Peserta Terlatih</td>
            <td colspan="3" style="font-weight: bold;">{{ $totalPesertaHadir }} Pegawai</td>
        </tr>
        <tr>
            <td colspan="3">Selisih Anggaran (Efisiensi)</td>
            <td colspan="3" style="font-weight: bold;">Rp {{ number_format($totalSelisihBiaya, 0, ',', '.') }}</td>
            <td colspan="3">Rerata Biaya / Pegawai</td>
            <td colspan="3" style="font-weight: bold;">Rp {{ number_format($costPerTrainee, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td colspan="3">Indeks Kepuasan L1</td>
            <td colspan="3" style="font-weight: bold;">{{ $overallL1Score ? $overallL1Score . ' / 5.0' : '-' }}</td>
            <td colspan="3">Rerata Gain Pre-Post Test L2</td>
            <td colspan="3" style="font-weight: bold;">{{ $overallL2Gain ? ($overallL2Gain >= 0 ? '+' : '') . $overallL2Gain : '-' }}</td>
        </tr>
        <tr><th colspan="12"></th></tr>

        {{-- Main Table Headers --}}
        <tr style="background-color: #e2e8f0;">
            <th style="font-weight: bold; text-align: center; border: 1px solid #000;">NO</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000;">KODE PROGRAM</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000;">SUMBER</th>
            <th style="font-weight: bold; text-align: left; border: 1px solid #000;">NAMA PROGRAM PELATIHAN</th>
            <th style="font-weight: bold; text-align: left; border: 1px solid #000;">UNIT PENGUSUL / SASARAN</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000;">KATEGORI</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000;">PERIODE</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000;">PESERTA TARGET</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000;">PESERTA HADIR</th>
            <th style="font-weight: bold; text-align: right; border: 1px solid #000;">PAGU RKAT (RP)</th>
            <th style="font-weight: bold; text-align: right; border: 1px solid #000;">REALISASI BIAYA (RP)</th>
            <th style="font-weight: bold; text-align: right; border: 1px solid #000;">SELISIH (RP)</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000;">L1 KEPUASAN</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000;">L2 GAIN</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000;">L3 ATASAN (%)</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000;">STATUS</th>
        </tr>
    </thead>
    <tbody>
        @foreach($reportItems as $idx => $item)
            <tr>
                <td style="text-align: center; border: 1px solid #ccc;">{{ $idx + 1 }}</td>
                <td style="text-align: center; border: 1px solid #ccc;">{{ $item['kode'] }}</td>
                <td style="text-align: center; border: 1px solid #ccc;">{{ $item['tipe_sumber'] }}</td>
                <td style="text-align: left; border: 1px solid #ccc;">{{ $item['nama_program'] }}</td>
                <td style="text-align: left; border: 1px solid #ccc;">{{ $item['unit'] }}</td>
                <td style="text-align: center; border: 1px solid #ccc;">{{ $item['kategori'] }}</td>
                <td style="text-align: center; border: 1px solid #ccc;">{{ $item['jadwal'] }}</td>
                <td style="text-align: center; border: 1px solid #ccc;">{{ $item['target_peserta'] }}</td>
                <td style="text-align: center; border: 1px solid #ccc;">{{ $item['peserta_hadir'] }}</td>
                <td style="text-align: right; border: 1px solid #ccc;">{{ $item['pagu_rkat'] }}</td>
                <td style="text-align: right; border: 1px solid #ccc;">{{ $item['realisasi_biaya'] }}</td>
                <td style="text-align: right; border: 1px solid #ccc;">{{ $item['selisih_biaya'] }}</td>
                <td style="text-align: center; border: 1px solid #ccc;">{{ $item['l1_skor'] ?? '-' }}</td>
                <td style="text-align: center; border: 1px solid #ccc;">{{ $item['l2_gain'] ?? '-' }}</td>
                <td style="text-align: center; border: 1px solid #ccc;">{{ $item['l3_positif_pct'] !== null ? $item['l3_positif_pct'] . '%' : '-' }}</td>
                <td style="text-align: center; border: 1px solid #ccc;">{{ $item['status_pelaksanaan'] }}</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr style="background-color: #f1f5f9; font-weight: bold;">
            <td colspan="7" style="text-align: right; border: 1px solid #000;">TOTAL KONSOLIDASI:</td>
            <td style="text-align: center; border: 1px solid #000;">-</td>
            <td style="text-align: center; border: 1px solid #000;">{{ $totalPesertaHadir }}</td>
            <td style="text-align: right; border: 1px solid #000;">{{ $totalPaguRkat }}</td>
            <td style="text-align: right; border: 1px solid #000;">{{ $totalRealisasiBiaya }}</td>
            <td style="text-align: right; border: 1px solid #000;">{{ $totalSelisihBiaya }}</td>
            <td colspan="4" style="text-align: center; border: 1px solid #000;">Serapan Anggaran: {{ $persentaseSerapan }}%</td>
        </tr>
    </tfoot>
</table>
