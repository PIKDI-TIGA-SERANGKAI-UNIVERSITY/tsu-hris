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
        // 1. Dapatkan Menu General Affair (ID: 77) dan Tata Persuratan (ID: 52)
        $gaMenu = DB::table('system_menu_sidebars')->where('id', 77)->first()
            ?? DB::table('system_menu_sidebars')->where('name', 'like', '%GENERAL AFFAIR%')->first();
        
        $tataPersuratan = DB::table('system_menu_sidebars')->where('id', 52)->first()
            ?? DB::table('system_menu_sidebars')->where('name', 'like', '%Tata Persuratan%')->first();

        if (!$tataPersuratan) {
            return;
        }

        $tataPersuratanId = $tataPersuratan->id;

        // 2. Pindahkan Generator Nomor Surat ke dalam Tata Persuratan
        DB::table('system_menu_sidebars')
            ->where(function($q) {
                $q->where('id', 115)
                  ->orWhere('route', 'admin.nomor-surat.index')
                  ->orWhere('name', 'like', '%Generator Nomor Surat%');
            })
            ->update([
                'parent_id'  => $tataPersuratanId,
                'order'      => 1,
                'updated_at' => now(),
            ]);

        // 3. Pindahkan Surat Tugas (Dinas Luar) ke dalam Tata Persuratan
        DB::table('system_menu_sidebars')
            ->where(function($q) {
                $q->where('id', 108)
                  ->orWhere('route', 'admin.surat-tugas.index')
                  ->orWhere('name', 'like', '%Surat Tugas (Dinas Luar)%');
            })
            ->update([
                'parent_id'  => $tataPersuratanId,
                'order'      => 2,
                'updated_at' => now(),
            ]);

        // 4. Update order anak-anak Tata Persuratan lainnya
        DB::table('system_menu_sidebars')
            ->where('route', 'admin.request-surat.user-index')
            ->update(['parent_id' => $tataPersuratanId, 'order' => 3, 'updated_at' => now()]);

        DB::table('system_menu_sidebars')
            ->where('route', 'admin.request-surat.mailbox')
            ->update(['parent_id' => $tataPersuratanId, 'order' => 4, 'updated_at' => now()]);

        DB::table('system_menu_sidebars')
            ->where('route', 'admin.disposisi-unit.index')
            ->update(['parent_id' => $tataPersuratanId, 'order' => 5, 'updated_at' => now()]);

        DB::table('system_menu_sidebars')
            ->where('route', 'admin.surat-edaran.index')
            ->update(['parent_id' => $tataPersuratanId, 'order' => 6, 'updated_at' => now()]);

        // 5. Update order menu-menu di bawah General Affair
        if ($gaMenu) {
            DB::table('system_menu_sidebars')->where('id', $tataPersuratanId)->update(['order' => 1]);
            DB::table('system_menu_sidebars')->where('route', 'admin.laporan-kegiatan-sdm.index')->update(['order' => 2]);
            DB::table('system_menu_sidebars')->where('route', 'admin.request-email.index')->update(['order' => 3]);
            DB::table('system_menu_sidebars')->where('route', 'users.request-email.index')->update(['order' => 4]);
            DB::table('system_menu_sidebars')->where('route', 'admin.peminjaman-ruangan.index')->update(['order' => 5]);
            DB::table('system_menu_sidebars')->where('route', 'admin.peminjaman-armada.index')->update(['order' => 6]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $gaMenu = DB::table('system_menu_sidebars')->where('id', 77)->first();
        if ($gaMenu) {
            DB::table('system_menu_sidebars')->where('route', 'admin.nomor-surat.index')->update(['parent_id' => $gaMenu->id, 'order' => 1]);
            DB::table('system_menu_sidebars')->where('route', 'admin.surat-tugas.index')->update(['parent_id' => $gaMenu->id, 'order' => 2]);
        }
    }
};
