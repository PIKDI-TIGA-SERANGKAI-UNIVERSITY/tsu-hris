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
        Schema::table('honorarium_dosens', function (Blueprint $table) {
            $table->longText('rincian_penugasan_ta_kp')->nullable()->after('total_kerja_praktek');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('honorarium_dosens', function (Blueprint $table) {
            $table->dropColumn('rincian_penugasan_ta_kp');
        });
    }
};

