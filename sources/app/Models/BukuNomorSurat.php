<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class BukuNomorSurat extends Model
{
    use HasUuids;

    protected $table = 'buku_nomor_surats';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];

    protected $casts = [
        'tanggal_surat' => 'date',
        'nomor_urut'    => 'integer',
        'bulan_angka'   => 'integer',
        'tahun'         => 'integer',
    ];

    public function pemohon()
    {
        return $this->belongsTo(DataDosenTendik::class, 'pemohon_id', 'id');
    }
}
