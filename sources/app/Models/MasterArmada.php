<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterArmada extends Model
{
    use HasFactory;

    protected $table = 'master_armadas';

    protected $fillable = [
        'kode_armada',
        'nama_kendaraan',
        'nomor_polisi',
        'jenis_kendaraan',
        'kapasitas_penumpang',
        'kondisi',
        'foto',
        'keterangan',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active'           => 'boolean',
        'kapasitas_penumpang' => 'integer',
    ];

    public function peminjaman()
    {
        return $this->hasMany(PeminjamanArmada::class, 'armada_id');
    }

    public function getFotoUrlAttribute()
    {
        if ($this->foto && file_exists(public_path('storage/armada/' . $this->foto))) {
            return asset('public/storage/armada/' . $this->foto);
        }
        return null;
    }

    public function getKondisiBadgeAttribute()
    {
        switch ($this->kondisi) {
            case 'siap_pakai':
                return '<span class="badge badge-success px-2 py-1"><i class="fas fa-check mr-1"></i> Siap Pakai</span>';
            case 'perbaikan':
                return '<span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-tools mr-1"></i> Perbaikan / Servis</span>';
            default:
                return '<span class="badge badge-danger px-2 py-1"><i class="fas fa-times mr-1"></i> Tidak Layak</span>';
        }
    }
}
