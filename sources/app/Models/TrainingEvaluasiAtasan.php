<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingEvaluasiAtasan extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'training_evaluasi_atasans';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_evaluasi'         => 'date',
        'skor_penerapan_materi'    => 'integer',
        'skor_peningkatan_kinerja' => 'integer',
        'skor_inisiatif_solusi'    => 'integer',
        'skor_berbagi_pengetahuan' => 'integer',
        'rata_rata_skor'           => 'decimal:2',
    ];

    public function trainingPeserta()
    {
        return $this->belongsTo(TrainingPeserta::class, 'training_peserta_id', 'id');
    }

    public function atasan()
    {
        return $this->belongsTo(DataDosenTendik::class, 'atasan_id', 'id');
    }

    public function getDampakBadgeAttribute()
    {
        return match($this->kategori_dampak) {
            'Sangat Berdampak' => '<span class="badge badge-success px-2 py-1"><i class="fas fa-arrow-up mr-1"></i>Sangat Berdampak</span>',
            'Cukup Berdampak'  => '<span class="badge badge-info px-2 py-1"><i class="fas fa-check mr-1"></i>Cukup Berdampak</span>',
            'Kurang Berdampak' => '<span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-exclamation-circle mr-1"></i>Kurang Berdampak</span>',
            default            => '<span class="badge badge-secondary px-2 py-1">' . e($this->kategori_dampak) . '</span>',
        };
    }
}
