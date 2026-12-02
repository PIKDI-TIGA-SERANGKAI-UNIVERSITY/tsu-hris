<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ubah kolom status menjadi VARCHAR(50) agar fleksibel mendukung Terjadwal, Sedang Berjalan, Berjalan, Selesai, Dibatalkan
        DB::statement("ALTER TABLE trainings MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'Selesai'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE trainings MODIFY COLUMN status ENUM('Terjadwal', 'Berjalan', 'Selesai') NOT NULL DEFAULT 'Selesai'");
    }
};
