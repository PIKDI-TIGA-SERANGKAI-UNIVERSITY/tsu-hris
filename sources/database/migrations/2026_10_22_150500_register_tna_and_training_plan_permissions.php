<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        $mods = ['admin:training-tna', 'admin:training-plan'];
        $actions = ['view', 'create', 'edit', 'delete'];

        foreach ($mods as $m) {
            foreach ($actions as $a) {
                Permission::firstOrCreate([
                    'name'       => "{$m}:{$a}",
                    'guard_name' => 'web',
                ]);
            }
        }

        $adminPerms = Permission::where('name', 'like', 'admin:training-%')->get();

        $roles = Role::whereIn('name', ['super admin hris', 'pikdi', 'admin hris testing', 'dosen', 'tendik'])->get();
        foreach ($roles as $r) {
            if (in_array($r->name, ['super admin hris', 'pikdi', 'admin hris testing'])) {
                $r->givePermissionTo($adminPerms);
            } else {
                $r->givePermissionTo(Permission::whereIn('name', [
                    'admin:training-tna:view',
                    'admin:training-tna:create',
                    'admin:training-plan:view',
                ])->get());
            }
        }
    }

    public function down(): void
    {
        // No-op
    }
};
