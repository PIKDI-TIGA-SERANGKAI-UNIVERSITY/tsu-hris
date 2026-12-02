<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Update menu 53 to Mailbox Persuratan SDM
        DB::table('system_menu_sidebars')
            ->where('id', 53)
            ->update([
                'name'       => 'Mailbox Persuratan SDM',
                'icon'       => 'fas fa-mail-bulk',
                'route'      => 'admin.request-surat.mailbox',
                'updated_at' => now(),
            ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('system_menu_sidebars')
            ->where('id', 53)
            ->update([
                'name'       => 'Pengelolaan Surat',
                'icon'       => 'fas fa-envelope-open-text',
                'route'      => 'admin.request-surat.admin-index',
                'updated_at' => now(),
            ]);
    }
};
