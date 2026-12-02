<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'trainings';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'biaya_realisasi' => 'decimal:2',
    ];

    public function pesertas()
    {
        return $this->hasMany(TrainingPeserta::class, 'training_id', 'id');
    }

    public function trainingPlan()
    {
        return $this->belongsTo(TrainingPlan::class, 'training_plan_id', 'id');
    }

    public function tna()
    {
        return $this->belongsTo(TrainingNeedsAnalysis::class, 'tna_id', 'id');
    }

    public function getTotalPesertaAttribute()
    {
        return $this->pesertas()->count();
    }

    public function getTotalSurveyFilledAttribute()
    {
        return $this->pesertas()->where('is_survey_filled', true)->count();
    }

    public function getFormattedBiayaRealisasiAttribute()
    {
        if ($this->biaya_realisasi === null) {
            return 'Rp 0';
        }
        return 'Rp ' . number_format($this->biaya_realisasi, 0, ',', '.');
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'Selesai'        => '<span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i>Selesai</span>',
            'Sedang Berjalan'=> '<span class="badge badge-primary px-2 py-1"><i class="fas fa-spinner fa-spin mr-1"></i>Sedang Berjalan</span>',
            'Terjadwal'      => '<span class="badge badge-warning text-dark px-2 py-1"><i class="far fa-calendar-check mr-1"></i>Terjadwal</span>',
            'Dibatalkan'     => '<span class="badge badge-danger px-2 py-1"><i class="fas fa-times-circle mr-1"></i>Dibatalkan</span>',
            default          => '<span class="badge badge-secondary px-2 py-1">' . e($this->status) . '</span>',
        };
    }

    public function getSourceBadgeAttribute()
    {
        if ($this->trainingPlan) {
            return '<span class="badge badge-info text-white px-2 py-1" title="' . e($this->trainingPlan->nama_program) . '"><i class="fas fa-calendar-check mr-1"></i>Plan: ' . e($this->trainingPlan->nomor_program ?? 'Program') . '</span>';
        }
        return '<span class="badge badge-light border text-muted px-2 py-1"><i class="fas fa-bolt mr-1"></i>Ad-hoc / Insidental</span>';
    }
}
