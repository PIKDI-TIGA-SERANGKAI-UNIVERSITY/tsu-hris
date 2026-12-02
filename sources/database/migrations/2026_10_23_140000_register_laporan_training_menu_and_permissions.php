<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Buat Permissions
        $perms = [
            'admin:training-laporan:view',
            'admin:training-laporan:export',
        ];

        foreach ($perms as $p) {
            Permission::firstOrCreate([
                'name'       => $p,
                'guard_name' => 'web',
            ]);
        }

        // 2. Assign ke Roles
        $roles = Role::whereIn('name', ['super admin hris', 'pikdi', 'admin hris testing'])->get();
        foreach ($roles as $r) {
            $r->givePermissionTo(Permission::whereIn('name', $perms)->get());
        }

        // 3. Register Submenu di system_menu_sidebars under TRAINING
        $parentTraining = DB::table('system_menu_sidebars')->where('id', 86)->first();
        if (!$parentTraining) {
            $parentTraining = DB::table('system_menu_sidebars')->where('name', 'TRAINING')->first();
        }

        $parentId = $parentTraining ? $parentTraining->id : 86;

        $existingMenu = DB::table('system_menu_sidebars')
            ->where('route', 'admin.training-laporan.index')
            ->first();

        if (!$existingMenu) {
            DB::table('system_menu_sidebars')->insert([
                'name'            => 'Laporan Realisasi RKAT',
                'icon'            => 'fas fa-file-invoice-dollar',
                'type'            => 'item',
                'route'           => 'admin.training-laporan.index',
                'permission_name' => 'admin:training-laporan:view',
                'parent_id'       => $parentId,
                'order'           => 5,
                'isactive'        => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('system_menu_sidebars')
            ->where('route', 'admin.training-laporan.index')
            ->delete();

        Permission::whereIn('name', [
            'admin:training-laporan:view',
            'admin:training-laporan:export',
        ])->delete();
    }
};
