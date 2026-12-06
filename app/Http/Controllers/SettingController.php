<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Storage;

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

        return view('settings.index', compact(
            'user',
            'appName',
            'systemStatus',
            'systemVersion',
            'branches'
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
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);

        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($request->has('remove_photo') && $request->remove_photo == '1') {
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $user->profile_photo = null;
        } elseif ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            // Store new photo
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $user->profile_photo = $path;
        }

        $user->save();

        ActivityLog::create([
            'description' => "Memperbarui profil administrator: {$user->name}",
            'unit_kerja' => $user->unit_kerja,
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
            'description' => 'Memperbarui konfigurasi sistem dan daftar kantor cabang',
            'unit_kerja' => Auth::user()?->unit_kerja,
        ]);

        return redirect()->route('settings')->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }
}
