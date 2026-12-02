<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tabel Training Needs Analysis (TNA)
        Schema::create('training_needs_analyses', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_tna', 50)->unique();
            $table->year('tahun')->default(date('Y'));
            $table->char('unit_id', 36)->nullable();
            $table->string('nama_pengusul', 150)->nullable();
            $table->string('target_peserta', 255); // Individu, jabatan, atau kelompok pegawai
            $table->string('kategori_kompetensi', 50)->default('Teknis'); // Teknis, Perilaku, Digital, Kepemimpinan
            $table->string('nama_kebutuhan', 255); // Topik kebutuhan pelatihan
            $table->string('sumber_kebutuhan', 100)->default('Assessment'); // Assessment, KPI, Usulan Atasan, Audit, Regulasi, Renstra
            $table->text('gap_kompetensi'); // Kondisi / kesenjangan saat ini
            $table->text('tujuan_pengembangan'); // Hasil yang ingin dicapai
            $table->string('rekomendasi_solusi', 50)->default('Training'); // Training, Coaching, Mentoring, Perbaikan Proses
            $table->enum('prioritas', ['Tinggi', 'Sedang', 'Rendah'])->default('Sedang');
            $table->integer('estimasi_peserta')->default(1);
            $table->decimal('estimasi_biaya', 15, 2)->default(0);
            $table->enum('status', ['Draft', 'Diajukan', 'Diverifikasi', 'Disetujui', 'Ditolak'])->default('Draft');
            $table->text('catatan_verifikasi')->nullable();
            $table->string('verified_by', 50)->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->string('created_by', 150)->nullable();
            $table->timestamps();

            $table->foreign('unit_id')->references('id')->on('master_units')->onDelete('set null');
        });

        // 2. Tabel Training Plan & Budget
        Schema::create('training_plans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_program', 50)->unique();
            $table->year('tahun')->default(date('Y'));
            $table->string('nama_program', 255);
            $table->unsignedBigInteger('tna_id')->nullable();
            $table->string('kategori_kompetensi', 50)->nullable();
            $table->text('tujuan_kompetensi')->nullable();
            $table->string('target_peserta', 255);
            $table->integer('estimasi_peserta')->default(1);
            $table->string('metode', 50)->default('Internal'); // Internal, Eksternal, Online, Workshop, Hybrid
            $table->string('penyelenggara', 150)->default('Internal TSU');
            $table->string('jadwal_rencana', 100)->nullable(); // e.g. "Q1 (Februari 2026)"
            $table->enum('kuartal', ['Q1', 'Q2', 'Q3', 'Q4'])->nullable();
            $table->decimal('estimasi_biaya', 15, 2)->default(0);
            $table->string('referensi_rkat', 255)->nullable();
            $table->text('indikator_keberhasilan')->nullable();
            $table->enum('status', ['Diusulkan', 'Direviu', 'Disetujui', 'Ditunda', 'Ditolak'])->default('Diusulkan');
            $table->text('catatan_persetujuan')->nullable();
            $table->string('approved_by', 50)->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->string('created_by', 150)->nullable();
            $table->timestamps();

            $table->foreign('tna_id')->references('id')->on('training_needs_analyses')->onDelete('set null');
        });

        // 3. Tambahkan field penghubung di tabel trainings jika belum ada
        if (Schema::hasTable('trainings')) {
            Schema::table('trainings', function (Blueprint $table) {
                if (!Schema::hasColumn('trainings', 'training_plan_id')) {
                    $table->unsignedBigInteger('training_plan_id')->nullable()->after('nama_training');
                }
                if (!Schema::hasColumn('trainings', 'tna_id')) {
                    $table->unsignedBigInteger('tna_id')->nullable()->after('training_plan_id');
                }
                if (!Schema::hasColumn('trainings', 'kategori')) {
                    $table->string('kategori', 50)->nullable()->after('nama_training');
                }
                if (!Schema::hasColumn('trainings', 'jenis')) {
                    $table->string('jenis', 50)->default('Internal')->after('kategori');
                }
                if (!Schema::hasColumn('trainings', 'biaya_realisasi')) {
                    $table->decimal('biaya_realisasi', 15, 2)->default(0)->after('lokasi');
                }
            });
        }

        // 4. Update / Registrasi Submenu di system_menu_sidebars
        // Cari parent TRAINING
        $parentTraining = DB::table('system_menu_sidebars')->where('id', 86)->first();
        if (!$parentTraining) {
            $parentTraining = DB::table('system_menu_sidebars')->where('name', 'TRAINING')->first();
        }

        $parentId = $parentTraining ? $parentTraining->id : 86;

        // Submenu 1: TNA
        $existingTna = DB::table('system_menu_sidebars')->where('route', 'admin.training-tna.index')->first();
        if (!$existingTna) {
            DB::table('system_menu_sidebars')->insert([
                'name'            => 'Training Needs Analysis (TNA)',
                'icon'            => 'fas fa-clipboard-list',
                'type'            => 'item',
                'route'           => 'admin.training-tna.index',
                'permission_name' => 'admin:training-tna:view',
                'parent_id'       => $parentId,
                'order'           => 1,
                'isactive'        => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }

        // Submenu 2: Training Plan & Budget
        $existingPlan = DB::table('system_menu_sidebars')->where('route', 'admin.training-plan.index')->first();
        if (!$existingPlan) {
            DB::table('system_menu_sidebars')->insert([
                'name'            => 'Training Plan & Budget',
                'icon'            => 'fas fa-calendar-alt',
                'type'            => 'item',
                'route'           => 'admin.training-plan.index',
                'permission_name' => 'admin:training-plan:view',
                'parent_id'       => $parentId,
                'order'           => 2,
                'isactive'        => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }

        // Submenu 3: Kegiatan Pelatihan (Update nama & order menu Input Training)
        DB::table('system_menu_sidebars')
            ->where('route', 'admin.training.index')
            ->update([
                'name'     => 'Kegiatan Pelatihan',
                'order'    => 3,
                'icon'     => 'fas fa-chalkboard-teacher',
                'updated_at' => now(),
            ]);

        // Submenu 4: Evaluasi Pelatihan (Update nama & order menu Survey Kepuasan)
        DB::table('system_menu_sidebars')
            ->where('route', 'admin.survey.pelatihan.index')
            ->update([
                'name'     => 'Evaluasi Pelatihan',
                'order'    => 4,
                'icon'     => 'fas fa-poll-h',
                'updated_at' => now(),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('system_menu_sidebars')->whereIn('route', [
            'admin.training-tna.index',
            'admin.training-plan.index',
        ])->delete();

        if (Schema::hasTable('trainings')) {
            Schema::table('trainings', function (Blueprint $table) {
                $columns = ['training_plan_id', 'tna_id', 'kategori', 'jenis', 'biaya_realisasi'];
                foreach ($columns as $col) {
                    if (Schema::hasColumn('trainings', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        Schema::dropIfExists('training_plans');
        Schema::dropIfExists('training_needs_analyses');
    }
};
