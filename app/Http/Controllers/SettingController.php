<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    /**
     * Show the settings index page.
     */
    public function index()
    {
        $user = Auth::user();

        // Get general settings
        $appName = Setting::get('app_name', 'BRIMEN Financial Management System');
        $systemStatus = Setting::get('system_status', 'Normal');
        $systemVersion = Setting::get('system_version', 'v2.4.0-STABLE');
        $branches = json_decode(Setting::get('office_branches', '[]'), true);

        // Get location settings
        $ruangOptions = json_decode(Setting::get('ruang_options', '[]'), true);
        $lemariOptions = json_decode(Setting::get('lemari_options', '[]'), true);
        $rakOptions = json_decode(Setting::get('rak_options', '[]'), true);
        $barisOptions = json_decode(Setting::get('baris_options', '[]'), true);

        return view('settings.index', compact(
            'user',
            'appName',
            'systemStatus',
            'systemVersion',
            'branches',
            'ruangOptions',
            'lemariOptions',
            'rakOptions',
            'barisOptions'
        ));
    }

    /**
     * Update user profile settings.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        ActivityLog::create([
            'description' => "Memperbarui profil administrator: {$user->name}"
        ]);

        return redirect()->route('settings')->with('success', 'Profil administrator berhasil diperbarui.');
    }

    /**
     * Update system general configurations.
     */
    public function updateSystem(Request $request)
    {
        $request->validate([
            'app_name' => ['required', 'string', 'max:255'],
            'system_status' => ['required', 'string', 'max:255'],
            'system_version' => ['required', 'string', 'max:255'],
            'branches_raw' => ['required', 'string'], // Comma-separated list
        ]);

        Setting::set('app_name', $request->app_name, 'general');
        Setting::set('system_status', $request->system_status, 'general');
        Setting::set('system_version', $request->system_version, 'general');

        // Convert raw text lines or comma-separated string to json
        $branches = array_filter(array_map('trim', explode(',', $request->branches_raw)));
        Setting::set('office_branches', json_encode(array_values($branches)), 'general');

        ActivityLog::create([
            'description' => 'Memperbarui konfigurasi sistem dan daftar kantor cabang'
        ]);

        return redirect()->route('settings')->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }

    /**
     * Update storage location slot options.
     */
    public function updateLocations(Request $request)
    {
        $request->validate([
            'ruang_raw' => ['required', 'string'],
            'lemari_raw' => ['required', 'string'],
            'rak_raw' => ['required', 'string'],
            'baris_raw' => ['required', 'string'],
        ]);

        $ruang = array_filter(array_map('trim', explode(',', $request->ruang_raw)));
        $lemari = array_filter(array_map('trim', explode(',', $request->lemari_raw)));
        $rak = array_filter(array_map('trim', explode(',', $request->rak_raw)));
        $baris = array_filter(array_map('trim', explode(',', $request->baris_raw)));

        Setting::set('ruang_options', json_encode(array_values($ruang)), 'location');
        Setting::set('lemari_options', json_encode(array_values($lemari)), 'location');
        Setting::set('rak_options', json_encode(array_values($rak)), 'location');
        Setting::set('baris_options', json_encode(array_values($baris)), 'location');

        ActivityLog::create([
            'description' => 'Memperbarui pilihan slots letak berkas (Ruang/Lemari/Rak/Baris)'
        ]);

        return redirect()->route('settings')->with('success', 'Pilihan letak berkas berhasil diperbarui.');
    }
}
