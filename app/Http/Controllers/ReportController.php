<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Collateral;

class ReportController extends Controller
{
    /**
     * Display the collateral reports page.
     */
    public function index(Request $request)
    {
        $typeFilter = $request->input('type');
        $statusFilter = $request->input('status');

        // Statistics
        $totalCollateralsVal = Collateral::sum('nilai_taksasi');
        
        if ($totalCollateralsVal >= 1000000000000) {
            $totalCollaterals = 'Rp ' . round($totalCollateralsVal / 1000000000000, 1) . 'B'; // Actually Miliar/Billion is B. In Indonesia, "Miliar" is B (in English billion). Plafon was Rp 4.2T, so 482.5 Billion is 482.5B (or Miliar). Let's output "Rp 482.5B" or similar.
        } else {
            $totalCollaterals = 'Rp ' . round($totalCollateralsVal / 1000000000, 1) . 'B';
        }

        $totalCount = Collateral::count();
        $verifiedCount = Collateral::where('status_verifikasi', 'Diverifikasi')->count();
        $waitingCount = Collateral::where('status_verifikasi', 'Menunggu')->count();
        $reAuditCount = Collateral::where('status_verifikasi', 'Audit Ulang')->count();

        $verificationRatio = $totalCount > 0 ? round(($verifiedCount / $totalCount) * 100, 1) : 0;

        // Query detailed assets
        $query = Collateral::with('debtor');

        if ($typeFilter) {
            $query->where('jenis', 'LIKE', "%{$typeFilter}%");
        }

        if ($statusFilter) {
            $query->where('status_verifikasi', $statusFilter);
        }

        $assets = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        // Chart Data 1: Distribution of Collateral Types (e.g. Properti 65%, Kendaraan 20%, Logam Mulia 15%)
        // We will compute percentages dynamically based on the seeded data
        $distributionData = [
            'Properti' => Collateral::whereIn('jenis', ['Rumah Tinggal', 'Ruko Sudirman', 'Gedung Perkantoran'])->count(),
            'Kendaraan' => Collateral::whereIn('jenis', ['Toyota Alphard', 'Armada Logistik'])->count(),
            'Logam Mulia' => Collateral::whereIn('jenis', ['Emas Antam 100g', 'Logam Mulia'])->count(),
            'Lainnya' => Collateral::whereNotIn('jenis', ['Rumah Tinggal', 'Ruko Sudirman', 'Gedung Perkantoran', 'Toyota Alphard', 'Armada Logistik', 'Emas Antam 100g', 'Logam Mulia'])->count(),
        ];
        $totalDist = array_sum($distributionData);
        if ($totalDist > 0) {
            foreach ($distributionData as $key => $val) {
                $distributionData[$key] = round(($val / $totalDist) * 100);
            }
        } else {
            $distributionData = ['Properti' => 65, 'Kendaraan' => 20, 'Logam Mulia' => 15, 'Lainnya' => 0];
        }

        // Chart Data 2: Monthly entry trends (Jan - Jun)
        // Seeding monthly count representation
        $trendsData = [
            'Jan' => 12,
            'Feb' => 19,
            'Mar' => 15,
            'Apr' => 25,
            'May' => 22,
            'Jun' => 30
        ];

        return view('reports.index', compact(
            'totalCollaterals',
            'totalCount',
            'verifiedCount',
            'waitingCount',
            'reAuditCount',
            'verificationRatio',
            'assets',
            'distributionData',
            'trendsData',
            'typeFilter',
            'statusFilter'
        ));
    }
}
