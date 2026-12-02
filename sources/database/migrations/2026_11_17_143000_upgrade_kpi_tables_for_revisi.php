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
        Schema::table('kpi_unit_indikators', function (Blueprint $table) {
            // Level & Sasaran
            if (!Schema::hasColumn('kpi_unit_indikators', 'level_kpi')) {
                $table->string('level_kpi', 30)->default('unit')->after('master_indikator_id');
            }
            if (!Schema::hasColumn('kpi_unit_indikators', 'sasaran_strategis')) {
                $table->text('sasaran_strategis')->nullable()->after('level_kpi');
            }
            if (!Schema::hasColumn('kpi_unit_indikators', 'target_terkunci')) {
                $table->boolean('target_terkunci')->default(false)->after('bobot');
            }

            // Quarterly Breakdown: Q1
            if (!Schema::hasColumn('kpi_unit_indikators', 'target_q1')) {
                $table->double('target_q1')->nullable()->after('target_angka');
                $table->double('realisasi_q1')->nullable()->after('target_q1');
                $table->double('capaian_q1')->nullable()->after('realisasi_q1');
                $table->double('skor_q1')->nullable()->after('capaian_q1');
                $table->string('file_bukti_q1')->nullable()->after('skor_q1');
                $table->text('catatan_q1')->nullable()->after('file_bukti_q1');
                $table->string('status_q1', 30)->default('belum')->after('catatan_q1');
            }

            // Quarterly Breakdown: Q2
            if (!Schema::hasColumn('kpi_unit_indikators', 'target_q2')) {
                $table->double('target_q2')->nullable()->after('status_q1');
                $table->double('realisasi_q2')->nullable()->after('target_q2');
                $table->double('capaian_q2')->nullable()->after('realisasi_q2');
                $table->double('skor_q2')->nullable()->after('capaian_q2');
                $table->string('file_bukti_q2')->nullable()->after('skor_q2');
                $table->text('catatan_q2')->nullable()->after('file_bukti_q2');
                $table->string('status_q2', 30)->default('belum')->after('catatan_q2');
            }

            // Quarterly Breakdown: Q3
            if (!Schema::hasColumn('kpi_unit_indikators', 'target_q3')) {
                $table->double('target_q3')->nullable()->after('status_q2');
                $table->double('realisasi_q3')->nullable()->after('target_q3');
                $table->double('capaian_q3')->nullable()->after('realisasi_q3');
                $table->double('skor_q3')->nullable()->after('capaian_q3');
                $table->string('file_bukti_q3')->nullable()->after('skor_q3');
                $table->text('catatan_q3')->nullable()->after('file_bukti_q3');
                $table->string('status_q3', 30)->default('belum')->after('catatan_q3');
            }

            // Quarterly Breakdown: Q4
            if (!Schema::hasColumn('kpi_unit_indikators', 'target_q4')) {
                $table->double('target_q4')->nullable()->after('status_q3');
                $table->double('realisasi_q4')->nullable()->after('target_q4');
                $table->double('capaian_q4')->nullable()->after('realisasi_q4');
                $table->double('skor_q4')->nullable()->after('capaian_q4');
                $table->string('file_bukti_q4')->nullable()->after('skor_q4');
                $table->text('catatan_q4')->nullable()->after('file_bukti_q4');
                $table->string('status_q4', 30)->default('belum')->after('catatan_q4');
            }

            // Multi-tier Approval Workflow
            if (!Schema::hasColumn('kpi_unit_indikators', 'status_approval')) {
                $table->string('status_approval', 30)->default('draft')->after('status_monev');
            }
            if (!Schema::hasColumn('kpi_unit_indikators', 'validator_id')) {
                $table->unsignedBigInteger('validator_id')->nullable()->after('status_approval');
                $table->dateTime('validated_at')->nullable()->after('validator_id');
                $table->text('catatan_validasi')->nullable()->after('validated_at');
            }
            if (!Schema::hasColumn('kpi_unit_indikators', 'approver_id')) {
                $table->unsignedBigInteger('approver_id')->nullable()->after('catatan_validasi');
                $table->dateTime('approved_at')->nullable()->after('approver_id');
                $table->text('catatan_approval')->nullable()->after('approved_at');
            }

            // Monitoring & Evaluasi / RTL
            if (!Schema::hasColumn('kpi_unit_indikators', 'status_kinerja')) {
                $table->string('status_kinerja', 30)->default('on_track')->after('status_approval');
            }
            if (!Schema::hasColumn('kpi_unit_indikators', 'status_rtl')) {
                $table->string('status_rtl', 30)->default('belum')->after('status_kinerja');
                $table->date('target_selesai_rtl')->nullable()->after('status_rtl');
                $table->text('evaluasi_monev')->nullable()->after('target_selesai_rtl');
            }
        });

        // Audit Trail Persetujuan KPI
        if (!Schema::hasTable('kpi_approval_histories')) {
            Schema::create('kpi_approval_histories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('kpi_unit_indikator_id')->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('action', 50); // submit, verify, approve, request_revision, reject
                $table->string('from_status', 50)->nullable();
                $table->string('to_status', 50)->nullable();
                $table->text('catatan')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kpi_approval_histories');

        Schema::table('kpi_unit_indikators', function (Blueprint $table) {
            $cols = [
                'level_kpi', 'sasaran_strategis', 'target_terkunci',
                'target_q1', 'realisasi_q1', 'capaian_q1', 'skor_q1', 'file_bukti_q1', 'catatan_q1', 'status_q1',
                'target_q2', 'realisasi_q2', 'capaian_q2', 'skor_q2', 'file_bukti_q2', 'catatan_q2', 'status_q2',
                'target_q3', 'realisasi_q3', 'capaian_q3', 'skor_q3', 'file_bukti_q3', 'catatan_q3', 'status_q3',
                'target_q4', 'realisasi_q4', 'capaian_q4', 'skor_q4', 'file_bukti_q4', 'catatan_q4', 'status_q4',
                'status_approval', 'validator_id', 'validated_at', 'catatan_validasi',
                'approver_id', 'approved_at', 'catatan_approval',
                'status_kinerja', 'status_rtl', 'target_selesai_rtl', 'evaluasi_monev'
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('kpi_unit_indikators', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
