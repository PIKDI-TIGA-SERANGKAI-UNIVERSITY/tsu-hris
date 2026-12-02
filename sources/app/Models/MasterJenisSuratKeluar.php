<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterJenisSuratKeluar extends Model
{
    protected $table = 'master_jenis_surat_keluars';
    protected $guarded = [];

    public function scopeActive($query)
    {
        return $query->where('is_active', 1)->orderBy('urutan', 'asc');
    }
}
