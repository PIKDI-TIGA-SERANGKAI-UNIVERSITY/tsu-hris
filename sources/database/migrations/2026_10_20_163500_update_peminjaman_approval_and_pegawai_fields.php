<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Update tipe pegawai_id dan approved_by ke string (UUID compatible)
     * dan tambahkan target_approval_id serta menu approval ruangan & armada.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('peminjaman_ruangans', function (Blueprint $table) {
            $table->string('pegawai_id', 50)->change();
            $table->string('approved_by', 50)->nullable()->change();
            if (!Schema::hasColumn('peminjaman_ruangans', 'target_approval_id')) {
                $table->string('target_approval_id', 50)->nullable()->after('catatan_pemohon');
            }
        });

        Schema::table('peminjaman_armadas', function (Blueprint $table) {
            $table->string('pegawai_id', 50)->change();
            $table->string('approved_by', 50)->nullable()->change();
            if (!Schema::hasColumn('peminjaman_armadas', 'target_approval_id')) {
                $table->string('target_approval_id', 50)->nullable()->after('catatan_pemohon');
            }
        });

        // Daftarkan Menu ke grup APPROVAL (parent_id: 83)
        if (!DB::table('system_menu_sidebars')->where('route', 'admin.approval-ruangan.index')->exists()) {
            DB::table('system_menu_sidebars')->insert([
                'name'            => 'Approval Peminjaman Ruangan',
                'icon'            => 'fas fa-chalkboard-teacher',
                'type'            => 'item',
                'route'           => 'admin.approval-ruangan.index',
                'permission_name' => 'admin:approval-ruangan:view',
                'parent_id'       => 83,
                'order'           => 5,
                'isactive'        => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }

        if (!DB::table('system_menu_sidebars')->where('route', 'admin.approval-armada.index')->exists()) {
            DB::table('system_menu_sidebars')->insert([
                'name'            => 'Approval Peminjaman Armada',
                'icon'            => 'fas fa-shuttle-van',
                'type'            => 'item',
                'route'           => 'admin.approval-armada.index',
                'permission_name' => 'admin:approval-armada:view',
                'parent_id'       => 83,
                'order'           => 6,
                'isactive'        => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }

        // Tambah Permissions
        foreach (['admin:approval-ruangan:view', 'admin:approval-armada:view'] as $perm) {
            if (!DB::table('system_permissions')->where('name', $perm)->exists()) {
                DB::table('system_permissions')->insert([
                    'name'       => $perm,
                    'guard_name' => 'web',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('system_menu_sidebars')
            ->whereIn('route', ['admin.approval-ruangan.index', 'admin.approval-armada.index'])
            ->delete();

        Schema::table('peminjaman_ruangans', function (Blueprint $table) {
            if (Schema::hasColumn('peminjaman_ruangans', 'target_approval_id')) {
                $table->dropColumn('target_approval_id');
            }
        });

        Schema::table('peminjaman_armadas', function (Blueprint $table) {
            if (Schema::hasColumn('peminjaman_armadas', 'target_approval_id')) {
                $table->dropColumn('target_approval_id');
            }
        });
    }
};
