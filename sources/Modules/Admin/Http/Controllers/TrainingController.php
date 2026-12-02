<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\MiddlewareController;
use App\Models\DataDosenTendik;
use App\Models\Training;
use App\Models\TrainingNeedsAnalysis;
use App\Models\TrainingPeserta;
use App\Models\TrainingPlan;
use App\Services\TsuErrorHandlerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TrainingController extends MiddlewareController
{
    public function __construct()
    {
        $this->registerPermissions('admin:training');
    }

    /**
     * Tampilan Utama: Riwayat & Daftar Agenda Pelatihan
     */
    public function index(?Request $request = null)
    {
        $request = $request ?? request();
        $this->guard('view', 'admin:training');

        $query = Training::with(['pesertas.karyawan.unit', 'trainingPlan.tna.unit', 'tna.unit'])
            ->orderBy('tanggal_mulai', 'desc');

        // Filter: Search Keyword
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_training', 'LIKE', "%{$search}%")
                  ->orWhere('penyelenggara', 'LIKE', "%{$search}%")
                  ->orWhere('lokasi', 'LIKE', "%{$search}%")
                  ->orWhereHas('trainingPlan', function ($qp) use ($search) {
                      $qp->where('nomor_program', 'LIKE', "%{$search}%")
                         ->orWhere('nama_program', 'LIKE', "%{$search}%");
                  });
            });
        }

        // Filter: Penyelenggara
        if ($request->filled('penyelenggara')) {
            $query->where('penyelenggara', $request->penyelenggara);
        }

        // Filter: Kategori Kompetensi
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Filter: Status Pelaksanaan
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter: Sumber Program (Plan vs Ad-hoc)
        if ($request->filled('sumber')) {
            if ($request->sumber === 'plan') {
                $query->whereNotNull('training_plan_id');
            } elseif ($request->sumber === 'adhoc') {
                $query->whereNull('training_plan_id');
            }
        }

        // Filter: Tahun
        if ($request->filled('tahun')) {
            $tahun = $request->tahun;
            $query->whereYear('tanggal_mulai', $tahun);
        }

        $trainings = $query->paginate(15)->withQueryString();

        // Statistik Ringkasan untuk Header Cards
        $allTrainings = Training::all();
        $stats = [
            'total'          => $allTrainings->count(),
            'from_plan'      => $allTrainings->whereNotNull('training_plan_id')->count(),
            'adhoc'          => $allTrainings->whereNull('training_plan_id')->count(),
            'total_biaya'    => (float) $allTrainings->sum('biaya_realisasi'),
        ];

        // Daftar Training Plan yang Disetujui (Approved) untuk Pilihan Sumber Program
        $approvedPlans = TrainingPlan::with(['tna.unit'])
            ->whereIn('status', ['Disetujui', 'Approved'])
            ->orderBy('tahun', 'desc')
            ->orderBy('kuartal', 'asc')
            ->orderBy('nama_program', 'asc')
            ->get();

        // Daftar seluruh karyawan aktif untuk modal pemilihan peserta
        $karyawanList = DataDosenTendik::where('is_active', 1)
            ->with('unit')
            ->orderBy('nama', 'asc')
            ->get();

        return view('admin::training.index', [
            'title'         => 'Kegiatan Pelatihan',
            'trainings'     => $trainings,
            'karyawanList'  => $karyawanList,
            'approvedPlans' => $approvedPlans,
            'stats'         => $stats,
        ]);
    }

    /**
     * Simpan Agenda Training Baru beserta Peserta Awal & Integrasi Training Plan
     */
    public function store(Request $request)
    {
        $this->guard('create', 'admin:training');

        $request->validate([
            'nama_training'    => 'required|string|max:255',
            'training_plan_id' => 'nullable|exists:training_plans,id',
            'kategori'         => 'nullable|string|max:100',
            'jenis'            => 'nullable|string|max:100',
            'penyelenggara'    => 'required|string|max:100',
            'lokasi'           => 'nullable|string|max:255',
            'tanggal_mulai'    => 'required|date',
            'tanggal_selesai'  => 'required|date|after_or_equal:tanggal_mulai',
            'biaya_realisasi'  => 'nullable|numeric|min:0',
            'status'           => 'required|in:Terjadwal,Sedang Berjalan,Selesai,Dibatalkan',
            'deskripsi'        => 'nullable|string',
            'peserta_ids'      => 'nullable|array',
            'peserta_ids.*'    => 'uuid|exists:data_dosen_tendiks,id',
        ]);

        DB::beginTransaction();
        try {
            $user = Auth::user();
            $creator = $user ? ($user->name ?? $user->email) : 'Admin';

            // Hubungkan dengan TNA jika Training Plan dipilih
            $tnaId = null;
            $kategori = $request->kategori;
            if ($request->filled('training_plan_id')) {
                $plan = TrainingPlan::find($request->training_plan_id);
                if ($plan) {
                    $tnaId = $plan->tna_id;
                    if (!$kategori && $plan->kategori_kompetensi) {
                        $kategori = $plan->kategori_kompetensi;
                    }
                }
            }

            $training = Training::create([
                'nama_training'    => $request->nama_training,
                'training_plan_id' => $request->training_plan_id ?: null,
                'tna_id'           => $tnaId,
                'kategori'         => $kategori,
                'jenis'            => $request->jenis,
                'penyelenggara'    => $request->penyelenggara,
                'lokasi'           => $request->lokasi,
                'tanggal_mulai'    => $request->tanggal_mulai,
                'tanggal_selesai'  => $request->tanggal_selesai,
                'biaya_realisasi'  => $request->biaya_realisasi ?: 0,
                'deskripsi'        => $request->deskripsi,
                'status'           => $request->status,
                'created_by'       => $creator,
            ]);

            // Daftarkan peserta awal jika ada
            if ($request->has('peserta_ids') && is_array($request->peserta_ids)) {
                foreach ($request->peserta_ids as $karyawanId) {
                    TrainingPeserta::create([
                        'training_id'      => $training->id,
                        'karyawan_id'      => $karyawanId,
                        'status_kehadiran' => 'Hadir',
                        'is_survey_filled' => false,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin.training.show', $training->id)
                ->with('success', 'Agenda Pelatihan berhasil ditambahkan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return TsuErrorHandlerService::handleHtml(
                $e,
                '[TSU_TRAINING_STORE_FAIL]',
                'Gagal menyimpan agenda pelatihan.',
                'Training Store',
                $request
            );
        }
    }

    /**
     * Ambil Data Training untuk Form Edit (JSON)
     */
    public function editData($id)
    {
        $this->guard('edit', 'admin:training');

        $training = Training::with(['trainingPlan', 'tna'])->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data'   => [
                'id'               => $training->id,
                'nama_training'    => $training->nama_training,
                'training_plan_id' => $training->training_plan_id,
                'kategori'         => $training->kategori,
                'jenis'            => $training->jenis,
                'penyelenggara'    => $training->penyelenggara,
                'lokasi'           => $training->lokasi,
                'tanggal_mulai'    => $training->tanggal_mulai ? $training->tanggal_mulai->format('Y-m-d') : null,
                'tanggal_selesai'  => $training->tanggal_selesai ? $training->tanggal_selesai->format('Y-m-d') : null,
                'biaya_realisasi'  => $training->biaya_realisasi,
                'status'           => $training->status,
                'deskripsi'        => $training->deskripsi,
            ]
        ]);
    }

    /**
     * Update Data Agenda Pelatihan
     */
    public function update(Request $request, $id)
    {
        $this->guard('edit', 'admin:training');

        $training = Training::findOrFail($id);

        $request->validate([
            'nama_training'    => 'required|string|max:255',
            'training_plan_id' => 'nullable|exists:training_plans,id',
            'kategori'         => 'nullable|string|max:100',
            'jenis'            => 'nullable|string|max:100',
            'penyelenggara'    => 'required|string|max:100',
            'lokasi'           => 'nullable|string|max:255',
            'tanggal_mulai'    => 'required|date',
            'tanggal_selesai'  => 'required|date|after_or_equal:tanggal_mulai',
            'biaya_realisasi'  => 'nullable|numeric|min:0',
            'status'           => 'required|in:Terjadwal,Sedang Berjalan,Selesai,Dibatalkan',
            'deskripsi'        => 'nullable|string',
        ]);

        try {
            $tnaId = $training->tna_id;
            if ($request->filled('training_plan_id')) {
                $plan = TrainingPlan::find($request->training_plan_id);
                if ($plan) {
                    $tnaId = $plan->tna_id;
                }
            } else {
                $tnaId = null;
            }

            $training->update([
                'nama_training'    => $request->nama_training,
                'training_plan_id' => $request->training_plan_id ?: null,
                'tna_id'           => $tnaId,
                'kategori'         => $request->kategori,
                'jenis'            => $request->jenis,
                'penyelenggara'    => $request->penyelenggara,
                'lokasi'           => $request->lokasi,
                'tanggal_mulai'    => $request->tanggal_mulai,
                'tanggal_selesai'  => $request->tanggal_selesai,
                'biaya_realisasi'  => $request->biaya_realisasi ?: 0,
                'status'           => $request->status,
                'deskripsi'        => $request->deskripsi,
            ]);

            return back()->with('success', 'Informasi agenda pelatihan berhasil diperbarui.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal memperbarui pelatihan: ' . $e->getMessage());
        }
    }

    /**
     * Tampilan Detail Training & Catatan Absensi / Status Survei Peserta
     */
    public function show($id)
    {
        $this->guard('view', 'admin:training');

        $training = Training::with([
            'pesertas.karyawan.unit',
            'pesertas.surveyResponse',
            'trainingPlan.tna.unit',
            'tna.unit'
        ])->findOrFail($id);

        // Karyawan yang belum terdaftar di training ini
        $registeredIds = $training->pesertas->pluck('karyawan_id')->toArray();
        $availableKaryawan = DataDosenTendik::where('is_active', 1)
            ->whereNotIn('id', $registeredIds)
            ->with('unit')
            ->orderBy('nama', 'asc')
            ->get();

        // Daftar Training Plan Approved untuk jika ingin menghubungkan dari detail
        $approvedPlans = TrainingPlan::with(['tna.unit'])
            ->whereIn('status', ['Disetujui', 'Approved'])
            ->orderBy('tahun', 'desc')
            ->orderBy('kuartal', 'asc')
            ->get();

        return view('admin::training.show', [
            'title'             => 'Detail Pelatihan: ' . $training->nama_training,
            'training'          => $training,
            'availableKaryawan' => $availableKaryawan,
            'approvedPlans'     => $approvedPlans,
        ]);
    }

    /**
     * Tambah Peserta ke Training yang Sudah Ada
     */
    public function addPeserta(Request $request, $id)
    {
        $this->guard('edit', 'admin:training');

        $training = Training::findOrFail($id);

        $request->validate([
            'peserta_ids' => 'required|array',
            'peserta_ids.*' => 'uuid|exists:data_dosen_tendiks,id',
        ]);

        try {
            foreach ($request->peserta_ids as $karyawanId) {
                TrainingPeserta::firstOrCreate([
                    'training_id' => $training->id,
                    'karyawan_id' => $karyawanId,
                ], [
                    'status_kehadiran' => 'Hadir',
                    'is_survey_filled' => false,
                ]);
            }

            return back()->with('success', 'Peserta berhasil ditambahkan ke agenda pelatihan.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menambahkan peserta: ' . $e->getMessage());
        }
    }

    /**
     * Update Catatan Absensi / Kehadiran Peserta
     */
    public function updateAbsensi(Request $request, $pesertaId)
    {
        $this->guard('edit', 'admin:training');

        $request->validate([
            'status_kehadiran' => 'required|in:Hadir,Izin,Tidak Hadir',
            'catatan_kehadiran' => 'nullable|string|max:255',
        ]);

        try {
            $peserta = TrainingPeserta::findOrFail($pesertaId);
            $peserta->update([
                'status_kehadiran' => $request->status_kehadiran,
                'catatan_kehadiran' => $request->catatan_kehadiran,
            ]);

            return back()->with('success', 'Catatan absensi peserta berhasil diperbarui.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal memperbarui absensi: ' . $e->getMessage());
        }
    }

    /**
     * Hapus Peserta dari Training
     */
    public function removePeserta($pesertaId)
    {
        $this->guard('delete', 'admin:training');

        try {
            $peserta = TrainingPeserta::findOrFail($pesertaId);
            $peserta->delete();

            return back()->with('success', 'Peserta berhasil dihapus dari daftar pelatihan.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menghapus peserta: ' . $e->getMessage());
        }
    }

    /**
     * Hapus Agenda Training
     */
    public function destroy($id)
    {
        $this->guard('delete', 'admin:training');

        try {
            $training = Training::findOrFail($id);
            $training->delete();

            return redirect()->route('admin.training.index')
                ->with('success', 'Data pelatihan berhasil dihapus.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menghapus data pelatihan: ' . $e->getMessage());
        }
    }
}
