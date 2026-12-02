<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KpiPegawaiIndikator extends Model
{
    use HasFactory;

    protected $table = 'kpi_pegawai_indikators';

    protected $fillable = [
        'kpi_unit_indikator_id',
        'pegawai_id',
        'user_id',
        'periode_id',
        'master_unit_id',
        'triwulan',
        'kode_kpi',
        'nama_indikator',
        'sasaran_kinerja',
        'satuan',
        'bobot',
        'target_angka',
        'realisasi_angka',
        'capaian_persen',
        'skor',
        'tanggal_capaian',
        'deskripsi_capaian',
        'file_bukti',
        'link_dokumen',
        'catatan_pegawai',
        'status_approval',
        'catatan_atasan',
        'atasan_id',
        'submitted_at',
        'verified_at',
        'urutan',
    ];

    protected $casts = [
        'target_angka'    => 'float',
        'realisasi_angka' => 'float',
        'capaian_persen'  => 'float',
        'skor'            => 'float',
        'bobot'           => 'float',
        'tanggal_capaian' => 'date',
        'submitted_at'    => 'datetime',
        'verified_at'     => 'datetime',
    ];

    public function kpiUnitIndikator()
    {
        return $this->belongsTo(KpiUnitIndikator::class, 'kpi_unit_indikator_id');
    }

    public function pegawai()
    {
        return $this->belongsTo(DataDosenTendik::class, 'pegawai_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function atasan()
    {
        return $this->belongsTo(DataDosenTendik::class, 'atasan_id');
    }

    public function periode()
    {
        return $this->belongsTo(KpiPeriode::class, 'periode_id');
    }

    public function unit()
    {
        return $this->belongsTo(MasterUnit::class, 'master_unit_id');
    }

    /**
     * Helper untuk status badge sesuai Mockup Page 2
     */
    public function getStatusBadgeAttribute()
    {
        return match ($this->status_approval) {
            'verified', 'approved' => '<span class="badge badge-success px-2 py-1 font-weight-bold"><i class="fas fa-check-circle mr-1"></i>Tervalidasi</span>',
            'submitted'            => '<span class="badge badge-warning text-dark px-2 py-1 font-weight-bold"><i class="fas fa-clock mr-1"></i>Menunggu Validasi</span>',
            'revision_needed'      => '<span class="badge badge-danger px-2 py-1 font-weight-bold"><i class="fas fa-exclamation-triangle mr-1"></i>Perlu Revisi</span>',
            default                => '<span class="badge badge-secondary px-2 py-1 font-weight-bold"><i class="fas fa-pencil-alt mr-1"></i>Draft</span>',
        };
    }
}
