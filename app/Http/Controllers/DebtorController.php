<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Debtor;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class DebtorController extends Controller
{
    /**
     * Display a listing of the debtors.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search');
        $status = $request->input('status');
        $statusDokumen = $request->input('status_dokumen');

        // Statistics (scoped to user's work unit)
        $totalDebtors = Debtor::forUser($user)->count();
        
        // Sum total plafon
        $totalPlafonVal = Debtor::forUser($user)->sum('total_plafon');
        // Format to string (T for Trillion, B for Billion)
        if ($totalPlafonVal >= 1000000000000) {
            $totalPlafon = 'Rp ' . round($totalPlafonVal / 1000000000000, 1) . 'T';
        } else {
            $totalPlafon = 'Rp ' . round($totalPlafonVal / 1000000000, 1) . 'B';
        }

        // Calculate verified collateral ratio
        $totalCollaterals = \App\Models\Collateral::forUser($user)->count();
        $verifiedCollaterals = \App\Models\Collateral::forUser($user)->where('status_verifikasi', 'Diverifikasi')->count();
        $verifiedRatio = $totalCollaterals > 0 ? round(($verifiedCollaterals / $totalCollaterals) * 100, 1) : 0;

        // Count non-lancar debtors (tunggakan count)
        $tunggakanCount = Debtor::forUser($user)->whereIn('status', ['PERHATIAN', 'MACET'])->count();

        // Count status dokumen verifikasi
        $menungguVerifikasiCount = Debtor::forUser($user)->where('status_dokumen', 'MENUNGGU VERIFIKASI')->count();
        $sudahVerifikasiCount = Debtor::forUser($user)->where('status_dokumen', 'SUDAH VERIFIKASI')->count();
        $ditolakCount = Debtor::forUser($user)->where('status_dokumen', 'DITOLAK')->count();

        // Query
        $query = Debtor::forUser($user)->with(['collaterals', 'files', 'submitter', 'verifier'])->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'LIKE', "%{$search}%")
                  ->orWhere('nomor_rekening', 'LIKE', "%{$search}%")
                  ->orWhere('cif', 'LIKE', "%{$search}%")
                  ->orWhere('no_sph', 'LIKE', "%{$search}%")
                  ->orWhere('jenis_pinjaman', 'LIKE', "%{$search}%")
                  ->orWhere('name', 'LIKE', "%{$search}%")
                  ->orWhere('sector', 'LIKE', "%{$search}%")
                  ->orWhere('lokasi_wilayah', 'LIKE', "%{$search}%")
                  ->orWhereHas('files', function ($fq) use ($search) {
                      $fq->where('nomor_rekening', 'LIKE', "%{$search}%")
                         ->orWhere('cif', 'LIKE', "%{$search}%")
                         ->orWhere('tipe_produk', 'LIKE', "%{$search}%");
                  });
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($statusDokumen) {
            $query->where('status_dokumen', $statusDokumen);
        }

        // Default pagination size is 10
        $debtors = $query->paginate(10)->withQueryString();

        return view('debtors.index', compact(
            'debtors',
            'totalDebtors',
            'totalPlafon',
            'verifiedRatio',
            'tunggakanCount',
            'menungguVerifikasiCount',
            'sudahVerifikasiCount',
            'ditolakCount',
            'search',
            'status',
            'statusDokumen'
        ));
    }

    /**
     * Update the specified debtor.
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $debtor = Debtor::findOrFail($id);
        abort_unless($debtor->belongsToUserUnit($user), 403, 'Akses ditolak: Anda hanya dapat mengelola data pada unit kerja Anda sendiri.');

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nomor_rekening' => ['nullable', 'string', 'max:255'],
            'cif' => ['nullable', 'string', 'max:255'],
            'no_sph' => ['nullable', 'string', 'max:255'],
            'tanggal_pencairan' => ['nullable', 'date'],
            'tanggal_jatuh_tempo' => ['nullable', 'date', 'after:tanggal_pencairan'],
            'jenis_pinjaman' => ['nullable', 'string', 'max:255'],
            'sector' => ['nullable', 'string', 'max:255'],
            'total_plafon' => ['nullable', 'numeric'],
            'lokasi_wilayah' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:LANCAR,PERHATIAN,KURANG LANCAR,DIRAGUKAN,MACET'],
            'foto_penerimaan_agunan' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:10240'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'tanggal_jatuh_tempo.after' => 'Tanggal Jatuh Tempo tidak bisa dikonfirmasi jika kurang dari atau sama dengan Tanggal Pencairan. Tanggal harus melebihi tanggal pencairan.',
        ]);

        $debtor->name = $request->name;
        if ($request->filled('nomor_rekening')) {
            $debtor->nomor_rekening = $request->nomor_rekening;
        }
        if ($request->filled('cif')) {
            $debtor->cif = $request->cif;
        }
        if ($request->filled('no_sph')) {
            $debtor->no_sph = $request->no_sph;
        }
        if ($request->filled('tanggal_pencairan')) {
            $debtor->tanggal_pencairan = $request->tanggal_pencairan;
        }
        if ($request->filled('tanggal_jatuh_tempo')) {
            $debtor->tanggal_jatuh_tempo = $request->tanggal_jatuh_tempo;
        }
        if ($request->filled('jenis_pinjaman')) {
            $debtor->jenis_pinjaman = $request->jenis_pinjaman;
        }
        if ($request->has('sector')) {
            $debtor->sector = $request->sector;
        }
        if ($request->has('total_plafon')) {
            $debtor->total_plafon = $request->total_plafon;
        }
        if ($request->has('lokasi_wilayah')) {
            $debtor->lokasi_wilayah = $request->lokasi_wilayah;
        }
        $debtor->status = $request->status;
        $debtor->keterangan = $request->keterangan;

        // Handle foto penerimaan agunan upload
        if ($request->hasFile('foto_penerimaan_agunan')) {
            // Delete old photo if exists
            if ($debtor->foto_penerimaan_agunan && Storage::disk('public')->exists($debtor->foto_penerimaan_agunan)) {
                Storage::disk('public')->delete($debtor->foto_penerimaan_agunan);
            }
            $path = $request->file('foto_penerimaan_agunan')->store('agunan_photos', 'public');
            $debtor->foto_penerimaan_agunan = $path;
        }

        $debtor->save();

        // Sync nomor_rekening, cif, & tipe_produk to files table if populated
        $fileUpdate = [];
        if ($request->filled('nomor_rekening')) $fileUpdate['nomor_rekening'] = $request->nomor_rekening;
        if ($request->filled('cif')) $fileUpdate['cif'] = $request->cif;
        if ($request->filled('jenis_pinjaman')) $fileUpdate['tipe_produk'] = $request->jenis_pinjaman;
        
        if (!empty($fileUpdate)) {
            $debtor->files()->update($fileUpdate);
        }

        // Log the activity
        ActivityLog::create([
            'description' => "Memperbarui Data Debitur {$debtor->name} (Rekening: {$debtor->nomor_rekening})",
            'unit_kerja' => $debtor->unit_kerja,
        ]);

        return redirect()->route('debtors.index')->with('success', "Data debitur {$debtor->name} berhasil diperbarui.");
    }

    /**
     * Soft delete the specified debtor.
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $debtor = Debtor::findOrFail($id);
        abort_unless($debtor->belongsToUserUnit($user), 403, 'Akses ditolak: Anda hanya dapat mengelola data pada unit kerja Anda sendiri.');
        $name = $debtor->name;
        $unitKerja = $debtor->unit_kerja;
        $debtor->delete();

        // Log the activity
        ActivityLog::create([
            'description' => "Menghapus Debitur {$name} ({$id}) - Dipindahkan ke sampah",
            'unit_kerja' => $unitKerja,
        ]);

        return redirect()->route('debtors.index')->with('success', "Debitur {$name} berhasil dihapus (Soft Delete).");
    }

    /**
     * Approve debtor document by Supervisor.
     */
    public function approve(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->isSupervisor()) {
            return back()->withErrors(['error' => 'Hanya SUPERVISOR yang memiliki hak akses untuk menyetujui dokumen.']);
        }

        $debtor = Debtor::findOrFail($id);
        abort_unless($debtor->belongsToUserUnit($user), 403, 'Akses ditolak: Supervisor hanya dapat memverifikasi dokumen dari unit kerja yang sama.');
        $debtor->status_dokumen = 'SUDAH VERIFIKASI';
        $debtor->verified_by = $user->id;
        $debtor->verified_at = now();
        $debtor->catatan_penolakan = null;
        $debtor->save();

        // Also update any files and collaterals to verified
        $debtor->collaterals()->update([
            'status_verifikasi' => 'Diverifikasi',
            'tanggal_audit' => now()->toDateString()
        ]);
        $debtor->files()->update(['is_verified' => true]);

        ActivityLog::create([
            'description' => "Supervisor {$user->name} menyetujui verifikasi dokumen debitur {$debtor->name} (SPH: " . ($debtor->no_sph ?? '-') . ")",
            'unit_kerja' => $debtor->unit_kerja,
        ]);

        return redirect()->back()->with('success', "Dokumen debitur {$debtor->name} berhasil diterima dan berstatus SUDAH VERIFIKASI.");
    }

    /**
     * Reject debtor document by Supervisor.
     */
    public function reject(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->isSupervisor()) {
            return back()->withErrors(['error' => 'Hanya SUPERVISOR yang memiliki hak akses untuk menolak dokumen.']);
        }

        $request->validate([
            'catatan_penolakan' => ['required', 'string', 'max:1000'],
        ]);

        $debtor = Debtor::findOrFail($id);
        abort_unless($debtor->belongsToUserUnit($user), 403, 'Akses ditolak: Supervisor hanya dapat menolak dokumen dari unit kerja yang sama.');
        $debtor->status_dokumen = 'DITOLAK';
        $debtor->catatan_penolakan = $request->catatan_penolakan;
        $debtor->verified_by = $user->id;
        $debtor->verified_at = now();
        $debtor->save();

        // Also update file & collateral status to not verified
        $debtor->collaterals()->update(['status_verifikasi' => 'Audit Ulang']);
        $debtor->files()->update(['is_verified' => false]);

        ActivityLog::create([
            'description' => "Supervisor {$user->name} menolak dokumen debitur {$debtor->name}. Alasan: {$request->catatan_penolakan}",
            'unit_kerja' => $debtor->unit_kerja,
        ]);

        return redirect()->back()->with('success', "Dokumen debitur {$debtor->name} telah ditolak dan dikembalikan ke CS untuk perbaikan data.");
    }

    /**
     * Re-submit document by CS after correcting rejected data.
     */
    public function resubmit(Request $request, $id)
    {
        $user = Auth::user();

        $debtor = Debtor::findOrFail($id);
        abort_unless($debtor->belongsToUserUnit($user), 403, 'Akses ditolak: Anda hanya dapat menyerahkan ulang dokumen milik unit kerja Anda sendiri.');

        $request->validate([
            'no_sph' => ['required', 'string', 'max:255'],
            'tanggal_pencairan' => ['required', 'date'],
            'tanggal_jatuh_tempo' => ['required', 'date', 'after:tanggal_pencairan'],
            'name' => ['required', 'string', 'max:255'],
            'nomor_rekening' => ['required', 'string', 'max:255'],
            'cif' => ['required', 'string', 'max:255'],
            'jenis_pinjaman' => ['nullable', 'string', 'max:255'],
            'foto_penerimaan_agunan' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:10240'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'tanggal_jatuh_tempo.after' => 'Tanggal Jatuh Tempo tidak bisa dikonfirmasi jika kurang dari atau sama dengan Tanggal Pencairan. Tanggal harus melebihi tanggal pencairan.',
        ]);

        $debtor->no_sph = $request->no_sph;
        $debtor->tanggal_pencairan = $request->tanggal_pencairan;
        $debtor->tanggal_jatuh_tempo = $request->tanggal_jatuh_tempo;
        $debtor->name = $request->name;
        $debtor->nomor_rekening = $request->nomor_rekening;
        $debtor->cif = $request->cif;
        if ($request->filled('jenis_pinjaman')) {
            $debtor->jenis_pinjaman = $request->jenis_pinjaman;
        }
        if ($request->filled('keterangan')) {
            $debtor->keterangan = $request->keterangan;
        }

        // Upload photo if new provided
        if ($request->hasFile('foto_penerimaan_agunan')) {
            if ($debtor->foto_penerimaan_agunan && Storage::disk('public')->exists($debtor->foto_penerimaan_agunan)) {
                Storage::disk('public')->delete($debtor->foto_penerimaan_agunan);
            }
            $path = $request->file('foto_penerimaan_agunan')->store('agunan_photos', 'public');
            $debtor->foto_penerimaan_agunan = $path;
        }

        // Set status back to MENUNGGU VERIFIKASI
        $debtor->status_dokumen = 'MENUNGGU VERIFIKASI';
        $debtor->catatan_penolakan = null;
        $debtor->submitted_by = $user->id;
        $debtor->save();

        // Sync to files
        $debtor->files()->update([
            'nomor_rekening' => $request->nomor_rekening,
            'cif' => $request->cif,
            'tipe_produk' => $request->jenis_pinjaman ?? 'KUR Mikro',
            'is_verified' => false,
        ]);

        ActivityLog::create([
            'description' => "CS {$user->name} menyerahkan ulang dokumen debitur {$debtor->name} (No SPH: {$request->no_sph}) ke Supervisor",
            'unit_kerja' => $debtor->unit_kerja,
        ]);

        return redirect()->route('debtors.index')->with('success', "Data debitur {$debtor->name} berhasil diperbaiki dan diserahkan kembali ke Supervisor.");
    }

    /**
     * Simulate excel export.
     */
    public function export(Request $request)
    {
        $user = Auth::user();

        // Simple download simulator
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="data-master-debitur.csv"',
        ];

        $debtors = Debtor::forUser($user)->get();
        
        $callback = function() use ($debtors) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No Rekening Pinjaman', 'Nama Debitur', 'CIF', 'Sektor', 'Total Plafon', 'Unit Kerja', 'Lokasi Wilayah', 'Status']);

            foreach ($debtors as $debtor) {
                fputcsv($file, [
                    $debtor->nomor_rekening,
                    $debtor->name,
                    $debtor->cif,
                    $debtor->sector,
                    $debtor->total_plafon,
                    $debtor->unit_kerja,
                    $debtor->lokasi_wilayah,
                    $debtor->status
                ]);
            }
            fclose($file);
        };

        // Log export activity
        ActivityLog::create([
            'description' => "Mengekspor Data Debitur ke format CSV/Excel oleh {$user->name}",
            'unit_kerja' => $user->unit_kerja,
        ]);

        return response()->stream($callback, 200, $headers);
    }
}
