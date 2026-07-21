@extends('layouts.app')

@section('title', 'Pengaturan - BRIMEN Financial Management')

@section('content')
<div class="settings-container animate-fade-in">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-title-area">
            <h2>Pengaturan Sistem</h2>
            <p>Kelola profil admin, konfigurasi variabel aplikasi, dan pilihan letak berkas arsip.</p>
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
                <button class="settings-tab-btn" id="tab-locations-btn" onclick="switchTab('locations')">
                    <i data-lucide="archive"></i> Pilihan Letak Berkas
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
                    <form action="{{ route('settings.profile') }}" method="POST" style="display: flex; flex-direction: column; gap: 20px; max-width: 600px;">
                        @csrf
                        
                        <div class="form-group">
                            <label for="name" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Nama Lengkap</label>
                            <input type="text" name="name" id="name" class="search-input" value="{{ old('name', $user->name) }}" required style="width: 100%; background: #fff;">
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

            <!-- Tab Panel 3: Pilihan Letak Berkas -->
            <div class="settings-panel" id="panel-locations" style="display: none;">
                <div class="panel-header">
                    <h3><i data-lucide="archive" style="color: var(--primary);"></i> Pengaturan Dropdown Penempatan Arsip</h3>
                </div>
                <div class="panel-body">
                    <form action="{{ route('settings.locations') }}" method="POST" style="display: flex; flex-direction: column; gap: 20px; max-width: 600px;">
                        @csrf
                        
                        <div class="form-group">
                            <label for="ruang_raw" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Pilihan Ruang (Pisahkan dengan koma)</label>
                            <input type="text" name="ruang_raw" id="ruang_raw" class="search-input" value="{{ implode(', ', $ruangOptions) }}" required style="width: 100%; background: #fff;">
                        </div>

                        <div class="form-group">
                            <label for="lemari_raw" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Pilihan Lemari (Pisahkan dengan koma)</label>
                            <input type="text" name="lemari_raw" id="lemari_raw" class="search-input" value="{{ implode(', ', $lemariOptions) }}" required style="width: 100%; background: #fff;">
                        </div>

                        <div class="form-group">
                            <label for="rak_raw" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Pilihan Rak (Pisahkan dengan koma)</label>
                            <input type="text" name="rak_raw" id="rak_raw" class="search-input" value="{{ implode(', ', $rakOptions) }}" required style="width: 100%; background: #fff;">
                        </div>

                        <div class="form-group">
                            <label for="baris_raw" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Pilihan Baris (Pisahkan dengan koma)</label>
                            <input type="text" name="baris_raw" id="baris_raw" class="search-input" value="{{ implode(', ', $barisOptions) }}" required style="width: 100%; background: #fff;">
                        </div>

                        <button type="submit" class="btn btn-primary" style="align-self: flex-start; padding: 12px 24px; font-weight: 600;">
                            Perbarui Pilihan Letak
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
        // Tab buttons
        const btnProfile = document.getElementById('tab-profile-btn');
        const btnSystem = document.getElementById('tab-system-btn');
        const btnLocations = document.getElementById('tab-locations-btn');

        // Tab panels
        const panelProfile = document.getElementById('panel-profile');
        const panelSystem = document.getElementById('panel-system');
        const panelLocations = document.getElementById('panel-locations');

        // Remove active states
        btnProfile.classList.remove('active');
        btnSystem.classList.remove('active');
        btnLocations.classList.remove('active');

        // Hide panels
        panelProfile.style.display = 'none';
        panelSystem.style.display = 'none';
        panelLocations.style.display = 'none';

        // Activate selected tab & panel
        if (tabId === 'profile') {
            btnProfile.classList.add('active');
            panelProfile.style.display = 'block';
        } else if (tabId === 'system') {
            btnSystem.classList.add('active');
            panelSystem.style.display = 'block';
        } else if (tabId === 'locations') {
            btnLocations.classList.add('active');
            panelLocations.style.display = 'block';
        }
    }
</script>
@endsection
