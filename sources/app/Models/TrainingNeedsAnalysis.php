<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingNeedsAnalysis extends Model
{
    use HasFactory;

    protected $table = 'training_needs_analyses';

    protected $guarded = ['id'];

    protected $casts = [
        'tahun'            => 'integer',
        'estimasi_peserta' => 'integer',
        'estimasi_biaya'   => 'decimal:2',
        'verified_at'      => 'datetime',
    ];

    public function unit()
    {
        return $this->belongsTo(MasterUnit::class, 'unit_id', 'id');
    }

    public function trainingPlans()
    {
        return $this->hasMany(TrainingPlan::class, 'tna_id', 'id');
    }

    public function verifier()
    {
        return $this->belongsTo(DataDosenTendik::class, 'verified_by', 'id');
    }

    public function getFormattedBiayaAttribute(): string
    {
        return 'Rp ' . number_format($this->estimasi_biaya ?? 0, 0, ',', '.');
    }

    public function getPrioritasBadgeAttribute(): string
    {
        return match($this->prioritas) {
            'Tinggi' => '<span class="badge badge-danger px-2 py-1"><i class="fas fa-arrow-up mr-1"></i> Tinggi</span>',
            'Sedang' => '<span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-minus mr-1"></i> Sedang</span>',
            'Rendah' => '<span class="badge badge-secondary px-2 py-1"><i class="fas fa-arrow-down mr-1"></i> Rendah</span>',
            default  => '<span class="badge badge-light border px-2 py-1">' . e($this->prioritas) . '</span>',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'Draft'       => '<span class="badge badge-secondary px-2 py-1"><i class="fas fa-pencil-alt mr-1"></i> Draft</span>',
            'Diajukan'    => '<span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-clock mr-1"></i> Diajukan</span>',
            'Diverifikasi'=> '<span class="badge badge-info px-2 py-1"><i class="fas fa-search mr-1"></i> Diverifikasi</span>',
            'Disetujui'   => '<span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Disetujui</span>',
            'Ditolak'     => '<span class="badge badge-danger px-2 py-1"><i class="fas fa-times-circle mr-1"></i> Ditolak</span>',
            default       => '<span class="badge badge-light border px-2 py-1">' . e($this->status) . '</span>',
        };
    }
}
