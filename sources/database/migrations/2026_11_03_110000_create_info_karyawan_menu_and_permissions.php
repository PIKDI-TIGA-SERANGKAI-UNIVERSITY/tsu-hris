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
        // 1. Buat permission admin:info-karyawan:view
        $perm = Permission::firstOrCreate([
            'name'       => 'admin:info-karyawan:view',
            'guard_name' => 'web',
        ]);

        // 2. Berikan permission ke seluruh role (karena menu ini untuk Dosen, Tendik, Civitas, & Admin)
        $allRoles = Role::all();
        foreach ($allRoles as $role) {
            if (!$role->hasPermissionTo('admin:info-karyawan:view')) {
                $role->givePermissionTo('admin:info-karyawan:view');
            }
        }

        // 3. Tambahkan menu Info Karyawan di bawah DASHBOARD (parent_id: null, order: -98)
        $existing = DB::table('system_menu_sidebars')->where('route', 'admin.info-karyawan.index')->first();
        if (!$existing) {
            DB::table('system_menu_sidebars')->insert([
                'name'            => 'Info Karyawan',
                'icon'            => 'fas fa-id-card-alt',
                'type'            => 'item',
                'route'           => 'admin.info-karyawan.index',
                'permission_name' => 'admin:info-karyawan:view',
                'parent_id'       => null,
                'order'           => -98,
                'isactive'        => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        } else {
            DB::table('system_menu_sidebars')->where('id', $existing->id)->update([
                'name'            => 'Info Karyawan',
                'icon'            => 'fas fa-id-card-alt',
                'parent_id'       => null,
                'order'           => -98,
                'isactive'        => 1,
                'permission_name' => 'admin:info-karyawan:view',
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
        DB::table('system_menu_sidebars')->where('route', 'admin.info-karyawan.index')->delete();

        $perm = Permission::where('name', 'admin:info-karyawan:view')->first();
        if ($perm) {
            $perm->delete();
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
};

