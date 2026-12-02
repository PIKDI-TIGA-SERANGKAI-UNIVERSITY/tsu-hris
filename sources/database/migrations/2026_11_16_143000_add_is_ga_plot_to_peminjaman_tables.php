<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('peminjaman_ruangans')) {
            Schema::table('peminjaman_ruangans', function (Blueprint $table) {
                if (!Schema::hasColumn('peminjaman_ruangans', 'is_ga_plot')) {
                    $table->boolean('is_ga_plot')->default(false)->after('status');
                }
            });
        }

        if (Schema::hasTable('peminjaman_armadas')) {
            Schema::table('peminjaman_armadas', function (Blueprint $table) {
                if (!Schema::hasColumn('peminjaman_armadas', 'is_ga_plot')) {
                    $table->boolean('is_ga_plot')->default(false)->after('status');
                }
            });
        }

        // Seed / Update Master Ruangan sesuai tampilan rekomendasi mockup
        $sampleRuangans = [
            ['kode_ruangan' => 'R-REKTORAT', 'nama_ruangan' => 'R. Rapat Rektorat', 'gedung' => 'Gedung Rektorat', 'lantai' => 'Lantai 2', 'kapasitas' => 20, 'is_active' => 1],
            ['kode_ruangan' => 'R-SENAT', 'nama_ruangan' => 'R. Sidang Senat', 'gedung' => 'Gedung Rektorat', 'lantai' => 'Lantai 3', 'kapasitas' => 50, 'is_active' => 1],
            ['kode_ruangan' => 'RK-101', 'nama_ruangan' => 'R. Kelas 101', 'gedung' => 'Gedung Kuliah A', 'lantai' => 'Lantai 1', 'kapasitas' => 40, 'is_active' => 1],
            ['kode_ruangan' => 'RK-102', 'nama_ruangan' => 'R. Kelas 102', 'gedung' => 'Gedung Kuliah A', 'lantai' => 'Lantai 1', 'kapasitas' => 40, 'is_active' => 1],
            ['kode_ruangan' => 'R-AULA', 'nama_ruangan' => 'Aula Utama', 'gedung' => 'Gedung Pusat', 'lantai' => 'Lantai 1', 'kapasitas' => 300, 'is_active' => 1],
            ['kode_ruangan' => 'R-MEET-1', 'nama_ruangan' => 'R. Meeting 1 (MC)', 'gedung' => 'Gedung B', 'lantai' => 'Lantai 2', 'kapasitas' => 10, 'is_active' => 1],
        ];

        foreach ($sampleRuangans as $sr) {
            DB::table('master_ruangans')->updateOrInsert(
                ['kode_ruangan' => $sr['kode_ruangan']],
                array_merge($sr, ['updated_at' => now(), 'created_at' => now()])
            );
        }

        // Seed / Update Master Armada sesuai tampilan rekomendasi mockup
        $sampleArmadas = [
            ['kode_armada' => 'ARM-AVANZA', 'nama_kendaraan' => 'Toyota Avanza', 'nomor_polisi' => 'AD 1011 TSU', 'jenis_kendaraan' => 'MPV', 'kapasitas_penumpang' => 6, 'kondisi' => 'siap_pakai', 'is_active' => 1],
            ['kode_armada' => 'ARM-INNOVA', 'nama_kendaraan' => 'Innova Reborn', 'nomor_polisi' => 'AD 2022 TSU', 'jenis_kendaraan' => 'MPV', 'kapasitas_penumpang' => 7, 'kondisi' => 'siap_pakai', 'is_active' => 1],
            ['kode_armada' => 'ARM-HIACE', 'nama_kendaraan' => 'Hiace Premio', 'nomor_polisi' => 'AD 3033 TSU', 'jenis_kendaraan' => 'Minibus', 'kapasitas_penumpang' => 14, 'kondisi' => 'siap_pakai', 'is_active' => 1],
            ['kode_armada' => 'ARM-ELF', 'nama_kendaraan' => 'Elf Long', 'nomor_polisi' => 'AD 4044 TSU', 'jenis_kendaraan' => 'Microbus', 'kapasitas_penumpang' => 18, 'kondisi' => 'siap_pakai', 'is_active' => 1],
            ['kode_armada' => 'ARM-BUSMINI', 'nama_kendaraan' => 'Bus Mini', 'nomor_polisi' => 'AD 5055 TSU', 'jenis_kendaraan' => 'Bus', 'kapasitas_penumpang' => 25, 'kondisi' => 'siap_pakai', 'is_active' => 1],
            ['kode_armada' => 'ARM-FORTUNER', 'nama_kendaraan' => 'Fortuner Operasional', 'nomor_polisi' => 'AD 6066 TSU', 'jenis_kendaraan' => 'SUV', 'kapasitas_penumpang' => 5, 'kondisi' => 'perbaikan', 'is_active' => 1],
        ];

        foreach ($sampleArmadas as $sa) {
            DB::table('master_armadas')->updateOrInsert(
                ['kode_armada' => $sa['kode_armada']],
                array_merge($sa, ['updated_at' => now(), 'created_at' => now()])
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('peminjaman_ruangans')) {
            Schema::table('peminjaman_ruangans', function (Blueprint $table) {
                if (Schema::hasColumn('peminjaman_ruangans', 'is_ga_plot')) {
                    $table->dropColumn('is_ga_plot');
                }
            });
        }

        if (Schema::hasTable('peminjaman_armadas')) {
            Schema::table('peminjaman_armadas', function (Blueprint $table) {
                if (Schema::hasColumn('peminjaman_armadas', 'is_ga_plot')) {
                    $table->dropColumn('is_ga_plot');
                }
            });
        }
    }
};
