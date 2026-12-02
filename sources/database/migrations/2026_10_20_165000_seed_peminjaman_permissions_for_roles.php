<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        $modules = [
            'admin:master-ruangan',
            'admin:master-armada',
            'admin:peminjaman-ruangan',
            'admin:peminjaman-armada',
            'admin:approval-ruangan',
            'admin:approval-armada',
        ];

        $actions = ['view', 'create', 'edit', 'delete'];

        foreach ($modules as $mod) {
            foreach ($actions as $act) {
                Permission::firstOrCreate([
                    'name'       => "{$mod}:{$act}",
                    'guard_name' => 'web',
                ]);
            }
        }

        $allPerms = Permission::where(function ($q) {
            $q->where('name', 'like', 'admin:%ruangan%')
              ->orWhere('name', 'like', 'admin:%armada%');
        })->get();

        $superAdmin   = Role::where('name', 'super admin hris')->first();
        $pikdi        = Role::where('name', 'pikdi')->first();
        $adminTesting = Role::where('name', 'admin hris testing')->first();
        $dosen        = Role::where('name', 'dosen')->first();
        $tendik       = Role::where('name', 'tendik')->first();

        if ($superAdmin) {
            $superAdmin->givePermissionTo($allPerms);
        }
        if ($pikdi) {
            $pikdi->givePermissionTo($allPerms);
        }
        if ($adminTesting) {
            $adminTesting->givePermissionTo($allPerms);
        }

        $userPerms = Permission::whereIn('name', [
            'admin:peminjaman-ruangan:view',
            'admin:peminjaman-ruangan:create',
            'admin:peminjaman-armada:view',
            'admin:peminjaman-armada:create',
        ])->get();

        if ($dosen) {
            $dosen->givePermissionTo($userPerms);
        }
        if ($tendik) {
            $tendik->givePermissionTo($userPerms);
        }
    }

    public function down(): void
    {
        // No-op rollback to avoid breaking existing permission associations
    }
};
