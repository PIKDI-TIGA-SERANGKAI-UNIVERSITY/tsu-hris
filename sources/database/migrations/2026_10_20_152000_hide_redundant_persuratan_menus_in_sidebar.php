<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Sembunyikan menu redundant 'Kotak Masuk Surat' dan 'Permintaan SK Sekretariat'
     * karena sudah terintegrasi terpadu di dalam menu 'Mailbox Persuratan SDM'.
     *
     * @return void
     */
    public function up()
    {
        DB::table('system_menu_sidebars')
            ->whereIn('id', [60, 61])
            ->update([
                'isactive'   => 0,
                'updated_at' => now(),
            ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('system_menu_sidebars')
            ->whereIn('id', [60, 61])
            ->update([
                'isactive'   => 1,
                'updated_at' => now(),
            ]);
    }
};
