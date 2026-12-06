<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Collateral;
use App\Models\FileEntry;

class ReportController extends Controller
{
    /**
     * Display the collateral reports page.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $typeFilter = $request->input('type');
        $statusFilter = $request->input('status');

        // Statistics (scoped to user's work unit)
        $totalCollateralsVal = Collateral::forUser($user)->sum('nilai_taksasi');
        
        if ($totalCollateralsVal >= 1000000000000) {
            $totalCollaterals = 'Rp ' . round($totalCollateralsVal / 1000000000000, 1) . 'B';
        } else {
            $totalCollaterals = 'Rp ' . round($totalCollateralsVal / 1000000000, 1) . 'B';
        }

        $totalCount = Collateral::forUser($user)->count();
        $verifiedCount = Collateral::forUser($user)->where('status_verifikasi', 'Diverifikasi')->count();
        $waitingCount = Collateral::forUser($user)->where('status_verifikasi', 'Menunggu')->count();
        $reAuditCount = Collateral::forUser($user)->where('status_verifikasi', 'Audit Ulang')->count();

        $verificationRatio = $totalCount > 0 ? round(($verifiedCount / $totalCount) * 100, 1) : 0;

        // Query detailed assets
        $query = Collateral::forUser($user)->with('debtor');

        if ($typeFilter) {
            $query->where('jenis', 'LIKE', "%{$typeFilter}%");
        }

        if ($statusFilter) {
            $query->where('status_verifikasi', $statusFilter);
        }

        $assets = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        // Chart Data 1: Distribution of Collateral Types (scoped to user's work unit)
        $distributionData = [
            'Properti' => Collateral::forUser($user)->whereIn('jenis', ['Rumah Tinggal', 'Ruko', 'Ruko Sudirman', 'Gedung Perkantoran'])->count(),
            'Kendaraan' => Collateral::forUser($user)->whereIn('jenis', ['Toyota Alphard', 'Armada Logistik'])->count(),
            'Logam Mulia' => Collateral::forUser($user)->whereIn('jenis', ['Emas Antam 100g', 'Logam Mulia'])->count(),
            'Lainnya' => Collateral::forUser($user)->whereNotIn('jenis', ['Rumah Tinggal', 'Ruko', 'Ruko Sudirman', 'Gedung Perkantoran', 'Toyota Alphard', 'Armada Logistik', 'Emas Antam 100g', 'Logam Mulia'])->count(),
        ];
        $totalDist = array_sum($distributionData);
        if ($totalDist > 0) {
            foreach ($distributionData as $key => $val) {
                $distributionData[$key] = round(($val / $totalDist) * 100);
            }
        } else {
            $distributionData = ['Properti' => 0, 'Kendaraan' => 0, 'Logam Mulia' => 0, 'Lainnya' => 0];
        }

        // Chart Data 2: Monthly entry trends over the last 6 months (scoped to user's work unit)
        $trendsData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $trendsData[$month->format('M')] = 0;
        }
        $recentEntries = FileEntry::forUser($user)
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->get(['created_at']);
        foreach ($recentEntries as $entry) {
            $label = $entry->created_at?->format('M');
            if ($label && array_key_exists($label, $trendsData)) {
                $trendsData[$label]++;
            }
        }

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
