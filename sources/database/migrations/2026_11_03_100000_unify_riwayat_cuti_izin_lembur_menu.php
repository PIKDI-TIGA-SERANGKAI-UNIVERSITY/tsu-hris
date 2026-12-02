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
        // 1. Update menu ID 17 menjadi "Riwayat Cuti, Izin & Lembur"
        DB::table('system_menu_sidebars')->where('id', 17)->update([
            'name'            => 'Riwayat Cuti, Izin & Lembur',
            'route'           => 'admin.riwayat-izincuti.index',
            'icon'            => 'fas fa-history',
            'permission_name' => 'admin:riwayat-izincuti:view',
            'order'           => 7,
            'isactive'        => 1,
            'updated_at'      => now(),
        ]);

        // 2. Nonaktifkan menu ID 82 (Riwayat Izin) dan ID 19 (Riwayat Lembur)
        DB::table('system_menu_sidebars')->where('id', 82)->update([
            'isactive'   => 0,
            'updated_at' => now(),
        ]);

        DB::table('system_menu_sidebars')->where('id', 19)->update([
            'isactive'   => 0,
            'updated_at' => now(),
        ]);

        // 3. Pastikan permission admin:riwayat-izincuti:view tersedia dan tersinkronisasi ke role yang berwenang
        try {
            $permRiwayat = Permission::firstOrCreate([
                'name'       => 'admin:riwayat-izincuti:view',
                'guard_name' => 'web',
            ]);

            $rolesWithLembur = Role::whereHas('permissions', function ($q) {
                $q->where('name', 'admin:riwayat-lembur:view');
            })->get();

            foreach ($rolesWithLembur as $role) {
                if (!$role->hasPermissionTo('admin:riwayat-izincuti:view')) {
                    $role->givePermissionTo('admin:riwayat-izincuti:view');
                }
            }

            // Berikan juga ke super admin & admin hris testing jika belum
            foreach (['super admin hris', 'admin hris testing'] as $roleName) {
                $r = Role::where('name', $roleName)->first();
                if ($r && !$r->hasPermissionTo('admin:riwayat-izincuti:view')) {
                    $r->givePermissionTo('admin:riwayat-izincuti:view');
                }
            }

            app()[PermissionRegistrar::class]->forgetCachedPermissions();
        } catch (\Exception $e) {
            // Abaikan jika Spatie permission table belum siap
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('system_menu_sidebars')->where('id', 17)->update([
            'name'            => 'Riwayat Cuti',
            'route'           => 'admin.riwayat-izincuti.cuti',
            'icon'            => 'fas fa-calendar-minus',
            'permission_name' => 'admin:riwayat-izincuti:view',
            'order'           => 7,
            'isactive'        => 1,
            'updated_at'      => now(),
        ]);

        DB::table('system_menu_sidebars')->where('id', 82)->update([
            'isactive'   => 1,
            'updated_at' => now(),
        ]);

        DB::table('system_menu_sidebars')->where('id', 19)->update([
            'isactive'   => 1,
            'updated_at' => now(),
        ]);

        try {
            app()[PermissionRegistrar::class]->forgetCachedPermissions();
        } catch (\Exception $e) {
            // Ignore
        }
    }
};

