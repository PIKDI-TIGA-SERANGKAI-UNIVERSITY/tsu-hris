<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah kolom Evaluasi Level 2 (Pembelajaran / Pre & Post Test) di tabel training_pesertas
        Schema::table('training_pesertas', function (Blueprint $table) {
            if (!Schema::hasColumn('training_pesertas', 'nilai_pre_test')) {
                $table->decimal('nilai_pre_test', 5, 2)->nullable()->after('catatan_kehadiran');
            }
            if (!Schema::hasColumn('training_pesertas', 'nilai_post_test')) {
                $table->decimal('nilai_post_test', 5, 2)->nullable()->after('nilai_pre_test');
            }
            if (!Schema::hasColumn('training_pesertas', 'learning_gain')) {
                $table->decimal('learning_gain', 5, 2)->nullable()->after('nilai_post_test');
            }
            if (!Schema::hasColumn('training_pesertas', 'catatan_pembelajaran')) {
                $table->text('catatan_pembelajaran')->nullable()->after('learning_gain');
            }
        });

        // 2. Buat tabel Evaluasi Level 3 (Penerapan Pasca Pelatihan 30–90 Hari oleh Atasan Langsung)
        if (!Schema::hasTable('training_evaluasi_atasans')) {
            Schema::create('training_evaluasi_atasans', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('training_peserta_id');
                $table->uuid('atasan_id')->nullable();
                $table->string('nama_atasan');
                $table->string('jabatan_atasan')->nullable();
                $table->string('periode_evaluasi', 50)->default('30 Hari'); // 30 Hari, 60 Hari, 90 Hari
                $table->date('tanggal_evaluasi');

                // 4 Indikator Penilaian Penerapan di Tempat Kerja (Skala 1 s/d 5)
                $table->integer('skor_penerapan_materi')->default(5);
                $table->integer('skor_peningkatan_kinerja')->default(5);
                $table->integer('skor_inisiatif_solusi')->default(5);
                $table->integer('skor_berbagi_pengetahuan')->default(5);
                $table->decimal('rata_rata_skor', 4, 2)->default(5.00);

                $table->string('kategori_dampak', 50)->default('Sangat Berdampak'); // Sangat Berdampak, Cukup Berdampak, Kurang Berdampak
                $table->text('catatan_atasan')->nullable();
                $table->text('rekomendasi_tindak_lanjut')->nullable();
                $table->string('status', 50)->default('Selesai');
                $table->timestamps();

                $table->foreign('training_peserta_id')->references('id')->on('training_pesertas')->onDelete('cascade');
                $table->foreign('atasan_id')->references('id')->on('data_dosen_tendiks')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_evaluasi_atasans');

        Schema::table('training_pesertas', function (Blueprint $table) {
            $table->dropColumn(['nilai_pre_test', 'nilai_post_test', 'learning_gain', 'catatan_pembelajaran']);
        });
    }
};
