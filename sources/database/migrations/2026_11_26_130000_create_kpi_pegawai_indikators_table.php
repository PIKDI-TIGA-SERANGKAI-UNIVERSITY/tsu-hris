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
        if (!Schema::hasTable('kpi_pegawai_indikators')) {
            Schema::create('kpi_pegawai_indikators', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('kpi_unit_indikator_id')->nullable()->index();
                $table->string('pegawai_id', 50)->nullable()->index(); // ID from data_dosen_tendiks
                $table->string('user_id', 50)->nullable()->index(); // ID from system_users
                $table->unsignedBigInteger('periode_id')->nullable()->index();
                $table->string('master_unit_id', 50)->nullable()->index();
                $table->string('triwulan', 20)->default('q3'); // q1, q2, q3, q4, tahunan
                
                // Indikator Info
                $table->string('kode_kpi', 50)->nullable(); // e.g. IND-01, IND-02
                $table->text('nama_indikator');
                $table->text('sasaran_kinerja')->nullable();
                $table->string('satuan', 50)->default('%');
                $table->double('bobot')->default(10.0);
                
                // Target & Realisasi
                $table->double('target_angka')->default(0);
                $table->double('realisasi_angka')->nullable();
                $table->double('capaian_persen')->nullable();
                $table->double('skor')->nullable();
                
                // Pengajuan Bukti & Capaian (Mockup Page 2)
                $table->date('tanggal_capaian')->nullable();
                $table->text('deskripsi_capaian')->nullable();
                $table->string('file_bukti')->nullable();
                $table->string('link_dokumen', 500)->nullable();
                $table->text('catatan_pegawai')->nullable();
                
                // Approval Atasan / Validator
                $table->string('status_approval', 50)->default('draft'); // draft, submitted, verified, revision_needed, approved
                $table->text('catatan_atasan')->nullable();
                $table->string('atasan_id', 50)->nullable();
                $table->dateTime('submitted_at')->nullable();
                $table->dateTime('verified_at')->nullable();
                
                $table->integer('urutan')->default(1);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kpi_pegawai_indikators');
    }
};
