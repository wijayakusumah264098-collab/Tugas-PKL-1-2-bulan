<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Debtor;
use App\Models\Collateral;
use App\Models\FileEntry;
use App\Models\ActivityLog;
use App\Support\WorkUnits;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class FileController extends Controller
{
    /**
     * Show the form to create a new file entry.
     */
    public function create()
    {
        $user = Auth::user();
        $workUnitGroups = WorkUnits::grouped();
        $userUnit = $user->hasUnitScope() ? $user->unit_kerja : null;

        return view('files.create', compact('workUnitGroups', 'userUnit'));
    }

    /**
     * Store a newly created file entry.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $hasUnitScope = $user && $user->hasUnitScope();

        $request->validate([
            // CS Mandatory Fields: SPH, Dates, Collateral Photo
            'no_sph' => ['required', 'string', 'max:255'],
            'tanggal_pencairan' => ['required', 'date'],
            'tanggal_jatuh_tempo' => ['required', 'date', 'after:tanggal_pencairan'],
            'foto_penerimaan_agunan' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:10240'],

            // Debtor fields
            'periode_pelaporan' => ['required', 'string'],
            'branch_cabang' => $hasUnitScope
                ? ['nullable', 'string']
                : ['required', 'string', Rule::in(WorkUnits::all())],
            'nomor_rekening' => ['required', 'string', 'unique:files,nomor_rekening'],
            'nama_debitur' => ['required', 'string'],
            'cif' => ['required', 'string'],
            'jenis_pinjaman' => ['nullable', 'string'],
            'total_plafon' => ['nullable', 'string'],
            'sektor_bisnis' => ['nullable', 'string'],
            'lokasi_wilayah' => ['nullable', 'string'],
            'keterangan' => ['nullable', 'string'],
            
            // Collateral fields
            'jenis_agunan' => ['required', 'string'],
            'nomor_agunan' => ['required', 'string'],
            'nama_pemilik_agunan' => ['required', 'string'],
            
            // Location fields
            'ruang' => ['required', 'string'],
            'lemari' => ['required', 'string'],
            'rak' => ['required', 'string'],
            'baris' => ['required', 'string'],
            'keterangan_tambahan' => ['nullable', 'string'],
            
            // Status fields
            'has_physical_file' => ['nullable', 'string'], // "1" or "0"
        ], [
            'tanggal_jatuh_tempo.after' => 'Tanggal Jatuh Tempo tidak bisa dikonfirmasi jika kurang dari atau sama dengan Tanggal Pencairan. Tanggal Jatuh Tempo harus melebihi Tanggal Pencairan.',
        ]);

        try {
            DB::beginTransaction();

            // Handle foto penerimaan agunan upload
            $fotoPath = null;
            if ($request->hasFile('foto_penerimaan_agunan')) {
                $fotoPath = $request->file('foto_penerimaan_agunan')->store('agunan_photos', 'public');
            }

            // Parse total plafon numeric value
            $rawPlafon = $request->input('total_plafon', '750000000');
            $cleanPlafon = preg_replace('/[^0-9]/', '', $rawPlafon);
            $plafonVal = !empty($cleanPlafon) ? (float) $cleanPlafon : 750000000;

            // Sector & Wilayah values
            $unitKerja = $hasUnitScope ? $user->unit_kerja : $request->branch_cabang;

            $sectorVal = $request->filled('sektor_bisnis') 
                ? (str_starts_with($request->sektor_bisnis, 'Sektor: ') ? $request->sektor_bisnis : 'Sektor: ' . $request->sektor_bisnis)
                : 'Sektor: Jasa Umum';

            $wilayahVal = $request->filled('lokasi_wilayah') 
                ? $request->lokasi_wilayah 
                : $unitKerja;

            $keteranganVal = $request->input('keterangan', $request->input('keterangan_tambahan'));

            $jenisPinjamanVal = $request->input('jenis_pinjaman', 'KUR Mikro');

            // 1. Create Debtor
            $debtorId = 'DB-' . rand(10000, 99999);
            $debtor = Debtor::create([
                'id' => $debtorId,
                'nomor_rekening' => $request->nomor_rekening,
                'cif' => $request->cif,
                'no_sph' => $request->no_sph,
                'tanggal_pencairan' => $request->tanggal_pencairan,
                'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
                'jenis_pinjaman' => $jenisPinjamanVal,
                'name' => $request->nama_debitur,
                'sector' => $sectorVal,
                'total_plafon' => $plafonVal,
                'lokasi_wilayah' => $wilayahVal,
                'unit_kerja' => $unitKerja,
                'status' => 'LANCAR',
                'status_dokumen' => 'MENUNGGU VERIFIKASI',
                'foto_penerimaan_agunan' => $fotoPath,
                'keterangan' => $keteranganVal,
                'submitted_by' => Auth::id(),
            ]);

            // 2. Create Collateral
            $collateralId = 'AGN-' . date('Y') . '-' . rand(1000, 9999);
            $collateral = Collateral::create([
                'id' => $collateralId,
                'debtor_id' => $debtorId,
                'jenis' => $request->jenis_agunan,
                'nilai_taksasi' => $plafonVal,
                'nomor_agunan' => $request->nomor_agunan,
                'nama_pemilik' => $request->nama_pemilik_agunan,
                'status_verifikasi' => 'Menunggu',
                'tanggal_audit' => null,
            ]);

            // 3. Create File Entry
            $fileId = 'DR-' . rand(10000, 99999);
            $fileEntry = FileEntry::create([
                'id' => $fileId,
                'debtor_id' => $debtorId,
                'collateral_id' => $collateralId,
                'tipe_produk' => $jenisPinjamanVal,
                'nomor_rekening' => $request->nomor_rekening,
                'cif' => $request->cif,
                'periode_pelaporan' => $request->periode_pelaporan,
                'branch_cabang' => $unitKerja,
                'unit_kerja' => $unitKerja,
                'ruang' => $request->ruang,
                'lemari' => $request->lemari,
                'rak' => $request->rak,
                'baris' => $request->baris,
                'box' => null,
                'keterangan_tambahan' => $keteranganVal,
                'is_verified' => false,
                'has_physical_file' => $request->has_physical_file === '1',
                'tanggal_masuk' => date('Y-m-d'),
            ]);

            // 4. Log the activity
            $actorName = Auth::user() ? Auth::user()->name : 'CS';
            ActivityLog::create([
                'description' => "CS {$actorName} menyerahkan berkas & dokumen debitur #{$debtorId} - {$request->nama_debitur} (No SPH: {$request->no_sph}) ke Supervisor",
                'unit_kerja' => $unitKerja,
            ]);

            DB::commit();

            return redirect()->route('debtors.index')->with('success', 'Dokumen debitur berhasil diserahkan ke Supervisor untuk diverifikasi.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menyimpan berkas: ' . $e->getMessage()])->withInput();
        }
    }
}
