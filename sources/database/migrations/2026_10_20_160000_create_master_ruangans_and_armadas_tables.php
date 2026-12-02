<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tahap 4: Kerumahtanggaan - Master Ruangan, Master Armada, Peminjaman Ruangan & Peminjaman Armada
     *
     * @return void
     */
    public function up()
    {
        // 1. MASTER RUANGAN KAMPUS
        if (!Schema::hasTable('master_ruangans')) {
            Schema::create('master_ruangans', function (Blueprint $table) {
                $table->id();
                $table->string('kode_ruangan', 50)->unique();
                $table->string('nama_ruangan', 150);
                $table->string('gedung', 100)->nullable();
                $table->string('lantai', 50)->nullable();
                $table->integer('kapasitas')->default(0);
                $table->text('fasilitas')->nullable();
                $table->string('foto', 255)->nullable();
                $table->text('keterangan')->nullable();
                $table->boolean('is_active')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        // 2. MASTER ARMADA KENDARAAN KAMPUS
        if (!Schema::hasTable('master_armadas')) {
            Schema::create('master_armadas', function (Blueprint $table) {
                $table->id();
                $table->string('kode_armada', 50)->unique();
                $table->string('nama_kendaraan', 150);
                $table->string('nomor_polisi', 50);
                $table->string('jenis_kendaraan', 50)->default('MPV'); // MPV, Minibus, Bus, Sedan, Pickup, dll.
                $table->integer('kapasitas_penumpang')->default(4);
                $table->string('kondisi', 50)->default('siap_pakai'); // siap_pakai, perbaikan, tidak_layak
                $table->string('foto', 255)->nullable();
                $table->text('keterangan')->nullable();
                $table->boolean('is_active')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        // 3. TRANSAKSI PEMINJAMAN RUANGAN
        if (!Schema::hasTable('peminjaman_ruangans')) {
            Schema::create('peminjaman_ruangans', function (Blueprint $table) {
                $table->id();
                $table->string('nomor_tiket', 50)->unique();
                $table->unsignedBigInteger('pegawai_id');
                $table->unsignedBigInteger('unit_id')->nullable();
                $table->unsignedBigInteger('ruangan_id');
                $table->string('nama_kegiatan', 255);
                $table->date('tanggal_mulai');
                $table->time('jam_mulai');
                $table->date('tanggal_selesai');
                $table->time('jam_selesai');
                $table->integer('jumlah_peserta')->default(1);
                $table->text('fasilitas_tambahan')->nullable();
                $table->string('dokumen_pendukung', 255)->nullable();
                $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'selesai', 'dibatalkan'])->default('menunggu');
                $table->text('catatan_pemohon')->nullable();
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->dateTime('approved_at')->nullable();
                $table->text('catatan_approval')->nullable();
                $table->timestamps();

                $table->index(['tanggal_mulai', 'tanggal_selesai', 'ruangan_id', 'status'], 'idx_peminjaman_ruang_flt');
            });
        }

        // 4. TRANSAKSI PEMINJAMAN ARMADA KENDARAAN
        if (!Schema::hasTable('peminjaman_armadas')) {
            Schema::create('peminjaman_armadas', function (Blueprint $table) {
                $table->id();
                $table->string('nomor_tiket', 50)->unique();
                $table->unsignedBigInteger('pegawai_id');
                $table->unsignedBigInteger('unit_id')->nullable();
                $table->unsignedBigInteger('armada_id');
                $table->string('tujuan', 255);
                $table->text('keperluan');
                $table->date('tanggal_berangkat');
                $table->time('jam_berangkat');
                $table->date('tanggal_kembali');
                $table->time('jam_kembali');
                $table->integer('jumlah_penumpang')->default(1);
                $table->enum('opsi_driver', ['lepas_kunci', 'butuh_driver'])->default('butuh_driver');
                $table->string('nama_driver', 150)->nullable();
                $table->string('kontak_driver', 50)->nullable();
                $table->string('dokumen_pendukung', 255)->nullable();
                $table->enum('status', ['menunggu', 'disetujui', 'sedang_digunakan', 'selesai', 'ditolak', 'dibatalkan'])->default('menunggu');
                $table->text('catatan_pemohon')->nullable();
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->dateTime('approved_at')->nullable();
                $table->text('catatan_approval')->nullable();
                $table->timestamps();

                $table->index(['tanggal_berangkat', 'tanggal_kembali', 'armada_id', 'status'], 'idx_peminjaman_armada_flt');
            });
        }

        // SEEDING DATA AWAL (Contoh Ruangan & Armada Kampus TSU)
        if (DB::table('master_ruangans')->count() === 0) {
            DB::table('master_ruangans')->insert([
                [
                    'kode_ruangan' => 'R-AUDIT',
                    'nama_ruangan' => 'Auditorium Utama TSU',
                    'gedung'       => 'Gedung Rektorat',
                    'lantai'       => 'Lantai 3',
                    'kapasitas'    => 300,
                    'fasilitas'    => 'AC Central, Sound System 5000W, 4 Mic Wireless, LCD Proyektor HD + Layar Motorized, Podium, Panggung',
                    'keterangan'   => 'Digunakan untuk seminar nasional, wisuda, workshop besar, dan pertemuan akbar universitas.',
                    'is_active'    => 1,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ],
                [
                    'kode_ruangan' => 'R-SENAT',
                    'nama_ruangan' => 'Ruang Rapat Senat & Rektorat',
                    'gedung'       => 'Gedung Rektorat',
                    'lantai'       => 'Lantai 2',
                    'kapasitas'    => 40,
                    'fasilitas'    => 'AC Split, Smart TV 75 inch, Sistem Rapat Delegasi Conference Mic, Whiteboard Magnetik',
                    'keterangan'   => 'Diutamakan untuk rapat senat, pimpinan universitas, dan audiensi eksternal penting.',
                    'is_active'    => 1,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ],
                [
                    'kode_ruangan' => 'R-LABKOM-1',
                    'nama_ruangan' => 'Lab Komputer Multimedia',
                    'gedung'       => 'Gedung B',
                    'lantai'       => 'Lantai 2',
                    'kapasitas'    => 40,
                    'fasilitas'    => '40 PC Core i7, AC, LCD Proyektor, Gigabit LAN, Internet Dedicated 100 Mbps',
                    'keterangan'   => 'Dapat dipinjam untuk pelatihan software, sertifikasi kompetensi dosen/tendik, atau tes online.',
                    'is_active'    => 1,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ],
                [
                    'kode_ruangan' => 'RK-201',
                    'nama_ruangan' => 'Ruang Kuliah Bersama 201',
                    'gedung'       => 'Gedung Kuliah A',
                    'lantai'       => 'Lantai 2',
                    'kapasitas'    => 60,
                    'fasilitas'    => 'AC, LCD Proyektor, Sound Portable, Kursi Kuliah Lipat, Whiteboard',
                    'keterangan'   => 'Dapat dipinjam di luar jam perkuliahan reguler untuk kegiatan himpunan, rapat unit, atau sosialisasi.',
                    'is_active'    => 1,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ],
            ]);
        }

        if (DB::table('master_armadas')->count() === 0) {
            DB::table('master_armadas')->insert([
                [
                    'kode_armada'         => 'ARM-01',
                    'nama_kendaraan'      => 'Toyota HiAce Commuter',
                    'nomor_polisi'        => 'AD 7012 TSU',
                    'jenis_kendaraan'     => 'Minibus',
                    'kapasitas_penumpang' => 15,
                    'kondisi'             => 'siap_pakai',
                    'keterangan'          => 'Kapasitas 15 kursi penumpang, full AC, audio, bagasi belakang. Diutamakan dinas rombongan luar kota.',
                    'is_active'           => 1,
                    'created_at'          => now(),
                    'updated_at'          => now(),
                ],
                [
                    'kode_armada'         => 'ARM-02',
                    'nama_kendaraan'      => 'Toyota Avanza Veloz',
                    'nomor_polisi'        => 'AD 7034 TSU',
                    'jenis_kendaraan'     => 'MPV',
                    'kapasitas_penumpang' => 7,
                    'kondisi'             => 'siap_pakai',
                    'keterangan'          => 'Kapasitas 7 kursi, transmisi otomatis, hemat BBM. Cocok untuk dinas operasional dalam dan luar kota.',
                    'is_active'           => 1,
                    'created_at'          => now(),
                    'updated_at'          => now(),
                ],
                [
                    'kode_armada'         => 'ARM-03',
                    'nama_kendaraan'      => 'Toyota Innova Reborn',
                    'nomor_polisi'        => 'AD 7055 TSU',
                    'jenis_kendaraan'     => 'MPV',
                    'kapasitas_penumpang' => 7,
                    'kondisi'             => 'siap_pakai',
                    'keterangan'          => 'Kapasitas 7 kursi, kenyamanan prima untuk penjemputan tamu VIP rektorat dan dinas pimpinan.',
                    'is_active'           => 1,
                    'created_at'          => now(),
                    'updated_at'          => now(),
                ],
                [
                    'kode_armada'         => 'ARM-04',
                    'nama_kendaraan'      => 'Bus Kampus TSU',
                    'nomor_polisi'        => 'AD 7099 TSU',
                    'jenis_kendaraan'     => 'Bus',
                    'kapasitas_penumpang' => 35,
                    'kondisi'             => 'siap_pakai',
                    'keterangan'          => 'Medium Bus 35 seat, TV, Karaoke, AC. Digunakan untuk kegiatan kunjungan industri, studi banding, atau kontingen lomba.',
                    'is_active'           => 1,
                    'created_at'          => now(),
                    'updated_at'          => now(),
                ],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('peminjaman_armadas');
        Schema::dropIfExists('peminjaman_ruangans');
        Schema::dropIfExists('master_armadas');
        Schema::dropIfExists('master_ruangans');
    }
};
