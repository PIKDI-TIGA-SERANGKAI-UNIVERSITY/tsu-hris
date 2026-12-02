<?php

namespace App\Services;

use App\Models\BukuNomorSurat;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class NomorSuratGeneratorService
{
    /**
     * Peta Konversi Angka Bulan ke Angka Romawi
     */
    public static function getRomanMonth(int $month): string
    {
        $map = [
            1  => 'I',
            2  => 'II',
            3  => 'III',
            4  => 'IV',
            5  => 'V',
            6  => 'VI',
            7  => 'VII',
            8  => 'VIII',
            9  => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII',
        ];

        return $map[$month] ?? 'I';
    }

    /**
     * Preview nomor surat berikutnya (tanpa menyimpan ke database)
     */
    public static function preview(string $kodeTujuan, string $kodeJenis, string $kodeUnit, ?string $tanggal = null): array
    {
        $date = $tanggal ? Carbon::parse($tanggal) : Carbon::today();
        $bulanAngka = (int) $date->format('m');
        $tahun = (int) $date->format('Y');
        $bulanRomawi = self::getRomanMonth($bulanAngka);

        $maxUrut = BukuNomorSurat::where('tahun', $tahun)
            ->where('bulan_angka', $bulanAngka)
            ->max('nomor_urut');

        $nextUrut = ($maxUrut ?? 0) + 1;
        $nomorUrutFormatted = str_pad($nextUrut, 3, '0', STR_PAD_LEFT);

        $fullNumber = sprintf(
            '%s.%s/%s/%s/%s/%04d',
            $nomorUrutFormatted,
            strtoupper($kodeTujuan),
            strtoupper($kodeJenis),
            strtoupper($kodeUnit),
            $bulanRomawi,
            $tahun
        );

        return [
            'nomor_urut'          => $nextUrut,
            'nomor_urut_format'   => $nomorUrutFormatted,
            'kode_tujuan'         => strtoupper($kodeTujuan),
            'kode_jenis_surat'    => strtoupper($kodeJenis),
            'kode_unit'           => strtoupper($kodeUnit),
            'bulan_angka'         => $bulanAngka,
            'bulan_romawi'        => $bulanRomawi,
            'tahun'               => $tahun,
            'nomor_surat_lengkap' => $fullNumber,
        ];
    }

    /**
     * Terbitkan dan catat nomor surat ke Buku Register secara atomic
     */
    public static function generateAndRegister(array $data): BukuNomorSurat
    {
        return DB::transaction(function () use ($data) {
            $tanggal = !empty($data['tanggal_surat']) ? Carbon::parse($data['tanggal_surat']) : Carbon::today();
            $bulanAngka = (int) $tanggal->format('m');
            $tahun = (int) $tanggal->format('Y');
            $bulanRomawi = self::getRomanMonth($bulanAngka);
            $kodeTujuan = strtoupper($data['kode_tujuan'] ?? 'A');
            $kodeJenis = strtoupper($data['kode_jenis_surat'] ?? 'ST');
            $kodeUnit = strtoupper($data['kode_unit'] ?? 'REK');

            // Ambil nomor urut tertinggi pada bulan & tahun yang sama dengan lock
            $maxUrut = DB::table('buku_nomor_surats')
                ->where('tahun', $tahun)
                ->where('bulan_angka', $bulanAngka)
                ->lockForUpdate()
                ->max('nomor_urut');

            $nomorUrut = ($maxUrut ?? 0) + 1;
            $nomorUrutFormatted = str_pad($nomorUrut, 3, '0', STR_PAD_LEFT);

            $nomorLengkap = sprintf(
                '%s.%s/%s/%s/%s/%04d',
                $nomorUrutFormatted,
                $kodeTujuan,
                $kodeJenis,
                $kodeUnit,
                $bulanRomawi,
                $tahun
            );

            $record = BukuNomorSurat::create([
                'nomor_urut'          => $nomorUrut,
                'kode_tujuan'         => $kodeTujuan,
                'kode_jenis_surat'    => $kodeJenis,
                'kode_unit'           => $kodeUnit,
                'bulan_angka'         => $bulanAngka,
                'bulan_romawi'        => $bulanRomawi,
                'tahun'               => $tahun,
                'nomor_surat_lengkap' => $nomorLengkap,
                'perihal'             => $data['perihal'] ?? 'Penomoran Surat Keluar',
                'tujuan_surat'        => $data['tujuan_surat'] ?? null,
                'pemohon_id'          => $data['pemohon_id'] ?? null,
                'nama_pemohon'        => $data['nama_pemohon'] ?? null,
                'tanggal_surat'       => $tanggal->format('Y-m-d'),
                'file_arsip'          => $data['file_arsip'] ?? null,
                'keterangan'          => $data['keterangan'] ?? null,
                'created_by'          => $data['created_by'] ?? (auth()->user() ? auth()->user()->name : 'System'),
            ]);

            return $record;
        });
    }
}
