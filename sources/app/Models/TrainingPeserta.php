<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingPeserta extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'training_pesertas';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected $casts = [
        'is_survey_filled'       => 'boolean',
        'survey_filled_at'       => 'datetime',
        'sertifikat_uploaded_at' => 'datetime',
        'nilai_pre_test'         => 'decimal:2',
        'nilai_post_test'        => 'decimal:2',
        'learning_gain'          => 'decimal:2',
    ];

    public function training()
    {
        return $this->belongsTo(Training::class, 'training_id', 'id');
    }

    public function karyawan()
    {
        return $this->belongsTo(DataDosenTendik::class, 'karyawan_id', 'id');
    }

    public function surveyResponse()
    {
        return $this->hasOne(SurveyPelatihanResponse::class, 'training_peserta_id', 'id');
    }

    public function evaluasiAtasan()
    {
        return $this->hasOne(TrainingEvaluasiAtasan::class, 'training_peserta_id', 'id');
    }

    /**
     * Hitung selisih atau persentase peningkatan nilai
     */
    public function getCalculatedGainAttribute()
    {
        if ($this->nilai_post_test !== null && $this->nilai_pre_test !== null) {
            return round($this->nilai_post_test - $this->nilai_pre_test, 2);
        }
        return null;
    }
}
