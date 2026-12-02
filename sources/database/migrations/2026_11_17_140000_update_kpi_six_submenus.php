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
        $parentId = 63; // Key Performance Indicators parent

        $submenus = [
            [
                'id'              => 64,
                'name'            => 'Dashboard KPI',
                'icon'            => 'fas fa-tachometer-alt',
                'route'           => 'admin.kpi.dashboard.index',
                'order'           => 1,
            ],
            [
                'id'              => 65,
                'name'            => 'Perencanaan KPI',
                'icon'            => 'fas fa-tasks',
                'route'           => 'admin.kpi.perencanaan.index',
                'order'           => 2,
            ],
            [
                'name'            => 'Input dan Realisasi KPI',
                'icon'            => 'fas fa-edit',
                'route'           => 'admin.kpi.realisasi.index',
                'order'           => 3,
            ],
            [
                'name'            => 'Validasi dan Persetujuan',
                'icon'            => 'fas fa-check-double',
                'route'           => 'admin.kpi.approval.index',
                'order'           => 4,
            ],
            [
                'id'              => 66,
                'name'            => 'Monitoring & Evaluasi',
                'icon'            => 'fas fa-clipboard-check',
                'route'           => 'admin.kpi.monitoring.index',
                'order'           => 5,
            ],
            [
                'name'            => 'Laporan KPI',
                'icon'            => 'fas fa-file-invoice',
                'route'           => 'admin.kpi.laporan.index',
                'order'           => 6,
            ],
        ];

        foreach ($submenus as $sm) {
            $existing = DB::table('system_menu_sidebars')
                ->where(function ($q) use ($sm) {
                    if (isset($sm['id'])) {
                        $q->where('id', $sm['id']);
                    } else {
                        $q->where('route', $sm['route']);
                    }
                })
                ->first();

            if ($existing) {
                DB::table('system_menu_sidebars')->where('id', $existing->id)->update([
                    'parent_id'       => $parentId,
                    'name'            => $sm['name'],
                    'icon'            => $sm['icon'],
                    'route'           => $sm['route'],
                    'order'           => $sm['order'],
                    'permission_name' => 'admin:kpi:view',
                    'isactive'        => 1,
                    'updated_at'      => now(),
                ]);
            } else {
                DB::table('system_menu_sidebars')->insert([
                    'parent_id'       => $parentId,
                    'name'            => $sm['name'],
                    'icon'            => $sm['icon'],
                    'type'            => 'item',
                    'route'           => $sm['route'],
                    'permission_name' => 'admin:kpi:view',
                    'order'           => $sm['order'],
                    'isactive'        => 1,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('system_menu_sidebars')->whereIn('route', [
            'admin.kpi.realisasi.index',
            'admin.kpi.approval.index',
            'admin.kpi.laporan.index',
        ])->delete();

        DB::table('system_menu_sidebars')->where('id', 65)->update([
            'name'  => 'Data KPI (Unit Kerja)',
            'icon'  => 'fas fa-sitemap',
            'route' => 'admin.kpi.cascading.index',
            'order' => 2,
        ]);

        DB::table('system_menu_sidebars')->where('id', 66)->update([
            'order' => 3,
        ]);
    }
};
