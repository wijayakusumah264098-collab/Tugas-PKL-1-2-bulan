<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\FileEntry;
use App\Models\ActivityLog;
use App\Models\Debtor;

class DashboardController extends Controller
{
    /**
     * Show the dashboard home.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search');

        // Statistics (scoped to user's work unit)
        $totalFiles = FileEntry::forUser($user)->count();
        $completedFiles = FileEntry::forUser($user)->where('is_verified', true)->count();
        $incompleteFiles = FileEntry::forUser($user)->where('is_verified', false)->count();

        // Dokumen Verification Stats
        $menungguVerifikasiCount = Debtor::forUser($user)->where('status_dokumen', 'MENUNGGU VERIFIKASI')->count();
        $sudahVerifikasiCount = Debtor::forUser($user)->where('status_dokumen', 'SUDAH VERIFIKASI')->count();
        $ditolakCount = Debtor::forUser($user)->where('status_dokumen', 'DITOLAK')->count();

        // Calculate Completion Rate
        $completionRate = $totalFiles > 0 ? round(($completedFiles / $totalFiles) * 100, 1) : 0;

        // Query files for "Terbaru" table
        $filesQuery = FileEntry::forUser($user)
            ->with(['debtor', 'collateral'])
            ->whereHas('debtor')
            ->orderBy('created_at', 'desc');

        if ($search) {
            $filesQuery->where(function ($query) use ($search) {
                $query->where('id', 'LIKE', "%{$search}%")
                      ->orWhere('nomor_rekening', 'LIKE', "%{$search}%")
                      ->orWhere('cif', 'LIKE', "%{$search}%")
                      ->orWhere('tipe_produk', 'LIKE', "%{$search}%")
                      ->orWhereHas('debtor', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }

        $recentFiles = $filesQuery->take(5)->get();

        // Activity Logs
        $activityLogs = ActivityLog::forUser($user)->orderBy('created_at', 'desc')->take(10)->get();

        return view('dashboard.index', compact(
            'totalFiles',
            'completedFiles',
            'incompleteFiles',
            'completionRate',
            'menungguVerifikasiCount',
            'sudahVerifikasiCount',
            'ditolakCount',
            'recentFiles',
            'activityLogs',
            'search'
        ));
    }
}
