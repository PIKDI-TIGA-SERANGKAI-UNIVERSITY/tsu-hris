<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterRuangan extends Model
{
    use HasFactory;

    protected $table = 'master_ruangans';

    protected $fillable = [
        'kode_ruangan',
        'nama_ruangan',
        'gedung',
        'lantai',
        'kapasitas',
        'fasilitas',
        'foto',
        'keterangan',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'kapasitas' => 'integer',
    ];

    public function peminjaman()
    {
        return $this->hasMany(PeminjamanRuangan::class, 'ruangan_id');
    }

    public function getFotoUrlAttribute()
    {
        if ($this->foto && file_exists(public_path('storage/ruangan/' . $this->foto))) {
            return asset('public/storage/ruangan/' . $this->foto);
        }
        return null;
    }
}
