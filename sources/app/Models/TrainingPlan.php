<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingPlan extends Model
{
    use HasFactory;

    protected $table = 'training_plans';

    protected $guarded = ['id'];

    protected $casts = [
        'tahun'            => 'integer',
        'estimasi_peserta' => 'integer',
        'estimasi_biaya'   => 'decimal:2',
        'approved_at'      => 'datetime',
    ];

    public function tna()
    {
        return $this->belongsTo(TrainingNeedsAnalysis::class, 'tna_id', 'id');
    }

    public function trainings()
    {
        return $this->hasMany(Training::class, 'training_plan_id', 'id');
    }

    public function approver()
    {
        return $this->belongsTo(DataDosenTendik::class, 'approved_by', 'id');
    }

    public function getFormattedBiayaAttribute(): string
    {
        return 'Rp ' . number_format($this->estimasi_biaya ?? 0, 0, ',', '.');
    }

    public function getKuartalBadgeAttribute(): string
    {
        return match($this->kuartal) {
            'Q1'    => '<span class="badge badge-info px-2 py-1">Q1 (Jan-Mar)</span>',
            'Q2'    => '<span class="badge badge-primary px-2 py-1">Q2 (Apr-Jun)</span>',
            'Q3'    => '<span class="badge badge-warning text-dark px-2 py-1">Q3 (Jul-Sep)</span>',
            'Q4'    => '<span class="badge badge-danger px-2 py-1">Q4 (Okt-Des)</span>',
            default => '<span class="badge badge-light border px-2 py-1">' . e($this->jadwal_rencana ?? '-') . '</span>',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'Diusulkan' => '<span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-clock mr-1"></i> Diusulkan</span>',
            'Direviu'   => '<span class="badge badge-info px-2 py-1"><i class="fas fa-eye mr-1"></i> Direviu</span>',
            'Disetujui' => '<span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Disetujui</span>',
            'Ditunda'   => '<span class="badge badge-secondary px-2 py-1"><i class="fas fa-pause-circle mr-1"></i> Ditunda</span>',
            'Ditolak'   => '<span class="badge badge-danger px-2 py-1"><i class="fas fa-times-circle mr-1"></i> Ditolak</span>',
            default     => '<span class="badge badge-light border px-2 py-1">' . e($this->status) . '</span>',
        };
    }
}
