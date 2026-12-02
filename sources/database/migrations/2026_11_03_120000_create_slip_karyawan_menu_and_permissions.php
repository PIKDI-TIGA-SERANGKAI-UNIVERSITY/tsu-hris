<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Buat permission admin:slip-karyawan:view
        $perm = Permission::firstOrCreate([
            'name'       => 'admin:slip-karyawan:view',
            'guard_name' => 'web',
        ]);

        // 2. Berikan permission ke semua role (karena menu ini untuk Dosen, Tendik, & Admin)
        $allRoles = Role::all();
        foreach ($allRoles as $role) {
            if (!$role->hasPermissionTo('admin:slip-karyawan:view')) {
                $role->givePermissionTo('admin:slip-karyawan:view');
            }
        }

        // 3. Tambahkan menu Slip Karyawan di bawah Info Karyawan (parent_id: null, order: -97)
        $existing = DB::table('system_menu_sidebars')->where('route', 'admin.slip-karyawan.index')->first();
        if (!$existing) {
            DB::table('system_menu_sidebars')->insert([
                'name'            => 'Slip Karyawan',
                'icon'            => 'fas fa-receipt',
                'type'            => 'item',
                'route'           => 'admin.slip-karyawan.index',
                'permission_name' => 'admin:slip-karyawan:view',
                'parent_id'       => null,
                'order'           => -97,
                'isactive'        => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        } else {
            DB::table('system_menu_sidebars')->where('id', $existing->id)->update([
                'name'            => 'Slip Karyawan',
                'icon'            => 'fas fa-receipt',
                'parent_id'       => null,
                'order'           => -97,
                'isactive'        => 1,
                'permission_name' => 'admin:slip-karyawan:view',
                'updated_at'      => now(),
            ]);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('system_menu_sidebars')->where('route', 'admin.slip-karyawan.index')->delete();

        $perm = Permission::where('name', 'admin:slip-karyawan:view')->first();
        if ($perm) {
            $perm->delete();
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
};

