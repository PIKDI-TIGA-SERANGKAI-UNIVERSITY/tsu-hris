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
        // 1. Tambah menu Generator Nomor Surat di bawah GENERAL AFFAIR (ID 77)
        DB::table('system_menu_sidebars')->updateOrInsert(
            ['route' => 'admin.nomor-surat.index'],
            [
                'id'              => 115,
                'name'            => 'Generator Nomor Surat',
                'icon'            => 'fas fa-hashtag',
                'type'            => 'item',
                'route'           => 'admin.nomor-surat.index',
                'permission_name' => null,
                'parent_id'       => 77, // Rumpun GENERAL AFFAIR
                'order'           => 1,
                'isactive'        => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]
        );

        // 2. Pindahkan Surat Tugas (Dinas Luar) (ID 108) ke bawah GENERAL AFFAIR (ID 77) agar dipusatkan
        DB::table('system_menu_sidebars')->where('id', 108)->update([
            'parent_id'  => 77,
            'order'      => 2,
            'updated_at' => now(),
        ]);

        // 3. Tata ulang order menu lainnya di GENERAL AFFAIR
        DB::table('system_menu_sidebars')->where('id', 52)->update(['order' => 3]);  // Tata Persuratan
        DB::table('system_menu_sidebars')->where('id', 78)->update(['order' => 4]);  // Laporan Kegiatan SDM
        DB::table('system_menu_sidebars')->where('id', 110)->update(['order' => 5]); // Pengelolaan Request Email
        DB::table('system_menu_sidebars')->where('id', 111)->update(['order' => 6]); // Pengajuan Akun Email
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('system_menu_sidebars')->where('id', 115)->delete();
        DB::table('system_menu_sidebars')->where('id', 108)->update([
            'parent_id' => 29,
            'order'     => 5,
        ]);
    }
};
