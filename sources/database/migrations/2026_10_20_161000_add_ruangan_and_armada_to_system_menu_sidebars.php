<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Mendaftarkan menu Master Ruangan & Master Armada ke Master Data (parent_id: 7)
     * dan Peminjaman Ruangan & Peminjaman Armada ke GENERAL AFFAIR (parent_id: 77).
     *
     * @return void
     */
    public function up()
    {
        // 1. MASTER RUANGAN di Master Data (parent_id: 7)
        if (!DB::table('system_menu_sidebars')->where('route', 'admin.master-ruangan.index')->exists()) {
            DB::table('system_menu_sidebars')->insert([
                'name'            => 'Master Ruangan',
                'icon'            => 'fas fa-door-open',
                'type'            => 'item',
                'route'           => 'admin.master-ruangan.index',
                'permission_name' => 'admin:master-ruangan:view',
                'parent_id'       => 7,
                'order'           => 65,
                'isactive'        => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }

        // 2. MASTER ARMADA di Master Data (parent_id: 7)
        if (!DB::table('system_menu_sidebars')->where('route', 'admin.master-armada.index')->exists()) {
            DB::table('system_menu_sidebars')->insert([
                'name'            => 'Master Armada',
                'icon'            => 'fas fa-car',
                'type'            => 'item',
                'route'           => 'admin.master-armada.index',
                'permission_name' => 'admin:master-armada:view',
                'parent_id'       => 7,
                'order'           => 66,
                'isactive'        => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }

        // 3. PEMINJAMAN RUANGAN di GENERAL AFFAIR (parent_id: 77)
        if (!DB::table('system_menu_sidebars')->where('route', 'admin.peminjaman-ruangan.index')->exists()) {
            DB::table('system_menu_sidebars')->insert([
                'name'            => 'Peminjaman Ruangan',
                'icon'            => 'fas fa-chalkboard-teacher',
                'type'            => 'item',
                'route'           => 'admin.peminjaman-ruangan.index',
                'permission_name' => 'admin:peminjaman-ruangan:view',
                'parent_id'       => 77,
                'order'           => 7,
                'isactive'        => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }

        // 4. PEMINJAMAN ARMADA di GENERAL AFFAIR (parent_id: 77)
        if (!DB::table('system_menu_sidebars')->where('route', 'admin.peminjaman-armada.index')->exists()) {
            DB::table('system_menu_sidebars')->insert([
                'name'            => 'Peminjaman Armada',
                'icon'            => 'fas fa-shuttle-van',
                'type'            => 'item',
                'route'           => 'admin.peminjaman-armada.index',
                'permission_name' => 'admin:peminjaman-armada:view',
                'parent_id'       => 77,
                'order'           => 8,
                'isactive'        => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }

        // Assign permission ke role admin / superadmin jika tabel permission aktif
        $permissions = [
            'admin:master-ruangan:view',
            'admin:master-armada:view',
            'admin:peminjaman-ruangan:view',
            'admin:peminjaman-armada:view',
        ];
        foreach ($permissions as $perm) {
            if (!DB::table('system_permissions')->where('name', $perm)->exists()) {
                DB::table('system_permissions')->insert([
                    'name'       => $perm,
                    'guard_name' => 'web',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('system_menu_sidebars')
            ->whereIn('route', [
                'admin.master-ruangan.index',
                'admin.master-armada.index',
                'admin.peminjaman-ruangan.index',
                'admin.peminjaman-armada.index',
            ])
            ->delete();

        DB::table('system_permissions')
            ->whereIn('name', [
                'admin:master-ruangan:view',
                'admin:master-armada:view',
                'admin:peminjaman-ruangan:view',
                'admin:peminjaman-armada:view',
            ])
            ->delete();
    }
};
