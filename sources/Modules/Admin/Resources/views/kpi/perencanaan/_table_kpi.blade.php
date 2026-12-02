<div class="table-responsive">
    <table class="table tsu-kpi-table mb-0">
        <thead>
            <tr>
                <th width="40" class="text-center">No</th>
                <th width="110">Kode KPI</th>
                <th width="140">Perspektif</th>
                <th width="200">Sasaran Strategis</th>
                <th>Indikator Kinerja</th>
                <th width="110" class="text-right">Target</th>
                <th width="80" class="text-center">Bobot</th>
                <th width="140">PIC Unit</th>
                <th width="140" class="text-center">Cascading Pegawai</th>
                <th width="120" class="text-center">Status</th>
                <th width="130" class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $index => $item)
                @php
                    $persp = optional($item->masterIndikator)->perspektif;
                    $perspCode = $persp->kode ?? 'INT';
                    $badgeStyle = match($perspCode) {
                        'FIN' => 'background: rgba(16, 185, 129, 0.1); color: #059669; border: 1px solid rgba(16, 185, 129, 0.25);',
                        'CUS' => 'background: rgba(2, 132, 199, 0.1); color: #0284c7; border: 1px solid rgba(2, 132, 199, 0.25);',
                        'LRN' => 'background: rgba(245, 158, 11, 0.1); color: #d97706; border: 1px solid rgba(245, 158, 11, 0.25);',
                        default => 'background: rgba(99, 102, 241, 0.1); color: #4f46e5; border: 1px solid rgba(99, 102, 241, 0.25);',
                    };
                    $statusApprovalBadge = match($item->status_approval) {
                        'approved' => '<span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i>Disetujui</span>',
                        'submitted', 'verified_admin' => '<span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-clock mr-1"></i>Menunggu</span>',
                        default => '<span class="badge badge-light border text-muted px-2 py-1"><i class="fas fa-file mr-1"></i>Draft</span>',
                    };
                @endphp
                <tr>
                    <td class="text-center font-weight-bold text-muted">{{ $index + 1 }}</td>
                    <td>
                        <span class="badge badge-light border font-weight-bold text-dark px-2 py-1" style="font-family: monospace;">
                            {{ optional($item->masterIndikator)->kode_indikator ?? 'KPI-'.$item->id }}
                        </span>
                        @if($item->level_kpi === 'rektor')
                            <span class="badge badge-info px-1 py-0 ml-1" style="font-size: 0.68rem;">Rektor</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-pill font-weight-bold px-2 py-1" style="{{ $badgeStyle }} font-size: 0.76rem;">
                            {{ $persp->nama_perspektif ?? 'Proses Internal' }}
                        </span>
                    </td>
                    <td>
                        <div class="small text-dark font-weight-bold" style="line-height: 1.3;">
                            {{ $item->sasaran_strategis ?: 'Optimalisasi Pelaksanaan Tridharma & Manajemen' }}
                        </div>
                    </td>
                    <td>
                        <div class="font-weight-bold text-dark" style="font-size: 0.85rem;">
                            {{ optional($item->masterIndikator)->nama_indikator ?? 'Indikator Kinerja' }}
                        </div>
                        @if($item->formula_pengukuran)
                            <small class="text-muted d-block font-italic" style="font-size: 0.75rem;">
                                Formula: {{ $item->formula_pengukuran }}
                            </small>
                        @endif
                    </td>
                    <td class="text-right">
                        <strong class="text-dark">{{ $item->target_angka }}</strong> 
                        <small class="text-muted">{{ $item->satuan }}</small>
                    </td>
                    <td class="text-center">
                        <span class="badge badge-light border font-weight-bold text-dark px-2 py-1" style="font-size: 0.82rem;">
                            {{ $item->bobot }}%
                        </span>
                    </td>
                    <td>
                        <div class="small font-weight-bold text-dark">
                            <i class="fas fa-building text-muted mr-1"></i>
                            {{ $item->level_kpi === 'rektor' ? 'Universitas (Rektorat)' : (optional($item->unit)->nama_unit ?? 'Unit Kerja') }}
                        </div>
                    </td>
                    <td class="text-center">
                        @php $pegawaiCount = $item->kpiPegawaiIndikators ? $item->kpiPegawaiIndikators->count() : 0; @endphp
                        @if($pegawaiCount > 0)
                            <button type="button" class="btn btn-xs btn-outline-info font-weight-bold px-2" 
                                    onclick="openCascadePegawaiModal({{ $item->id }})" 
                                    title="Kelola Cascading Pegawai" style="border-radius: 4px;">
                                <i class="fas fa-users mr-1"></i> {{ $pegawaiCount }} Pegawai
                            </button>
                        @else
                            <button type="button" class="btn btn-xs btn-outline-secondary px-2" 
                                    onclick="openCascadePegawaiModal({{ $item->id }})" 
                                    title="Klik untuk menugaskan ke pegawai" style="border-radius: 4px;">
                                <i class="fas fa-user-plus mr-1"></i> + Cascade
                            </button>
                        @endif
                    </td>
                    <td class="text-center">
                        {!! $statusApprovalBadge !!}
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center align-items-center" style="gap: 4px;">
                            <button type="button" class="btn btn-xs btn-outline-primary" 
                                    onclick="openCascadePegawaiModal({{ $item->id }})" 
                                    title="Cascading ke Pegawai" style="border-radius: 4px;">
                                <i class="fas fa-user-tag"></i>
                            </button>
                            @if($item->level_kpi === 'rektor')
                                <button type="button" class="btn btn-xs btn-outline-info" 
                                        onclick="openCascadeModal({{ $item->id }}, '{{ addslashes(optional($item->masterIndikator)->nama_indikator) }}')" 
                                        title="Turunkan (Cascade) ke Unit" style="border-radius: 4px;">
                                    <i class="fas fa-sitemap"></i>
                                </button>
                            @endif

                            <button type="button" class="btn btn-xs {{ $item->target_terkunci ? 'btn-danger' : 'btn-outline-secondary' }}" 
                                    onclick="toggleLock({{ $item->id }})" 
                                    title="{{ $item->target_terkunci ? 'Target Terkunci (Klik untuk buka)' : 'Kunci Target' }}" style="border-radius: 4px;">
                                <i class="fas {{ $item->target_terkunci ? 'fa-lock' : 'fa-lock-open' }}"></i>
                            </button>

                            <button type="button" class="btn btn-xs btn-outline-danger" 
                                    onclick="deleteKpi({{ $item->id }})" 
                                    title="Hapus Rencana" style="border-radius: 4px;"
                                    {{ $item->target_terkunci ? 'disabled' : '' }}>
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center py-4 text-muted">
                        <i class="fas fa-info-circle mr-1"></i> Belum ada rencana indikator KPI yang sesuai filter.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
