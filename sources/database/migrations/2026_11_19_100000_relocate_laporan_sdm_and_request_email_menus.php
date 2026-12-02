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
        // 1. Move "Laporan Kegiatan SDM" (admin.laporan-kegiatan-sdm.index) to EVALUATION AND SURVEY (ID: 87)
        DB::table('system_menu_sidebars')
            ->where('route', 'admin.laporan-kegiatan-sdm.index')
            ->update([
                'parent_id'  => 87,
                'order'      => 5,
                'updated_at' => now(),
            ]);

        // 2. Move "Pengajuan Akun Email" (users.request-email.index) to EMPLOYEE LIFECYCLE (ID: 79)
        DB::table('system_menu_sidebars')
            ->where('route', 'users.request-email.index')
            ->update([
                'parent_id'  => 79,
                'order'      => 6,
                'updated_at' => now(),
            ]);

        // 3. Re-order remaining children under General Affair (ID: 77)
        DB::table('system_menu_sidebars')
            ->where('route', 'admin.request-email.index')
            ->where('parent_id', 77)
            ->update(['order' => 2, 'updated_at' => now()]);

        DB::table('system_menu_sidebars')
            ->where('route', 'admin.peminjaman-ruangan.index')
            ->where('parent_id', 77)
            ->update(['order' => 3, 'updated_at' => now()]);

        DB::table('system_menu_sidebars')
            ->where('route', 'admin.peminjaman-armada.index')
            ->where('parent_id', 77)
            ->update(['order' => 4, 'updated_at' => now()]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert "Laporan Kegiatan SDM" back to General Affair (ID: 77)
        DB::table('system_menu_sidebars')
            ->where('route', 'admin.laporan-kegiatan-sdm.index')
            ->update([
                'parent_id'  => 77,
                'order'      => 2,
                'updated_at' => now(),
            ]);

        // Revert "Pengajuan Akun Email" back to General Affair (ID: 77)
        DB::table('system_menu_sidebars')
            ->where('route', 'users.request-email.index')
            ->update([
                'parent_id'  => 77,
                'order'      => 4,
                'updated_at' => now(),
            ]);

        DB::table('system_menu_sidebars')
            ->where('route', 'admin.request-email.index')
            ->where('parent_id', 77)
            ->update(['order' => 3, 'updated_at' => now()]);

        DB::table('system_menu_sidebars')
            ->where('route', 'admin.peminjaman-ruangan.index')
            ->where('parent_id', 77)
            ->update(['order' => 5, 'updated_at' => now()]);

        DB::table('system_menu_sidebars')
            ->where('route', 'admin.peminjaman-armada.index')
            ->where('parent_id', 77)
            ->update(['order' => 6, 'updated_at' => now()]);
    }
};
