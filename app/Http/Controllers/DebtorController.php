<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Debtor;
use App\Models\ActivityLog;

class DebtorController extends Controller
{
    /**
     * Display a listing of the debtors.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        // Statistics
        $totalDebtors = Debtor::count();
        
        // Sum total plafon
        $totalPlafonVal = Debtor::sum('total_plafon');
        // Format to string (T for Trillion, B for Billion)
        if ($totalPlafonVal >= 1000000000000) {
            $totalPlafon = 'Rp ' . round($totalPlafonVal / 1000000000000, 1) . 'T';
        } else {
            $totalPlafon = 'Rp ' . round($totalPlafonVal / 1000000000, 1) . 'B';
        }

        // Calculate verified collateral ratio
        // We'll calculate it based on total collaterals
        $totalCollaterals = \App\Models\Collateral::count();
        $verifiedCollaterals = \App\Models\Collateral::where('status_verifikasi', 'Diverifikasi')->count();
        $verifiedRatio = $totalCollaterals > 0 ? round(($verifiedCollaterals / $totalCollaterals) * 100, 1) : 0;

        // Count non-lancar debtors (tunggakan count)
        $tunggakanCount = Debtor::whereIn('status', ['PERHATIAN', 'MACET'])->count();

        // Query
        $query = Debtor::with(['collaterals', 'files']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'LIKE', "%{$search}%")
                  ->orWhere('name', 'LIKE', "%{$search}%")
                  ->orWhere('sector', 'LIKE', "%{$search}%")
                  ->orWhere('lokasi_wilayah', 'LIKE', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        // Default pagination size is 5 for testing and mockup consistency
        $debtors = $query->paginate(10)->withQueryString();

        return view('debtors.index', compact(
            'debtors',
            'totalDebtors',
            'totalPlafon',
            'verifiedRatio',
            'tunggakanCount',
            'search',
            'status'
        ));
    }

    /**
     * Soft delete the specified debtor.
     */
    public function destroy($id)
    {
        $debtor = Debtor::findOrFail($id);
        $name = $debtor->name;
        $debtor->delete();

        // Log the activity
        ActivityLog::create([
            'description' => "Menghapus Debitur {$name} ({$id}) - Dipindahkan ke sampah"
        ]);

        return redirect()->route('debtors.index')->with('success', "Debitur {$name} berhasil dihapus (Soft Delete).");
    }

    /**
     * Simulate excel export.
     */
    public function export(Request $request)
    {
        // Simple download simulator
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="data-master-debitur.csv"',
        ];

        $debtors = Debtor::all();
        
        $callback = function() use ($debtors) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID Debitur', 'Nama Debitur', 'Sektor', 'Total Plafon', 'Lokasi Wilayah', 'Status']);

            foreach ($debtors as $debtor) {
                fputcsv($file, [
                    $debtor->id,
                    $debtor->name,
                    $debtor->sector,
                    $debtor->total_plafon,
                    $debtor->lokasi_wilayah,
                    $debtor->status
                ]);
            }
            fclose($file);
        };

        // Log export activity
        ActivityLog::create([
            'description' => 'Mengekspor Data Debitur ke format CSV/Excel oleh Admin'
        ]);

        return response()->stream($callback, 200, $headers);
    }
}
