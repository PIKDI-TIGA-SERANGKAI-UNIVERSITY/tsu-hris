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
        Schema::table('kpi_unit_indikators', function (Blueprint $table) {
            if (!Schema::hasColumn('kpi_unit_indikators', 'penyebab_gap')) {
                $table->text('penyebab_gap')->nullable()->after('evaluasi_monev');
            }
            if (!Schema::hasColumn('kpi_unit_indikators', 'rencana_aksi')) {
                $table->text('rencana_aksi')->nullable()->after('penyebab_gap');
            }
            if (!Schema::hasColumn('kpi_unit_indikators', 'pic_rtl')) {
                $table->string('pic_rtl', 100)->nullable()->after('rencana_aksi');
            }
            if (!Schema::hasColumn('kpi_unit_indikators', 'timeline_rtl')) {
                $table->json('timeline_rtl')->nullable()->after('pic_rtl');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kpi_unit_indikators', function (Blueprint $table) {
            foreach (['penyebab_gap', 'rencana_aksi', 'pic_rtl', 'timeline_rtl'] as $col) {
                if (Schema::hasColumn('kpi_unit_indikators', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
