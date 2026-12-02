<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PeminjamanRuangan extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_ruangans';

    protected $fillable = [
        'nomor_tiket',
        'pegawai_id',
        'unit_id',
        'ruangan_id',
        'nama_kegiatan',
        'tanggal_mulai',
        'jam_mulai',
        'tanggal_selesai',
        'jam_selesai',
        'jumlah_peserta',
        'fasilitas_tambahan',
        'dokumen_pendukung',
        'status',
        'is_ga_plot',
        'catatan_pemohon',
        'target_approval_id',
        'approved_by',
        'approved_at',
        'catatan_approval',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
        'approved_at'     => 'datetime',
        'jumlah_peserta'  => 'integer',
        'is_ga_plot'      => 'boolean',
    ];

    public function pegawai()
    {
        return $this->belongsTo(DataDosenTendik::class, 'pegawai_id');
    }

    public function targetApproval()
    {
        return $this->belongsTo(DataDosenTendik::class, 'target_approval_id');
    }

    public function unit()
    {
        return $this->belongsTo(MasterUnit::class, 'unit_id');
    }

    public function ruangan()
    {
        return $this->belongsTo(MasterRuangan::class, 'ruangan_id');
    }

    public function approver()
    {
        return $this->belongsTo(DataDosenTendik::class, 'approved_by');
    }

    public function getDokumenUrlAttribute()
    {
        if ($this->dokumen_pendukung && file_exists(public_path('storage/peminjaman_ruangan/' . $this->dokumen_pendukung))) {
            return asset('public/storage/peminjaman_ruangan/' . $this->dokumen_pendukung);
        }
        return null;
    }

    public function getStatusBadgeAttribute()
    {
        switch ($this->status) {
            case 'menunggu':
                return '<span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-clock mr-1"></i> Menunggu Verifikasi</span>';
            case 'disetujui':
                return '<span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Disetujui</span>';
            case 'ditolak':
                return '<span class="badge badge-danger px-2 py-1"><i class="fas fa-times-circle mr-1"></i> Ditolak</span>';
            case 'selesai':
                return '<span class="badge badge-info px-2 py-1"><i class="fas fa-flag-checkered mr-1"></i> Selesai Digunakan</span>';
            case 'dibatalkan':
                return '<span class="badge badge-secondary px-2 py-1"><i class="fas fa-ban mr-1"></i> Dibatalkan</span>';
            default:
                return '<span class="badge badge-light px-2 py-1">' . ucfirst($this->status) . '</span>';
        }
    }
}
