<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KpiApprovalHistory extends Model
{
    use HasFactory;

    protected $table = 'kpi_approval_histories';

    protected $fillable = [
        'kpi_unit_indikator_id',
        'user_id',
        'action',
        'from_status',
        'to_status',
        'catatan',
    ];

    public function kpiUnitIndikator()
    {
        return $this->belongsTo(KpiUnitIndikator::class, 'kpi_unit_indikator_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
