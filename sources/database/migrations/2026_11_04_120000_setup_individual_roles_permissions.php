<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pastikan role dosen tetap dan dosen tidak tetap tersedia
        $roleDosenTetap = Role::firstOrCreate(['name' => 'dosen tetap', 'guard_name' => 'web']);
        $roleDosenTidakTetap = Role::firstOrCreate(['name' => 'dosen tidak tetap', 'guard_name' => 'web']);
        $roleTendik = Role::firstOrCreate(['name' => 'tendik', 'guard_name' => 'web']);
        $roleDosenLegacy = Role::where('name', 'dosen')->first();

        // Base permissions untuk seluruh Pegawai Individual (ESS)
        $basePermissions = [
            'admin:absensi-kegiatan:view',
            'users:izin:view',
            'users:izin:create',
            'users:izin:edit',
            'users:izin:delete',
            'users:request-surat:view',
            'users:request-surat:create',
            'admin:info-karyawan:view',
            'admin:slip-karyawan:view',
            'admin:pengembangan-sdm:view',
            'admin:training:view',
            'admin:training-tna:view',
            'admin:training-tna:create',
            'admin:training-plan:view',
            'admin:survey:view',
            'admin:survey:create',
            'admin:survey:edit',
            'admin:survey:delete',
            'admin:peminjaman-ruangan:view',
            'admin:peminjaman-ruangan:create',
            'admin:peminjaman-armada:view',
            'admin:peminjaman-armada:create',
            'admin:kpi:view',
            'admin:kpi:create',
            'admin:kpi:edit',
            'admin:kpi:delete',
        ];

        // Pastikan seluruh permission terdaftar di database
        foreach ($basePermissions as $permName) {
            Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
        }

        $cutiPermissions = [
            'users:cuti:view',
            'users:cuti:create',
            'users:cuti:edit',
            'users:cuti:delete',
        ];
        foreach ($cutiPermissions as $permName) {
            Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
        }

        $lemburPermissions = [
            'users:lembur:view',
            'users:lembur:create',
            'users:lembur:edit',
            'users:lembur:delete',
        ];
        foreach ($lemburPermissions as $permName) {
            Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
        }

        // 1. Dosen Tetap (DT): Base + Cuti (Tanpa Lembur)
        $dosenTetapPermissions = array_merge($basePermissions, $cutiPermissions);
        $roleDosenTetap->syncPermissions($dosenTetapPermissions);

        // Update juga legacy dosen role agar selaras jika masih ada kode yang merujuk
        if ($roleDosenLegacy) {
            $roleDosenLegacy->syncPermissions($dosenTetapPermissions);
        }

        // 2. Dosen Tidak Tetap (DNT): Base saja (Tanpa Cuti & Tanpa Lembur)
        $roleDosenTidakTetap->syncPermissions($basePermissions);

        // 3. Tendik (TD): Base + Cuti + Lembur (Bersih dari RKAT & Approval Admin)
        $tendikPermissions = array_merge($basePermissions, $cutiPermissions, $lemburPermissions);
        $roleTendik->syncPermissions($tendikPermissions);

        // Migrasikan user yang saat ini memiliki role 'dosen' (semuanya PKWTT) ke 'dosen tetap'
        if ($roleDosenLegacy) {
            foreach ($roleDosenLegacy->users as $u) {
                if (!$u->hasRole('dosen tetap')) {
                    $u->assignRole('dosen tetap');
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert role assignments if necessary
    }
};

