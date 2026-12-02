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
        // 1. Buat role pimpinan universitas
        $roleRektor      = Role::firstOrCreate(['name' => 'rektor', 'guard_name' => 'web']);
        $roleWakilRektor = Role::firstOrCreate(['name' => 'wakil rektor', 'guard_name' => 'web']);

        // Hak akses dasar ESS (karena pimpinan juga merupakan pegawai/dosen)
        $basePimpinanEss = [
            'users:cuti:view', 'users:cuti:create', 'users:cuti:edit', 'users:cuti:delete',
            'users:izin:view', 'users:izin:create', 'users:izin:edit', 'users:izin:delete',
            'users:request-surat:view', 'users:request-surat:create',
            'admin:absensi-kegiatan:view',
            'admin:info-karyawan:view',
            'admin:slip-karyawan:view',
            'admin:pengembangan-sdm:view',
            'admin:peminjaman-ruangan:view', 'admin:peminjaman-ruangan:create',
            'admin:peminjaman-armada:view', 'admin:peminjaman-armada:create',
        ];

        // Hak akses pemantauan eksekutif (Executive Monitoring & Aggregates)
        $executiveMonitoring = [
            'admin:struktur-organisasi:view',
            'admin:rekap-absensi:view',
            'admin:kpi:view',
            'admin:survey:view',
            'admin:training:view',
            'admin:training-plan:view',
            'admin:training-laporan:view',
            'admin:training-laporan:export',
            // Approval penugasan / eskalasi kebijakan
            'users:approval-cuti:view',
            'users:approval-cuti:edit',
            'users:approval-izin:view',
            'users:approval-izin:edit',
        ];

        // Approval strategis RKAT SDM
        $rkatApproval = [
            'admin:rkat:view',
            'admin:rkat:approve',
        ];

        $pimpinanPermissions = array_unique(array_merge($basePimpinanEss, $executiveMonitoring, $rkatApproval));

        // 2. Sinkronisasi permissions untuk Rektor dan Wakil Rektor
        $roleRektor->syncPermissions($pimpinanPermissions);
        $roleWakilRektor->syncPermissions($pimpinanPermissions);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert
    }
};

