<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterUnitPembuatSurat extends Model
{
    protected $table = 'master_unit_pembuat_surats';
    protected $guarded = [];

    public function scopeActive($query)
    {
        return $query->where('is_active', 1)->orderBy('urutan', 'asc');
    }
}
