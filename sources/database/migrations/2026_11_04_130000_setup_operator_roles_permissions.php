<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Registrasi permission baru yang diperlukan
        $newPermissions = [
            'admin:nomor-surat:view',
            'admin:nomor-surat:create',
            'admin:nomor-surat:edit',
            'admin:nomor-surat:delete',
            'admin:surat-tugas:view',
            'admin:surat-tugas:create',
            'admin:surat-tugas:edit',
            'admin:surat-tugas:delete',
        ];

        foreach ($newPermissions as $pName) {
            Permission::firstOrCreate(['name' => $pName, 'guard_name' => 'web']);
        }

        // 2. Pasang permission_name pada menu General Affair di system_menu_sidebars
        DB::table('system_menu_sidebars')
            ->where('route', 'admin.nomor-surat.index')
            ->update(['permission_name' => 'admin:nomor-surat:view', 'updated_at' => now()]);

        DB::table('system_menu_sidebars')
            ->where('route', 'admin.surat-tugas.index')
            ->update(['permission_name' => 'admin:surat-tugas:view', 'updated_at' => now()]);

        // 3. Buat role operator terdelegasi
        $roleKeuangan = Role::firstOrCreate(['name' => 'staf keuangan', 'guard_name' => 'web']);
        $roleGA       = Role::firstOrCreate(['name' => 'staf general affair', 'guard_name' => 'web']);
        $roleRkat     = Role::firstOrCreate(['name' => 'operator rkat sdm', 'guard_name' => 'web']);
        $roleSDM      = Role::firstOrCreate(['name' => 'staf sdm', 'guard_name' => 'web']);
        $superAdmin   = Role::where('name', 'super admin hris')->first();

        // Base ESS permissions untuk seluruh operator sebagai pegawai
        $baseOperatorEss = [
            'users:cuti:view', 'users:cuti:create', 'users:cuti:edit', 'users:cuti:delete',
            'users:izin:view', 'users:izin:create', 'users:izin:edit', 'users:izin:delete',
            'users:lembur:view', 'users:lembur:create', 'users:lembur:edit', 'users:lembur:delete',
            'users:request-surat:view', 'users:request-surat:create',
            'admin:absensi-kegiatan:view',
            'admin:info-karyawan:view',
            'admin:slip-karyawan:view',
            'admin:pengembangan-sdm:view',
            'admin:training:view', 'admin:training-tna:view', 'admin:training-tna:create', 'admin:training-plan:view',
            'admin:survey:view', 'admin:survey:create', 'admin:survey:edit', 'admin:survey:delete',
            'admin:peminjaman-ruangan:view', 'admin:peminjaman-ruangan:create',
            'admin:peminjaman-armada:view', 'admin:peminjaman-armada:create',
            'admin:kpi:view', 'admin:kpi:create', 'admin:kpi:edit', 'admin:kpi:delete',
        ];

        // 4. Sinkronisasi STAF KEUANGAN (Payroll + Master Data Keuangan)
        $keuanganPerms = array_merge($baseOperatorEss, [
            // Operasional Payroll
            'admin:payroll:view', 'admin:payroll:create', 'admin:payroll:edit', 'admin:payroll:delete',
            'admin:honorarium:view', 'admin:honorarium:create', 'admin:honorarium:edit', 'admin:honorarium:delete',
            'admin:payroll-lembur:view', 'admin:payroll-lembur:create', 'admin:payroll-lembur:edit', 'admin:payroll-lembur:delete', 'admin:payroll-lembur:approve',
            // Master Data Keuangan
            'admin:master-gaji-pokok:view', 'admin:master-gaji-pokok:create', 'admin:master-gaji-pokok:edit', 'admin:master-gaji-pokok:delete',
            'admin:master-tarif-honorarium:view', 'admin:master-tarif-honorarium:create', 'admin:master-tarif-honorarium:edit', 'admin:master-tarif-honorarium:delete',
            'admin:master-tunjangan:view', 'admin:master-tunjangan:create', 'admin:master-tunjangan:edit', 'admin:master-tunjangan:delete',
            'admin:master-lembur:view', 'admin:master-lembur:create', 'admin:master-lembur:edit', 'admin:master-lembur:delete',
        ]);
        $roleKeuangan->syncPermissions($keuanganPerms);

        // 5. Sinkronisasi STAF GENERAL AFFAIR (GA)
        $gaPerms = array_merge($baseOperatorEss, [
            // Generator Nomor Surat & Surat Tugas
            'admin:nomor-surat:view', 'admin:nomor-surat:create', 'admin:nomor-surat:edit', 'admin:nomor-surat:delete',
            'admin:surat-tugas:view', 'admin:surat-tugas:create', 'admin:surat-tugas:edit', 'admin:surat-tugas:delete',
            'admin:persuratan-sdm:view', 'admin:persuratan-sdm:create', 'admin:persuratan-sdm:edit', 'admin:persuratan-sdm:delete',
            // Peminjaman & Approval Fasilitas
            'admin:peminjaman-ruangan:view', 'admin:peminjaman-ruangan:create', 'admin:peminjaman-ruangan:edit', 'admin:peminjaman-ruangan:delete',
            'admin:approval-ruangan:view', 'admin:approval-ruangan:create', 'admin:approval-ruangan:edit', 'admin:approval-ruangan:delete',
            'admin:peminjaman-armada:view', 'admin:peminjaman-armada:create', 'admin:peminjaman-armada:edit', 'admin:peminjaman-armada:delete',
            'admin:approval-armada:view', 'admin:approval-armada:create', 'admin:approval-armada:edit', 'admin:approval-armada:delete',
            // Master Data Fasilitas
            'admin:master-ruangan:view', 'admin:master-ruangan:create', 'admin:master-ruangan:edit', 'admin:master-ruangan:delete',
            'admin:master-armada:view', 'admin:master-armada:create', 'admin:master-armada:edit', 'admin:master-armada:delete',
        ]);
        $roleGA->syncPermissions($gaPerms);

        // 6. Sinkronisasi OPERATOR RKAT SDM
        $rkatPerms = array_merge($baseOperatorEss, [
            'admin:rkat:view', 'admin:rkat:create', 'admin:rkat:edit', 'admin:rkat:delete', 'admin:rkat:admin', 'admin:rkat:approve',
        ]);
        $roleRkat->syncPermissions($rkatPerms);

        // 7. Sinkronisasi STAF SDM (Owner Modul Kepegawaian)
        $sdmPerms = array_merge($baseOperatorEss, [
            // Data Karyawan & SOTK
            'admin:data-karyawan:view', 'admin:data-karyawan:create', 'admin:data-karyawan:edit', 'admin:data-karyawan:delete',
            'admin:struktur-organisasi:view', 'admin:struktur-organisasi:create', 'admin:struktur-organisasi:edit', 'admin:struktur-organisasi:delete',
            'admin:riwayat-jabatan:view', 'admin:riwayat-jabatan:create', 'admin:riwayat-jabatan:edit', 'admin:riwayat-jabatan:delete',
            // Kehadiran & Rekap SDM
            'admin:absensi:view', 'admin:absensi:create', 'admin:absensi:edit', 'admin:absensi:delete',
            'admin:rekap-absensi:view', 'admin:rekap-absensi:create', 'admin:rekap-absensi:edit', 'admin:rekap-absensi:delete',
            'admin:riwayat-absensi:view', 'admin:riwayat-absensi:create', 'admin:riwayat-absensi:edit', 'admin:riwayat-absensi:delete',
            'admin:riwayat-izincuti:view',
            'admin:riwayat-lembur:view', 'admin:riwayat-lembur:create', 'admin:riwayat-lembur:edit', 'admin:riwayat-lembur:delete',
            'admin:saldo-cuti:view', 'admin:saldo-cuti:create', 'admin:saldo-cuti:edit', 'admin:saldo-cuti:delete',
            // Pelatihan & Evaluasi
            'admin:training:view', 'admin:training:create', 'admin:training:edit', 'admin:training:delete',
            'admin:training-tna:view', 'admin:training-tna:create', 'admin:training-tna:edit', 'admin:training-tna:delete',
            'admin:training-plan:view', 'admin:training-plan:create', 'admin:training-plan:edit', 'admin:training-plan:delete',
            'admin:training-laporan:view', 'admin:training-laporan:export',
            'admin:survey:view', 'admin:survey:create', 'admin:survey:edit', 'admin:survey:delete',
            'admin:master-aspek-survey:view', 'admin:master-aspek-survey:create', 'admin:master-aspek-survey:edit', 'admin:master-aspek-survey:delete',
            // Payroll & Honorarium
            'admin:payroll:view', 'admin:payroll:create', 'admin:payroll:edit', 'admin:payroll:delete',
            'admin:honorarium:view', 'admin:honorarium:create', 'admin:honorarium:edit', 'admin:honorarium:delete',
            'admin:payroll-lembur:view', 'admin:payroll-lembur:create', 'admin:payroll-lembur:edit', 'admin:payroll-lembur:delete', 'admin:payroll-lembur:approve',
            // RKAT SDM
            'admin:rkat:view', 'admin:rkat:create', 'admin:rkat:edit', 'admin:rkat:delete', 'admin:rkat:admin', 'admin:rkat:approve',
            // Persuratan & Laporan SDM
            'admin:persuratan-sdm:view', 'admin:persuratan-sdm:create', 'admin:persuratan-sdm:edit', 'admin:persuratan-sdm:delete',
            'admin:laporan-kegiatan-sdm:view', 'admin:laporan-kegiatan-sdm:create', 'admin:laporan-kegiatan-sdm:edit', 'admin:laporan-kegiatan-sdm:delete',
            'admin:hr-policy:view', 'admin:hr-policy:create', 'admin:hr-policy:edit', 'admin:hr-policy:delete',
            // Seluruh Master Data SDM
            'admin:hari-libur:view', 'admin:hari-libur:create', 'admin:hari-libur:edit', 'admin:hari-libur:delete',
            'admin:master-cuti:view', 'admin:master-cuti:create', 'admin:master-cuti:edit', 'admin:master-cuti:delete',
            'admin:master-izin:view', 'admin:master-izin:create', 'admin:master-izin:edit', 'admin:master-izin:delete',
            'admin:master-status-karyawan:view', 'admin:master-status-karyawan:create', 'admin:master-status-karyawan:edit', 'admin:master-status-karyawan:delete',
            'admin:master-shift:view', 'admin:master-shift:create', 'admin:master-shift:edit', 'admin:master-shift:delete',
            'admin:master-komponen-presensi:view', 'admin:master-komponen-presensi:create', 'admin:master-komponen-presensi:edit', 'admin:master-komponen-presensi:delete',
            'admin:master-jabatan:view', 'admin:master-jabatan:create', 'admin:master-jabatan:edit', 'admin:master-jabatan:delete',
            'admin:master-unit:view', 'admin:master-unit:create', 'admin:master-unit:edit', 'admin:master-unit:delete',
            'admin:master-jenis-dokumen:view', 'admin:master-jenis-dokumen:create', 'admin:master-jenis-dokumen:edit', 'admin:master-jenis-dokumen:delete',
            'admin:master-jenis-surat:view', 'admin:master-jenis-surat:create', 'admin:master-jenis-surat:edit', 'admin:master-jenis-surat:delete',
            'admin:master-tanda-tangan:view', 'admin:master-tanda-tangan:create', 'admin:master-tanda-tangan:edit', 'admin:master-tanda-tangan:delete',
            'admin:master-gaji-pokok:view', 'admin:master-gaji-pokok:create', 'admin:master-gaji-pokok:edit', 'admin:master-gaji-pokok:delete',
            'admin:master-tarif-honorarium:view', 'admin:master-tarif-honorarium:create', 'admin:master-tarif-honorarium:edit', 'admin:master-tarif-honorarium:delete',
            'admin:master-tunjangan:view', 'admin:master-tunjangan:create', 'admin:master-tunjangan:edit', 'admin:master-tunjangan:delete',
            'admin:master-lembur:view', 'admin:master-lembur:create', 'admin:master-lembur:edit', 'admin:master-lembur:delete',
        ]);
        $roleSDM->syncPermissions($sdmPerms);

        // 8. Berikan permission baru juga ke Super Admin
        if ($superAdmin) {
            $superAdmin->givePermissionTo($newPermissions);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert
    }
};

