<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\MiddlewareController;
use App\Models\BukuNomorSurat;
use App\Models\MasterJenisSuratKeluar;
use App\Models\MasterUnitPembuatSurat;
use App\Models\DataDosenTendik;
use App\Services\NomorSuratGeneratorService;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class NomorSuratController extends MiddlewareController
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->registerPermissions('admin:nomor-surat');
    }

    public function index(Request $request)
    {
        $currentMonth = (int) now()->format('m');
        $currentYear = (int) now()->format('Y');

        $jenisSurats = MasterJenisSuratKeluar::active()->get();
        $units = MasterUnitPembuatSurat::active()->get();
        $karyawans = DataDosenTendik::where('is_active', 1)->orderBy('nama', 'asc')->get(['id', 'nama', 'nik']);

        // Ringkasan Statistik Bulan Ini
        $totalBulanIni = BukuNomorSurat::where('tahun', $currentYear)
            ->where('bulan_angka', $currentMonth)
            ->count();

        $totalTahunIni = BukuNomorSurat::where('tahun', $currentYear)->count();

        $totalInternalBulanIni = BukuNomorSurat::where('tahun', $currentYear)
            ->where('bulan_angka', $currentMonth)
            ->where('kode_tujuan', 'A')
            ->count();

        $totalEksternalBulanIni = BukuNomorSurat::where('tahun', $currentYear)
            ->where('bulan_angka', $currentMonth)
            ->where('kode_tujuan', 'B')
            ->count();

        $title = 'Buku Register & Generator Nomor Surat';

        return view('admin::nomor-surat.index', compact(
            'title',
            'jenisSurats',
            'units',
            'karyawans',
            'currentMonth',
            'currentYear',
            'totalBulanIni',
            'totalTahunIni',
            'totalInternalBulanIni',
            'totalEksternalBulanIni'
        ));
    }

    public function datatable(Request $request)
    {
        $query = BukuNomorSurat::with('pemohon');

        if ($request->filled('filter_tahun')) {
            $query->where('tahun', $request->filter_tahun);
        }

        if ($request->filled('filter_bulan') && $request->filter_bulan !== 'all') {
            $query->where('bulan_angka', $request->filter_bulan);
        }

        if ($request->filled('filter_tujuan') && $request->filter_tujuan !== 'all') {
            $query->where('kode_tujuan', $request->filter_tujuan);
        }

        if ($request->filled('filter_jenis') && $request->filter_jenis !== 'all') {
            $query->where('kode_jenis_surat', $request->filter_jenis);
        }

        if ($request->filled('filter_unit') && $request->filter_unit !== 'all') {
            $query->where('kode_unit', $request->filter_unit);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('nomor_surat_badge', function ($row) {
                $badgeTujuan = ($row->kode_tujuan === 'A')
                    ? '<span class="badge badge-info px-2 py-1 mr-1">Internal (A)</span>'
                    : '<span class="badge badge-warning text-dark px-2 py-1 mr-1">Eksternal (B)</span>';

                return '<div>
                    <span class="font-weight-bold text-dark font-monospace" style="font-size: 0.95rem;">' . e($row->nomor_surat_lengkap) . '</span><br>
                    ' . $badgeTujuan . '
                    <span class="badge badge-light border text-muted">No. Urut: #' . sprintf('%03d', $row->nomor_urut) . '</span>
                </div>';
            })
            ->addColumn('tanggal_format', function ($row) {
                return Carbon::parse($row->tanggal_surat)->translatedFormat('d M Y');
            })
            ->addColumn('pemohon_info', function ($row) {
                if ($row->nama_pemohon) {
                    return '<i class="fas fa-user text-primary mr-1"></i> ' . e($row->nama_pemohon);
                } elseif ($row->pemohon) {
                    return '<i class="fas fa-user text-primary mr-1"></i> ' . e($row->pemohon->nama);
                }
                return '<span class="text-muted font-italic">-</span>';
            })
            ->addColumn('file_arsip_btn', function ($row) {
                if ($row->file_arsip) {
                    return '<a href="' . route('admin.nomor-surat.download-arsip', $row->id) . '" target="_blank" class="btn btn-xs btn-outline-primary"><i class="fas fa-file-pdf mr-1"></i> File</a>';
                }
                return '<span class="text-muted small">-</span>';
            })
            ->addColumn('aksi', function ($row) {
                $btnDelete = '<button type="button" class="btn btn-xs btn-outline-danger btn-delete-nomor" data-id="' . $row->id . '" data-nomor="' . e($row->nomor_surat_lengkap) . '" title="Hapus"><i class="fas fa-trash"></i></button>';
                return '<div class="text-center">' . $btnDelete . '</div>';
            })
            ->rawColumns(['nomor_surat_badge', 'pemohon_info', 'file_arsip_btn', 'aksi'])
            ->make(true);
    }

    /**
     * Preview nomor surat berikutnya secara realtime (AJAX)
     */
    public function previewNext(Request $request)
    {
        $request->validate([
            'kode_tujuan'      => 'required|in:A,B,a,b',
            'kode_jenis_surat' => 'required|string',
            'kode_unit'        => 'required|string',
            'tanggal_surat'    => 'nullable|date',
        ]);

        $preview = NomorSuratGeneratorService::preview(
            $request->kode_tujuan,
            $request->kode_jenis_surat,
            $request->kode_unit,
            $request->tanggal_surat
        );

        return response()->json([
            'success' => true,
            'data'    => $preview,
        ]);
    }

    /**
     * Generate & Register nomor surat baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_tujuan'      => 'required|in:A,B',
            'kode_jenis_surat' => 'required|string|max:20',
            'kode_unit'        => 'required|string|max:30',
            'tanggal_surat'    => 'required|date',
            'perihal'          => 'required|string|max:500',
            'tujuan_surat'     => 'nullable|string|max:255',
            'pemohon_id'       => 'nullable|exists:data_dosen_tendiks,id',
            'nama_pemohon'     => 'nullable|string|max:150',
            'file_arsip'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'keterangan'       => 'nullable|string',
        ], [
            'perihal.required' => 'Perihal surat wajib diisi.',
            'tanggal_surat.required' => 'Tanggal surat wajib diisi.',
        ]);

        $namaPemohon = $request->nama_pemohon;
        if ($request->filled('pemohon_id') && !$namaPemohon) {
            $peg = DataDosenTendik::find($request->pemohon_id);
            if ($peg) $namaPemohon = $peg->nama;
        }

        $filePath = null;
        if ($request->hasFile('file_arsip')) {
            $file = $request->file('file_arsip');
            $fileName = 'SURAT_' . time() . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $file->getClientOriginalName());
            $filePath = $file->storeAs('private/surat_arsip', $fileName);
        }

        $record = NomorSuratGeneratorService::generateAndRegister([
            'kode_tujuan'      => $request->kode_tujuan,
            'kode_jenis_surat' => $request->kode_jenis_surat,
            'kode_unit'        => $request->kode_unit,
            'tanggal_surat'    => $request->tanggal_surat,
            'perihal'          => $request->perihal,
            'tujuan_surat'     => $request->tujuan_surat,
            'pemohon_id'       => $request->pemohon_id,
            'nama_pemohon'     => $namaPemohon,
            'file_arsip'       => $filePath,
            'keterangan'       => $request->keterangan,
            'created_by'       => Auth::user() ? Auth::user()->name : 'Admin',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Nomor surat berhasil diterbitkan: ' . $record->nomor_surat_lengkap,
            'data'    => $record,
        ]);
    }

    public function downloadArsip($id)
    {
        $surat = BukuNomorSurat::findOrFail($id);
        if (!$surat->file_arsip || !Storage::exists($surat->file_arsip)) {
            abort(404, 'Berkas arsip surat tidak ditemukan.');
        }

        return Storage::download($surat->file_arsip);
    }

    public function destroy($id)
    {
        $surat = BukuNomorSurat::findOrFail($id);
        if ($surat->file_arsip && Storage::exists($surat->file_arsip)) {
            Storage::delete($surat->file_arsip);
        }
        $surat->delete();

        return response()->json([
            'success' => true,
            'message' => 'Catatan nomor surat berhasil dihapus dari register.',
        ]);
    }
}
