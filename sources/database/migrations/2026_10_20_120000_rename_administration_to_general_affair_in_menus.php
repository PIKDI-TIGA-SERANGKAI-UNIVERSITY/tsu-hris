<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('system_menu_sidebars')
            ->where('id', 77)
            ->update([
                'name'       => 'GENERAL AFFAIR',
                'updated_at' => now(),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('system_menu_sidebars')
            ->where('id', 77)
            ->update([
                'name'       => 'ADMINISTRATION',
                'updated_at' => now(),
            ]);
    }
};
