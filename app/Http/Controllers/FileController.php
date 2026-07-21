<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Debtor;
use App\Models\Collateral;
use App\Models\FileEntry;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;

class FileController extends Controller
{
    /**
     * Show the form to create a new file entry.
     */
    public function create()
    {
        // Load configurations from settings
        $branches = json_decode(Setting::get('office_branches', '[]'), true);
        $ruangOptions = json_decode(Setting::get('ruang_options', '[]'), true);
        $lemariOptions = json_decode(Setting::get('lemari_options', '[]'), true);
        $rakOptions = json_decode(Setting::get('rak_options', '[]'), true);
        $barisOptions = json_decode(Setting::get('baris_options', '[]'), true);

        return view('files.create', compact(
            'branches',
            'ruangOptions',
            'lemariOptions',
            'rakOptions',
            'barisOptions'
        ));
    }

    /**
     * Store a newly created file entry.
     */
    public function store(Request $request)
    {
        $request->validate([
            // Debtor fields
            'periode_pelaporan' => ['required', 'string'],
            'branch_cabang' => ['required', 'string'],
            'nomor_rekening' => ['required', 'string', 'unique:files,nomor_rekening'],
            'nama_debitur' => ['required', 'string'],
            'cif' => ['required', 'string'],
            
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
            'is_verified' => ['required', 'string'], // "1" or "0"
            'has_physical_file' => ['required', 'string'], // "1" or "0"
        ]);

        try {
            DB::beginTransaction();

            // 1. Create Debtor
            $debtorId = 'DB-' . rand(10000, 99999);
            $debtor = Debtor::create([
                'id' => $debtorId,
                'name' => $request->nama_debitur,
                'sector' => 'Sektor: Jasa Umum', // default sector
                'total_plafon' => 750000000, // default Rp 750 Juta
                'lokasi_wilayah' => str_replace('Kantor Cabang ', '', $request->branch_cabang),
                'status' => 'LANCAR',
            ]);

            // 2. Create Collateral
            $collateralId = 'AGN-' . date('Y') . '-' . rand(1000, 9999);
            $isVerifiedVal = $request->is_verified === '1';
            $statusVerification = $isVerifiedVal ? 'Diverifikasi' : 'Menunggu';
            
            $collateral = Collateral::create([
                'id' => $collateralId,
                'debtor_id' => $debtorId,
                'jenis' => $request->jenis_agunan,
                'nilai_taksasi' => 750000000, // default Rp 750 Juta
                'nomor_agunan' => $request->nomor_agunan,
                'nama_pemilik' => $request->nama_pemilik_agunan,
                'status_verifikasi' => $statusVerification,
                'tanggal_audit' => $isVerifiedVal ? date('Y-m-d') : null,
            ]);

            // 3. Create File Entry
            $fileId = 'DR-' . rand(10000, 99999);
            $fileEntry = FileEntry::create([
                'id' => $fileId,
                'debtor_id' => $debtorId,
                'collateral_id' => $collateralId,
                'tipe_produk' => 'Kredit Retail', // default product type
                'nomor_rekening' => $request->nomor_rekening,
                'cif' => $request->cif,
                'periode_pelaporan' => $request->periode_pelaporan,
                'branch_cabang' => $request->branch_cabang,
                'ruang' => $request->ruang,
                'lemari' => $request->lemari,
                'rak' => $request->rak,
                'baris' => $request->baris,
                'keterangan_tambahan' => $request->keterangan_tambahan,
                'is_verified' => $isVerifiedVal,
                'has_physical_file' => $request->has_physical_file === '1',
                'tanggal_masuk' => date('Y-m-d'),
            ]);

            // 4. Log the activity
            ActivityLog::create([
                'description' => "Menambahkan Berkas Baru #{$fileId} - Debitur {$request->nama_debitur}"
            ]);

            DB::commit();

            return redirect()->route('dashboard')->with('success', 'Berkas baru berhasil ditambahkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menyimpan berkas: ' . $e->getMessage()])->withInput();
        }
    }
}
