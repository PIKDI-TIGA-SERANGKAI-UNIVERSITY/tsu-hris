<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $parentKpiId = 63; // Key Performance Indicators

        // 1. Create or get sub-folder "KPI Unit" under Parent 63
        $kpiUnit = DB::table('system_menu_sidebars')->where('parent_id', $parentKpiId)->where('name', 'KPI Unit')->first();
        if (!$kpiUnit) {
            $kpiUnitId = DB::table('system_menu_sidebars')->insertGetId([
                'name'            => 'KPI Unit',
                'icon'            => 'fas fa-building',
                'type'            => 'item',
                'route'           => '#',
                'permission_name' => 'admin:kpi:view',
                'parent_id'       => $parentKpiId,
                'order'           => 1,
                'isactive'        => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        } else {
            $kpiUnitId = $kpiUnit->id;
            DB::table('system_menu_sidebars')->where('id', $kpiUnitId)->update([
                'icon'       => 'fas fa-building',
                'order'      => 1,
                'updated_at' => now(),
            ]);
        }

        // 2. Reparent the 6 unit submenus to KPI Unit
        DB::table('system_menu_sidebars')->where('route', 'admin.kpi.dashboard.index')->update([
            'parent_id'  => $kpiUnitId,
            'name'       => 'Dashboard',
            'order'      => 1,
            'updated_at' => now(),
        ]);

        DB::table('system_menu_sidebars')->where('route', 'admin.kpi.perencanaan.index')->update([
            'parent_id'  => $kpiUnitId,
            'name'       => 'Perencanaan',
            'order'      => 2,
            'updated_at' => now(),
        ]);

        DB::table('system_menu_sidebars')->where('route', 'admin.kpi.realisasi.index')->update([
            'parent_id'  => $kpiUnitId,
            'name'       => 'Rekap Realisasi',
            'order'      => 3,
            'updated_at' => now(),
        ]);

        DB::table('system_menu_sidebars')->where('route', 'admin.kpi.approval.index')->update([
            'parent_id'  => $kpiUnitId,
            'name'       => 'Validasi & Persetujuan',
            'order'      => 4,
            'updated_at' => now(),
        ]);

        DB::table('system_menu_sidebars')->where('route', 'admin.kpi.monitoring.index')->update([
            'parent_id'  => $kpiUnitId,
            'name'       => 'Monitoring & Evaluasi',
            'order'      => 5,
            'updated_at' => now(),
        ]);

        DB::table('system_menu_sidebars')->where('route', 'admin.kpi.laporan.index')->update([
            'parent_id'  => $kpiUnitId,
            'name'       => 'Laporan KPI',
            'order'      => 6,
            'updated_at' => now(),
        ]);

        // 3. Create or get sub-folder "KPI Individu" under Parent 63
        $kpiIndividu = DB::table('system_menu_sidebars')->where('parent_id', $parentKpiId)->where('name', 'KPI Individu')->first();
        if (!$kpiIndividu) {
            $kpiIndividuId = DB::table('system_menu_sidebars')->insertGetId([
                'name'            => 'KPI Individu',
                'icon'            => 'fas fa-user-tie',
                'type'            => 'item',
                'route'           => '#',
                'permission_name' => 'admin:kpi:view',
                'parent_id'       => $parentKpiId,
                'order'           => 2,
                'isactive'        => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        } else {
            $kpiIndividuId = $kpiIndividu->id;
            DB::table('system_menu_sidebars')->where('id', $kpiIndividuId)->update([
                'icon'       => 'fas fa-user-tie',
                'order'      => 2,
                'updated_at' => now(),
            ]);
        }

        // 4. Add "KPI Saya" and "KPI Pegawai" under KPI Individu
        $kpiSaya = DB::table('system_menu_sidebars')->where('route', 'admin.kpi.individu.saya.index')->first();
        if (!$kpiSaya) {
            DB::table('system_menu_sidebars')->insert([
                'name'            => 'KPI Saya',
                'icon'            => 'fas fa-user-check',
                'type'            => 'item',
                'route'           => 'admin.kpi.individu.saya.index',
                'permission_name' => 'admin:kpi:view',
                'parent_id'       => $kpiIndividuId,
                'order'           => 1,
                'isactive'        => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        } else {
            DB::table('system_menu_sidebars')->where('id', $kpiSaya->id)->update([
                'parent_id'  => $kpiIndividuId,
                'order'      => 1,
                'updated_at' => now(),
            ]);
        }

        $kpiPegawai = DB::table('system_menu_sidebars')->where('route', 'admin.kpi.individu.pegawai.index')->first();
        if (!$kpiPegawai) {
            DB::table('system_menu_sidebars')->insert([
                'name'            => 'KPI Pegawai',
                'icon'            => 'fas fa-users-cog',
                'type'            => 'item',
                'route'           => 'admin.kpi.individu.pegawai.index',
                'permission_name' => 'admin:kpi:view',
                'parent_id'       => $kpiIndividuId,
                'order'           => 2,
                'isactive'        => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        } else {
            DB::table('system_menu_sidebars')->where('id', $kpiPegawai->id)->update([
                'parent_id'  => $kpiIndividuId,
                'order'      => 2,
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $parentKpiId = 63;

        // Reparent 6 unit menus back to 63
        DB::table('system_menu_sidebars')->where('route', 'admin.kpi.dashboard.index')->update(['parent_id' => $parentKpiId, 'name' => 'Dashboard KPI', 'order' => 1]);
        DB::table('system_menu_sidebars')->where('route', 'admin.kpi.perencanaan.index')->update(['parent_id' => $parentKpiId, 'name' => 'Perencanaan KPI', 'order' => 2]);
        DB::table('system_menu_sidebars')->where('route', 'admin.kpi.realisasi.index')->update(['parent_id' => $parentKpiId, 'name' => 'Input dan Realisasi KPI', 'order' => 3]);
        DB::table('system_menu_sidebars')->where('route', 'admin.kpi.approval.index')->update(['parent_id' => $parentKpiId, 'name' => 'Validasi dan Persetujuan', 'order' => 4]);
        DB::table('system_menu_sidebars')->where('route', 'admin.kpi.monitoring.index')->update(['parent_id' => $parentKpiId, 'name' => 'Monitoring & Evaluasi', 'order' => 5]);
        DB::table('system_menu_sidebars')->where('route', 'admin.kpi.laporan.index')->update(['parent_id' => $parentKpiId, 'name' => 'Laporan KPI', 'order' => 6]);

        // Delete KPI Individu items & folders
        DB::table('system_menu_sidebars')->where('route', 'admin.kpi.individu.saya.index')->delete();
        DB::table('system_menu_sidebars')->where('route', 'admin.kpi.individu.pegawai.index')->delete();
        DB::table('system_menu_sidebars')->where('name', 'KPI Unit')->where('parent_id', $parentKpiId)->delete();
        DB::table('system_menu_sidebars')->where('name', 'KPI Individu')->where('parent_id', $parentKpiId)->delete();
    }
};
