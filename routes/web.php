<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DebtorController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;

// Authentication Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Authenticated Routes (Protected by session auth)
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Debtor Management
    Route::get('/debtors', [DebtorController::class, 'index'])->name('debtors.index');
    Route::post('/debtors/{id}/update', [DebtorController::class, 'update'])->name('debtors.update');
    Route::post('/debtors/{id}/delete', [DebtorController::class, 'destroy'])->name('debtors.destroy');
    Route::get('/debtors/export', [DebtorController::class, 'export'])->name('debtors.export');
    Route::post('/debtors/{id}/approve', [DebtorController::class, 'approve'])->name('debtors.approve');
    Route::post('/debtors/{id}/reject', [DebtorController::class, 'reject'])->name('debtors.reject');
    Route::post('/debtors/{id}/resubmit', [DebtorController::class, 'resubmit'])->name('debtors.resubmit');

    // File Management
    Route::get('/files/create', [FileController::class, 'create'])->name('files.create');
    Route::post('/files', [FileController::class, 'store'])->name('files.store');

    // Collateral Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings');
    Route::post('/settings/profile', [SettingController::class, 'updateProfile'])->name('settings.profile');
    Route::post('/settings/system', [SettingController::class, 'updateSystem'])->name('settings.system');
});
