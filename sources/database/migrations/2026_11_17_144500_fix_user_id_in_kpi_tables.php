<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kpi_approval_histories', function (Blueprint $table) {
            $table->string('user_id', 50)->nullable()->change();
        });

        Schema::table('kpi_unit_indikators', function (Blueprint $table) {
            $table->string('validator_id', 50)->nullable()->change();
            $table->string('approver_id', 50)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kpi_approval_histories', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
        });

        Schema::table('kpi_unit_indikators', function (Blueprint $table) {
            $table->unsignedBigInteger('validator_id')->nullable()->change();
            $table->unsignedBigInteger('approver_id')->nullable()->change();
        });
    }
};
