<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Buat role struktural akademik & unit
        $roleKaprodi    = Role::firstOrCreate(['name' => 'kaprodi', 'guard_name' => 'web']);
        $roleDekan      = Role::firstOrCreate(['name' => 'dekan', 'guard_name' => 'web']);
        $roleKepalaUnit = Role::firstOrCreate(['name' => 'kepala unit', 'guard_name' => 'web']);

        $roleDosenTetap = Role::where('name', 'dosen tetap')->first();
        $roleTendik     = Role::where('name', 'tendik')->first();

        $dosenTetapPerms = $roleDosenTetap ? $roleDosenTetap->permissions->pluck('name')->toArray() : [];
        $tendikPerms     = $roleTendik ? $roleTendik->permissions->pluck('name')->toArray() : [];

        // 2. KAPRODI (Mewarisi Dosen Tetap + Approval Cuti & Izin Dosen)
        $kaprodiPerms = array_unique(array_merge($dosenTetapPerms, [
            'users:approval-cuti:view',
            'users:approval-cuti:create',
            'users:approval-cuti:edit',
            'users:approval-cuti:delete',
            'users:approval-izin:view',
            'users:approval-izin:create',
            'users:approval-izin:edit',
            'users:approval-izin:delete',
        ]));
        $roleKaprodi->syncPermissions($kaprodiPerms);

        // 3. DEKAN (Mewarisi Dosen Tetap + Monitoring / Approval Eskalasi Fakultas)
        $dekanPerms = array_unique(array_merge($dosenTetapPerms, [
            'users:approval-cuti:view',
            'users:approval-cuti:edit',
            'users:approval-izin:view',
            'users:approval-izin:edit',
        ]));
        $roleDekan->syncPermissions($dekanPerms);

        // 4. KEPALA UNIT (Mewarisi Tendik + Approval Cuti, Izin & Lembur Bawahan Unit)
        $kepalaUnitPerms = array_unique(array_merge($tendikPerms, [
            'users:approval-cuti:view',
            'users:approval-cuti:create',
            'users:approval-cuti:edit',
            'users:approval-cuti:delete',
            'users:approval-izin:view',
            'users:approval-izin:create',
            'users:approval-izin:edit',
            'users:approval-izin:delete',
            'users:approval-lembur:view',
            'users:approval-lembur:create',
            'users:approval-lembur:edit',
            'users:approval-lembur:delete',
        ]));
        $roleKepalaUnit->syncPermissions($kepalaUnitPerms);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert
    }
};

