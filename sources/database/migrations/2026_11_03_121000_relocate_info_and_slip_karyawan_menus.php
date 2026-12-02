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
        // 1. Relocate Info Karyawan to MASTER DATA & ORGANISATION (parent_id = 75) below Data Karyawan (order = 1)
        // Shift existing menus under parent 75 having order >= 2
        DB::table('system_menu_sidebars')
            ->where('parent_id', 75)
            ->where('order', '>=', 2)
            ->increment('order', 1);

        DB::table('system_menu_sidebars')
            ->where('route', 'admin.info-karyawan.index')
            ->update([
                'parent_id' => 75,
                'order' => 2,
                'updated_at' => now(),
            ]);

        // 2. Relocate Slip Karyawan to PAYROLL (parent_id = 30)
        DB::table('system_menu_sidebars')
            ->where('route', 'admin.slip-karyawan.index')
            ->update([
                'parent_id' => 30,
                'order' => 5,
                'updated_at' => now(),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert Info Karyawan back to root level
        DB::table('system_menu_sidebars')
            ->where('route', 'admin.info-karyawan.index')
            ->update([
                'parent_id' => null,
                'order' => -98,
                'updated_at' => now(),
            ]);

        DB::table('system_menu_sidebars')
            ->where('parent_id', 75)
            ->where('order', '>=', 3)
            ->decrement('order', 1);

        // Revert Slip Karyawan back to root level
        DB::table('system_menu_sidebars')
            ->where('route', 'admin.slip-karyawan.index')
            ->update([
                'parent_id' => null,
                'order' => -97,
                'updated_at' => now(),
            ]);
    }
};

