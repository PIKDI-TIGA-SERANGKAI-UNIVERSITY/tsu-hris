<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\TrainingNeedsAnalysis;
use App\Models\TrainingPlan;
use App\Models\MasterUnit;
use App\Models\DataDosenTendik;

return new class extends Migration
{
    public function up(): void
    {
        $unitTeknik = MasterUnit::where('nama_unit', 'like', '%Teknik%')->orWhere('nama_unit', 'like', '%Informatika%')->first()
            ?? MasterUnit::first();
        $unitBauk = MasterUnit::where('nama_unit', 'like', '%BAUK%')->orWhere('nama_unit', 'like', '%Keuangan%')->first()
            ?? MasterUnit::first();

        // 1. Data Sampel TNA 1 (Disetujui)
        $tna1 = TrainingNeedsAnalysis::firstOrCreate(
            ['nomor_tna' => 'TNA-2026-0001'],
            [
                'tahun'               => 2026,
                'unit_id'             => $unitTeknik ? $unitTeknik->id : null,
                'nama_pengusul'       => 'Dr. Hendra Saputra, M.Kom',
                'target_peserta'      => 'Seluruh Dosen Fakultas Teknik & Informatika',
                'kategori_kompetensi' => 'Digital',
                'nama_kebutuhan'      => 'Pelatihan Penerapan Artificial Intelligence & Machine Learning dalam Kurikulum MBKM',
                'sumber_kebutuhan'    => 'Renstra',
                'gap_kompetensi'      => 'Perkembangan AI generatif dan kurikulum berbasis teknologi membutuhkan pengayaan keahlian dosen dalam integrasi tools modern.',
                'tujuan_pengembangan' => 'Meningkatkan kompetensi riset dan integrasi modul praktikum berbasis AI pada program studi teknik.',
                'rekomendasi_solusi'  => 'Training',
                'prioritas'           => 'Tinggi',
                'estimasi_peserta'    => 25,
                'estimasi_biaya'      => 15000000,
                'status'              => 'Disetujui',
                'catatan_verifikasi'  => 'Disetujui untuk dianggarkan pada Training Plan 2026 Kuartal 1.',
                'created_by'          => 'Dr. Hendra Saputra, M.Kom',
            ]
        );

        // Data Sampel TNA 2 (Disetujui)
        $tna2 = TrainingNeedsAnalysis::firstOrCreate(
            ['nomor_tna' => 'TNA-2026-0002'],
            [
                'tahun'               => 2026,
                'unit_id'             => $unitBauk ? $unitBauk->id : null,
                'nama_pengusul'       => 'Siti Rahmawati, S.E.',
                'target_peserta'      => 'Tenaga Kependidikan Bagian Keuangan dan Pengadaan (BAUK)',
                'kategori_kompetensi' => 'Teknis',
                'nama_kebutuhan'      => 'Sertifikasi Keahlian Pengadaan Barang & Jasa Pemerintah (PBJ)',
                'sumber_kebutuhan'    => 'Regulasi',
                'gap_kompetensi'      => 'Kepatuhan terhadap standar pelaporan keuangan perguruan tinggi dan akuntabilitas audit internal.',
                'tujuan_pengembangan' => 'Mendapatkan sertifikasi PBJ resmi tingkat dasar untuk staf pengadaan barang/jasa universitas.',
                'rekomendasi_solusi'  => 'Sertifikasi',
                'prioritas'           => 'Tinggi',
                'estimasi_peserta'    => 8,
                'estimasi_biaya'      => 12000000,
                'status'              => 'Disetujui',
                'catatan_verifikasi'  => 'Prioritas regulasi pemenuhan standar audit tahunan.',
                'created_by'          => 'Siti Rahmawati, S.E.',
            ]
        );

        // Data Sampel TNA 3 (Diajukan)
        TrainingNeedsAnalysis::firstOrCreate(
            ['nomor_tna' => 'TNA-2026-0003'],
            [
                'tahun'               => 2026,
                'unit_id'             => null,
                'nama_pengusul'       => 'Biro Administrasi Akademik',
                'target_peserta'      => 'Staf Frontline Layanan Mahasiswa & Tendik Akademik',
                'kategori_kompetensi' => 'Perilaku',
                'nama_kebutuhan'      => 'Workshop Service Excellence & Komunikasi Publik Berstandar Pelayanan Prima',
                'sumber_kebutuhan'    => 'KPI',
                'gap_kompetensi'      => 'Hasil survei kepuasan mahasiswa menunjukkan perlunya peningkatan kecepatan dan keramahan komunikasi staf.',
                'tujuan_pengembangan' => 'Standarisasi SOP pelayanan prima sivitas akademika ramah dan responsif.',
                'rekomendasi_solusi'  => 'Workshop',
                'prioritas'           => 'Sedang',
                'estimasi_peserta'    => 30,
                'estimasi_biaya'      => 8500000,
                'status'              => 'Diajukan',
                'created_by'          => 'Admin Akademik',
            ]
        );

        // 2. Data Sampel Training Plan & Budget
        TrainingPlan::firstOrCreate(
            ['nomor_program' => 'TPB-2026-0001'],
            [
                'tahun'                  => 2026,
                'nama_program'           => 'Pelatihan Kurikulum AI & Machine Learning MBKM',
                'tna_id'                 => $tna1->id,
                'kategori_kompetensi'    => 'Digital',
                'tujuan_kompetensi'      => 'Penguasaan implementasi kurikulum AI untuk dosen pengampu praktikum dan riset terapan.',
                'target_peserta'         => '25 Dosen Tetap Fakultas Teknik & Informatika',
                'estimasi_peserta'       => 25,
                'metode'                 => 'Hybrid',
                'penyelenggara'          => 'Pusat Studi AI & Lembaga Pelatihan Eksternal',
                'jadwal_rencana'         => 'Minggu ke-3 Februari 2026',
                'kuartal'                => 'Q1',
                'estimasi_biaya'         => 15000000,
                'referensi_rkat'         => 'RKAT-2026-SDM-TR01',
                'indikator_keberhasilan' => '100% peserta menghasilkan 1 modul silabus/praktikum berbasis AI.',
                'status'                 => 'Disetujui',
                'catatan_persetujuan'    => 'Disetujui alokasi pagu anggaran sesuai RKAT SDM.',
                'created_by'             => 'SDM TSU',
            ]
        );

        TrainingPlan::firstOrCreate(
            ['nomor_program' => 'TPB-2026-0002'],
            [
                'tahun'                  => 2026,
                'nama_program'           => 'Sertifikasi Keahlian Pengadaan Barang & Jasa (PBJ)',
                'tna_id'                 => $tna2->id,
                'kategori_kompetensi'    => 'Teknis',
                'tujuan_kompetensi'      => 'Kelulusan ujian sertifikasi kompetensi pengadaan barang dan jasa standar LKPP.',
                'target_peserta'         => '8 Staf Bagian Pengadaan dan Keuangan',
                'estimasi_peserta'       => 8,
                'metode'                 => 'Internal',
                'penyelenggara'          => 'Pusdiklat Pengadaan Nasional',
                'jadwal_rencana'         => 'Bulan April 2026',
                'kuartal'                => 'Q2',
                'estimasi_biaya'         => 12000000,
                'referensi_rkat'         => 'RKAT-2026-SDM-TR02',
                'indikator_keberhasilan' => 'Minimal 80% peserta lulus ujian sertifikasi resmi.',
                'status'                 => 'Disetujui',
                'catatan_persetujuan'    => 'Prioritas regulasi pemenuhan standar audit tahunan.',
                'created_by'             => 'SDM TSU',
            ]
        );

        TrainingPlan::firstOrCreate(
            ['nomor_program' => 'TPB-2026-0003'],
            [
                'tahun'                  => 2026,
                'nama_program'           => 'Workshop Manajemen Kepemimpinan & Agile Leadership Dosen Pejabat Struktural',
                'tna_id'                 => null,
                'kategori_kompetensi'    => 'Kepemimpinan',
                'tujuan_kompetensi'      => 'Peningkatan kapabilitas manajerial kepemimpinan dekanat dan kaprodi dalam akselerasi akreditasi unggul.',
                'target_peserta'         => 'Pejabat Struktural (Dekan, Kaprodi, Kepala Lembaga/Biro)',
                'estimasi_peserta'       => 20,
                'metode'                 => 'Workshop',
                'penyelenggara'          => 'Internal TSU & Fasilitator Leadership',
                'jadwal_rencana'         => 'Bulan Juli 2026',
                'kuartal'                => 'Q3',
                'estimasi_biaya'         => 20000000,
                'referensi_rkat'         => 'RKAT-2026-REK-TR03',
                'indikator_keberhasilan' => 'Tersusunnya action plan peningkatan akreditasi unit kerja.',
                'status'                 => 'Diusulkan',
                'created_by'             => 'Biro SDM',
            ]
        );
    }

    public function down(): void
    {
        TrainingPlan::whereIn('nomor_program', ['TPB-2026-0001', 'TPB-2026-0002', 'TPB-2026-0003'])->delete();
        TrainingNeedsAnalysis::whereIn('nomor_tna', ['TNA-2026-0001', 'TNA-2026-0002', 'TNA-2026-0003'])->delete();
    }
};
