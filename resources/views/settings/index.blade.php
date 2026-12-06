@extends('layouts.app')

@section('title', 'Pengaturan - BRIMEN Financial Management')

@section('content')
<div class="settings-container animate-fade-in">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-title-area">
            <h2>Pengaturan Sistem</h2>
            <p>Kelola profil admin, foto profil, dan konfigurasi variabel aplikasi.</p>
        </div>
    </div>

    <!-- Layout Grid: Tab Sidebar & Content -->
    <div class="settings-grid" style="display: grid; grid-template-columns: 240px 1fr; gap: 28px; align-items: start;">
        
        <!-- Tabs Navigation Card -->
        <div class="card-panel" style="padding: 12px;">
            <div class="tab-navigation" style="display: flex; flex-direction: column; gap: 6px;">
                <button class="settings-tab-btn active" id="tab-profile-btn" onclick="switchTab('profile')">
                    <i data-lucide="user"></i> Profil Admin
                </button>
                <button class="settings-tab-btn" id="tab-system-btn" onclick="switchTab('system')">
                    <i data-lucide="sliders"></i> Pengaturan Aplikasi
                </button>
            </div>
        </div>

        <!-- Tab Contents Card Panel -->
        <div class="card-panel">
            
            <!-- Tab Panel 1: Profil Admin -->
            <div class="settings-panel" id="panel-profile">
                <div class="panel-header">
                    <h3><i data-lucide="user" style="color: var(--primary);"></i> Profil Administrator</h3>
                </div>
                <div class="panel-body">
                    <form action="{{ route('settings.profile') }}" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 20px; max-width: 600px;">
                        @csrf
                        
                        <!-- Foto Profil Section -->
                        <div class="form-group">
                            <label class="form-label" style="font-weight: 600; display: block; margin-bottom: 8px;">Foto Profil</label>
                            <div style="display: flex; align-items: center; gap: 20px;">
                                <div style="position: relative;">
                                    @if ($user->profile_photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->profile_photo))
                                        <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}" id="photo-preview" style="width: 84px; height: 84px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-light); box-shadow: var(--shadow-sm);">
                                    @else
                                        <div id="initials-avatar" style="width: 84px; height: 84px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 2rem; border: 3px solid var(--primary-light); box-shadow: var(--shadow-sm);">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <img src="" alt="Preview" id="photo-preview" style="width: 84px; height: 84px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-light); box-shadow: var(--shadow-sm); display: none;">
                                    @endif
                                </div>
                                <div style="display: flex; flex-direction: column; gap: 8px; flex: 1;">
                                    <input type="file" name="profile_photo" id="profile_photo_input" accept="image/*" class="search-input" style="width: 100%; background: #fff; font-size: 0.85rem; padding: 8px;" onchange="previewImage(this)">
                                    <span style="font-size: 0.75rem; color: var(--text-light);">Format: JPG, PNG, GIF, WEBP (Maks. 2MB). Jika belum diisi, foto akan menggunakan avatar default.</span>
                                    
                                    @if ($user->profile_photo)
                                        <label style="font-size: 0.8rem; color: var(--danger); display: flex; align-items: center; gap: 6px; cursor: pointer; margin-top: 4px;">
                                            <input type="checkbox" name="remove_photo" value="1"> Hapus foto profil saat ini (kembali ke default)
                                        </label>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 4px 0;">

                        <div class="form-group">
                            <label for="name" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Nama Lengkap</label>
                            <input type="text" name="name" id="name" class="search-input" value="{{ old('name', $user->name) }}" required style="width: 100%; background: #fff;">
                        </div>

                        <div class="form-group">
                            <label class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Unit / Cabang Kerja</label>
                            <input type="text" class="search-input" value="{{ $user->unit_kerja ?? 'Semua Unit Kerja (Super Administrator)' }}" disabled style="width: 100%; background: #F1F5F9; color: #334155; font-weight: 600;">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label for="username" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Username</label>
                                <input type="text" name="username" id="username" class="search-input" value="{{ old('username', $user->username) }}" required style="width: 100%; background: #fff;">
                            </div>
                            <div class="form-group">
                                <label for="email" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Email</label>
                                <input type="email" name="email" id="email" class="search-input" value="{{ old('email', $user->email) }}" required style="width: 100%; background: #fff;">
                            </div>
                        </div>

                        <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 10px 0;">

                        <div>
                            <h4 style="font-size: 0.9rem; margin-bottom: 12px; color: var(--text-muted);">Ubah Password (Kosongkan jika tidak diubah)</h4>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                                <div class="form-group">
                                    <label for="password" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Password Baru</label>
                                    <input type="password" name="password" id="password" class="search-input" style="width: 100%; background: #fff;">
                                </div>
                                <div class="form-group">
                                    <label for="password_confirmation" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Konfirmasi Password</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="search-input" style="width: 100%; background: #fff;">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="align-self: flex-start; padding: 12px 24px; font-weight: 600;">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Tab Panel 2: Pengaturan Aplikasi -->
            <div class="settings-panel" id="panel-system" style="display: none;">
                <div class="panel-header">
                    <h3><i data-lucide="sliders" style="color: var(--primary);"></i> Konfigurasi Sistem Utama</h3>
                </div>
                <div class="panel-body">
                    <form action="{{ route('settings.system') }}" method="POST" style="display: flex; flex-direction: column; gap: 20px; max-width: 600px;">
                        @csrf
                        
                        <div class="form-group">
                            <label for="app_name" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Nama Aplikasi / Instansi</label>
                            <input type="text" name="app_name" id="app_name" class="search-input" value="{{ old('app_name', $appName) }}" required style="width: 100%; background: #fff;">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label for="system_version" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Versi Sistem</label>
                                <input type="text" name="system_version" id="system_version" class="search-input" value="{{ old('system_version', $systemVersion) }}" required style="width: 100%; background: #fff;">
                            </div>
                            <div class="form-group">
                                <label for="system_status" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Status Sistem</label>
                                <select name="system_status" id="system_status" class="search-input" required style="width: 100%; background: #fff; padding-left: 12px;">
                                    <option value="Normal" {{ $systemStatus == 'Normal' ? 'selected' : '' }}>Normal / Aktif</option>
                                    <option value="Degradation" {{ $systemStatus == 'Degradation' ? 'selected' : '' }}>Degradasi Layanan</option>
                                    <option value="Maintenance" {{ $systemStatus == 'Maintenance' ? 'selected' : '' }}>Pemeliharaan (Maintenance)</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="branches_raw" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Daftar Kantor Cabang (Pisahkan dengan koma)</label>
                            <textarea name="branches_raw" id="branches_raw" class="search-input" rows="4" style="width: 100%; background: #fff; height: auto; padding: 12px;" required placeholder="e.g. Kantor Cabang Jakarta Selatan, Kantor Cabang Surabaya">{{ implode(', ', $branches) }}</textarea>
                            <span style="font-size: 0.75rem; color: var(--text-light); margin-top: 4px; display: block;">Masukkan nama cabang pengelola secara berurutan dipisahkan dengan karakter koma ( , )</span>
                        </div>

                        <button type="submit" class="btn btn-primary" style="align-self: flex-start; padding: 12px 24px; font-weight: 600;">
                            Simpan Konfigurasi
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* Premium Tab Sidebar Styles */
    .settings-tab-btn {
        background: none;
        border: none;
        padding: 14px 18px;
        text-align: left;
        width: 100%;
        border-radius: var(--radius-sm);
        font-weight: 600;
        font-size: 0.95rem;
        color: var(--text-muted);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: var(--transition);
        outline: none;
    }

    .settings-tab-btn:hover {
        background-color: var(--primary-light);
        color: var(--primary);
    }

    .settings-tab-btn.active {
        background-color: var(--primary);
        color: #FFFFFF !important;
        box-shadow: var(--shadow-sm);
    }
</style>
@endsection

@section('scripts')
<script>
    function switchTab(tabId) {
        const btnProfile = document.getElementById('tab-profile-btn');
        const btnSystem = document.getElementById('tab-system-btn');

        const panelProfile = document.getElementById('panel-profile');
        const panelSystem = document.getElementById('panel-system');

        btnProfile.classList.remove('active');
        btnSystem.classList.remove('active');

        panelProfile.style.display = 'none';
        panelSystem.style.display = 'none';

        if (tabId === 'profile') {
            btnProfile.classList.add('active');
            panelProfile.style.display = 'block';
        } else if (tabId === 'system') {
            btnSystem.classList.add('active');
            panelSystem.style.display = 'block';
        }
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('photo-preview');
                const initials = document.getElementById('initials-avatar');
                
                preview.src = e.target.result;
                preview.style.display = 'block';
                if (initials) {
                    initials.style.display = 'none';
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
