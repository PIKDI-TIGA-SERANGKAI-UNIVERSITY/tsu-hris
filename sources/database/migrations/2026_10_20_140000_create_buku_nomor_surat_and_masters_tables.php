<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tabel Master Jenis Surat Keluar (28 Jenis)
        if (!Schema::hasTable('master_jenis_surat_keluars')) {
            Schema::create('master_jenis_surat_keluars', function (Blueprint $table) {
                $table->id();
                $table->string('kode', 20)->unique();
                $table->string('nama_jenis', 150);
                $table->tinyInteger('is_active')->default(1);
                $table->integer('urutan')->default(0);
                $table->timestamps();
            });

            $jenisList = [
                ['kode' => 'SK',    'nama_jenis' => 'Surat Keputusan', 'urutan' => 1],
                ['kode' => 'ST',    'nama_jenis' => 'Surat Tugas', 'urutan' => 2],
                ['kode' => 'SU',    'nama_jenis' => 'Surat Undangan', 'urutan' => 3],
                ['kode' => 'SPm',   'nama_jenis' => 'Surat Permohonan', 'urutan' => 4],
                ['kode' => 'SPn',   'nama_jenis' => 'Surat Pernyataan', 'urutan' => 5],
                ['kode' => 'SE',    'nama_jenis' => 'Surat Edaran', 'urutan' => 6],
                ['kode' => 'SKet',  'nama_jenis' => 'Surat Keterangan', 'urutan' => 7],
                ['kode' => 'SPb',   'nama_jenis' => 'Surat Pemberitahuan', 'urutan' => 8],
                ['kode' => 'SB',    'nama_jenis' => 'Surat Balasan', 'urutan' => 9],
                ['kode' => 'SR',    'nama_jenis' => 'Surat Rekomendasi', 'urutan' => 10],
                ['kode' => 'SPPD',  'nama_jenis' => 'Surat Perintah Perjalanan Dinas', 'urutan' => 11],
                ['kode' => 'SPeng', 'nama_jenis' => 'Surat Pengantar', 'urutan' => 12],
                ['kode' => 'SPK',   'nama_jenis' => 'Surat Perjanjian Kerja', 'urutan' => 13],
                ['kode' => 'SPh',   'nama_jenis' => 'Surat Penghargaan', 'urutan' => 14],
                ['kode' => 'PR',    'nama_jenis' => 'Peraturan Rektor', 'urutan' => 15],
                ['kode' => 'M',     'nama_jenis' => 'Memo Internal', 'urutan' => 16],
                ['kode' => 'K',     'nama_jenis' => 'Surat Kuasa', 'urutan' => 17],
                ['kode' => 'THib',  'nama_jenis' => 'Surat Penerimaan Hibah', 'urutan' => 18],
                ['kode' => 'SHib',  'nama_jenis' => 'Surat Penyerahan Hibah', 'urutan' => 19],
                ['kode' => 'Spin',  'nama_jenis' => 'Surat Peminjaman', 'urutan' => 20],
                ['kode' => 'Shap',  'nama_jenis' => 'Surat Penghapusan Aset', 'urutan' => 21],
                ['kode' => 'MOU',   'nama_jenis' => 'Nota Kesepahaman', 'urutan' => 22],
                ['kode' => 'MOA',   'nama_jenis' => 'Surat Perjanjian', 'urutan' => 23],
                ['kode' => 'STK',   'nama_jenis' => 'Surat Ucapan Terimakasih', 'urutan' => 24],
                ['kode' => 'STF',   'nama_jenis' => 'Sertifikat', 'urutan' => 25],
                ['kode' => 'BA',    'nama_jenis' => 'Berita Acara', 'urutan' => 26],
                ['kode' => 'ASET',  'nama_jenis' => 'Form Serah Terima Aset', 'urutan' => 27],
                ['kode' => 'IA',    'nama_jenis' => 'Implementation Arrangement', 'urutan' => 28],
            ];

            foreach ($jenisList as &$item) {
                $item['created_at'] = now();
                $item['updated_at'] = now();
            }
            DB::table('master_jenis_surat_keluars')->insert($jenisList);
        }

        // 2. Tabel Master Unit/Lembaga Pembuat Surat (35 Unit)
        if (!Schema::hasTable('master_unit_pembuat_surats')) {
            Schema::create('master_unit_pembuat_surats', function (Blueprint $table) {
                $table->id();
                $table->string('kode', 30)->unique();
                $table->string('nama_unit', 150);
                $table->tinyInteger('is_active')->default(1);
                $table->integer('urutan')->default(0);
                $table->timestamps();
            });

            $unitList = [
                ['kode' => 'REK',        'nama_unit' => 'Rektor', 'urutan' => 1],
                ['kode' => 'SEK',        'nama_unit' => 'Sekretaris Universitas', 'urutan' => 2],
                ['kode' => 'WR1',        'nama_unit' => 'Wakil Rektor 1', 'urutan' => 3],
                ['kode' => 'WR2',        'nama_unit' => 'Wakil Rektor 2', 'urutan' => 4],
                ['kode' => 'WR3',        'nama_unit' => 'Wakil Rektor 3', 'urutan' => 5],
                ['kode' => 'D-TEK',      'nama_unit' => 'Dekan Fakultas Teknik', 'urutan' => 6],
                ['kode' => 'D-SH',       'nama_unit' => 'Dekan Fakultas Sains dan Humaniora', 'urutan' => 7],
                ['kode' => 'D-SV',       'nama_unit' => 'Dekan Fakultas Sekolah Vokasi', 'urutan' => 8],
                ['kode' => 'PS-SI.S1',   'nama_unit' => 'Program Studi Sistem Informasi-S1', 'urutan' => 9],
                ['kode' => 'PS-I',       'nama_unit' => 'Program Studi Informatika', 'urutan' => 10],
                ['kode' => 'PS-RK',      'nama_unit' => 'Program Studi Rekayasa Komputer', 'urutan' => 11],
                ['kode' => 'PS-M.S1',    'nama_unit' => 'Program Studi Manajemen', 'urutan' => 12],
                ['kode' => 'PS-PGSD.S1', 'nama_unit' => 'Program Studi PGSD', 'urutan' => 13],
                ['kode' => 'PS-Psi.S1',  'nama_unit' => 'Program Studi Psikologi', 'urutan' => 14],
                ['kode' => 'PS-SI.D3',   'nama_unit' => 'Program Studi Sistem Informasi-D3', 'urutan' => 15],
                ['kode' => 'PS-TI',      'nama_unit' => 'Program Studi Teknologi Informasi', 'urutan' => 16],
                ['kode' => 'PS-DKV',     'nama_unit' => 'Program Studi Desain Komunikasi Visual', 'urutan' => 17],
                ['kode' => 'PS-DPT',     'nama_unit' => 'Program Studi Desain Produk Tekstil', 'urutan' => 18],
                ['kode' => 'PS-SIA',     'nama_unit' => 'Program Studi Sistem Informasi Akuntansi', 'urutan' => 19],
                ['kode' => 'LPPM',       'nama_unit' => 'LPPM', 'urutan' => 20],
                ['kode' => 'LPM',        'nama_unit' => 'LPM', 'urutan' => 21],
                ['kode' => 'BAUK',       'nama_unit' => 'BAUK', 'urutan' => 22],
                ['kode' => 'BAAK',       'nama_unit' => 'BAAK', 'urutan' => 23],
                ['kode' => 'BAKPU',      'nama_unit' => 'BAKPU', 'urutan' => 24],
                ['kode' => 'SEN',        'nama_unit' => 'Senat Universitas', 'urutan' => 25],
                ['kode' => 'SPI',        'nama_unit' => 'SPI', 'urutan' => 26],
                ['kode' => 'Perp',       'nama_unit' => 'UPT Perpustakaan', 'urutan' => 27],
                ['kode' => 'Lab',        'nama_unit' => 'UPT Laboratorium', 'urutan' => 28],
                ['kode' => 'Marcom',     'nama_unit' => 'UPT Marcom', 'urutan' => 29],
                ['kode' => 'PMB',        'nama_unit' => 'PMB', 'urutan' => 30],
                ['kode' => 'KUI',        'nama_unit' => 'UPT KUI', 'urutan' => 31],
                ['kode' => 'UNIV',       'nama_unit' => 'UNIVERSITAS', 'urutan' => 32],
                ['kode' => 'PPsT',       'nama_unit' => 'Pusat Psikologi Terapan', 'urutan' => 33],
                ['kode' => 'KUK',        'nama_unit' => 'Kantor Urusan Kemahasiswaan', 'urutan' => 34],
                ['kode' => 'CCDC',       'nama_unit' => 'Character and Career Development Center', 'urutan' => 35],
            ];

            foreach ($unitList as &$unit) {
                $unit['created_at'] = now();
                $unit['updated_at'] = now();
            }
            DB::table('master_unit_pembuat_surats')->insert($unitList);
        }

        // 3. Tabel Buku Register Penomoran Surat Keluar TSU
        if (!Schema::hasTable('buku_nomor_surats')) {
            Schema::create('buku_nomor_surats', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->integer('nomor_urut');
                $table->enum('kode_tujuan', ['A', 'B'])->default('A')->comment('A: Internal, B: Eksternal');
                $table->string('kode_jenis_surat', 20);
                $table->string('kode_unit', 30);
                $table->tinyInteger('bulan_angka');
                $table->string('bulan_romawi', 10);
                $table->integer('tahun');
                $table->string('nomor_surat_lengkap', 150)->unique();
                $table->text('perihal');
                $table->string('tujuan_surat', 255)->nullable();
                $table->uuid('pemohon_id')->nullable();
                $table->string('nama_pemohon', 150)->nullable();
                $table->date('tanggal_surat');
                $table->string('file_arsip', 255)->nullable();
                $table->text('keterangan')->nullable();
                $table->string('created_by', 100)->nullable();
                $table->timestamps();

                $table->index(['tahun', 'bulan_angka']);
                $table->index(['kode_jenis_surat', 'kode_unit']);
            });
        }

        // 4. Tambahan Field di Tabel Surat Tugas untuk Kategori & Pengajuan Mandiri
        if (Schema::hasTable('surat_tugas')) {
            Schema::table('surat_tugas', function (Blueprint $table) {
                if (!Schema::hasColumn('surat_tugas', 'kategori_penugasan')) {
                    $table->string('kategori_penugasan', 100)->nullable()->after('pejabat_pemberi_tugas')
                        ->comment('Inisiasi Universitas / Pribadi Fakultas / Request Tendik');
                }
                if (!Schema::hasColumn('surat_tugas', 'is_mandiri')) {
                    $table->tinyInteger('is_mandiri')->default(0)->after('kategori_penugasan')
                        ->comment('1: Pengajuan Mandiri oleh Pegawai, 0: Input oleh Admin/SDM');
                }
                if (!Schema::hasColumn('surat_tugas', 'alasan_penolakan')) {
                    $table->text('alasan_penolakan')->nullable()->after('catatan');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('surat_tugas')) {
            Schema::table('surat_tugas', function (Blueprint $table) {
                if (Schema::hasColumn('surat_tugas', 'kategori_penugasan')) {
                    $table->dropColumn('kategori_penugasan');
                }
                if (Schema::hasColumn('surat_tugas', 'is_mandiri')) {
                    $table->dropColumn('is_mandiri');
                }
                if (Schema::hasColumn('surat_tugas', 'alasan_penolakan')) {
                    $table->dropColumn('alasan_penolakan');
                }
            });
        }

        Schema::dropIfExists('buku_nomor_surats');
        Schema::dropIfExists('master_unit_pembuat_surats');
        Schema::dropIfExists('master_jenis_surat_keluars');
    }
};
