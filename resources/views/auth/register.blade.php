<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Daftar Akun Baru - BRIMEN | Bank Rakyat Indonesia</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bank BRI Auth Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/bri-auth.css') }}">
    
    <!-- Lucide Icons -->
    <script src="https://cdn.jsdelivr.net/npm/lucide/dist/umd/lucide.min.js"></script>
</head>
<body class="bri-auth-body">

    <div class="bri-auth-wrapper">
        <!-- Background Ambient Effects -->
        <div class="bri-bg-decor">
            <div class="bri-grid-pattern"></div>
            <div class="bri-decor-circle-1"></div>
            <div class="bri-decor-circle-2"></div>
        </div>

        <!-- Main Container -->
        <main class="bri-main-container">
            
            <!-- LEFT PANEL: Bank BRI Corporate & BRIMEN Showcase -->
            <section class="bri-hero-panel">
                <div class="bri-hero-header">
                    <div class="bri-official-pill">
                        <span class="bri-pulse-dot"></span>
                        <span>Registrasi Pengguna Resmi Bank BRI</span>
                    </div>

                    <div class="bri-hero-brand">
                        <div class="bri-hero-logo-box">
                            <img src="{{ asset('images/bri-logo.png') }}" alt="Bank BRI Logo" class="bri-hero-logo-img">
                        </div>
                        <h1 class="bri-hero-title">
                            BRIMEN <span>Access</span>
                        </h1>
                        <p class="bri-hero-desc">
                            Pendaftaran akun operator dan administrator untuk pengelolaan dokumen agunan debitur pada ekosistem perbankan PT Bank Rakyat Indonesia (Persero) Tbk.
                        </p>
                    </div>

                    <!-- Highlight Features -->
                    <div class="bri-feature-list">
                        <div class="bri-feature-item">
                            <div class="bri-feature-icon">
                                <i data-lucide="user-check"></i>
                            </div>
                            <div class="bri-feature-content">
                                <h4>Verifikasi Akun Terpusat</h4>
                                <p>Setiap akun baru terhubung dengan data NIP dan unit kerja resmi.</p>
                            </div>
                        </div>

                        <div class="bri-feature-item">
                            <div class="bri-feature-icon">
                                <i data-lucide="shield-alert"></i>
                            </div>
                            <div class="bri-feature-content">
                                <h4>Otoritas Berjenjang</h4>
                                <p>Hak akses dibatasi sesuai penugasan analis kredit dan arsip agunan.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bri-hero-footer">
                    <div class="bri-support-hotline">
                        <i data-lucide="phone-call" style="width: 16px; height: 16px; color: #FFA048;"></i>
                        <span>Contact BRI: <strong>1500017</strong></span>
                    </div>
                    <span class="bri-tagline-badge">"Melayani Setulus Hati"</span>
                </div>
            </section>

            <!-- RIGHT PANEL: Registration Form Card -->
            <section class="bri-form-panel">
                <div>
                    <!-- Card Top Header -->
                    <div class="bri-card-header">
                        <div class="bri-card-badge">
                            <i data-lucide="user-plus" style="width: 24px; height: 24px;"></i>
                        </div>
                        <h2>Registrasi Pengguna</h2>
                        <p>Lengkapi formulir berikut untuk membuat akun akses BRIMEN</p>
                    </div>

                    <!-- Errors Alert -->
                    @if ($errors->any())
                        <div class="bri-alert-error" role="alert">
                            <i data-lucide="alert-triangle"></i>
                            <ul style="margin: 0; padding-left: 14px; text-align: left; font-size: 0.82rem;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Register Form -->
                    <form action="{{ url('/register') }}" method="POST" class="bri-form">
                        @csrf

                        <!-- Full Name -->
                        <div class="bri-form-group">
                            <label for="name" class="bri-input-label">Nama Lengkap Pegawai</label>
                            <div class="bri-input-wrap">
                                <i data-lucide="user" class="bri-input-icon"></i>
                                <input 
                                    type="text" 
                                    name="name" 
                                    id="name" 
                                    class="bri-input-field" 
                                    placeholder="Nama Lengkap sesuai data HR/SK" 
                                    value="{{ old('name') }}" 
                                    required 
                                    autofocus
                                >
                            </div>
                        </div>

                        <!-- Username & Email Grid -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div class="bri-form-group">
                                <label for="username" class="bri-input-label">Username / NIP</label>
                                <div class="bri-input-wrap">
                                    <i data-lucide="user-check" class="bri-input-icon"></i>
                                    <input 
                                        type="text" 
                                        name="username" 
                                        id="username" 
                                        class="bri-input-field" 
                                        placeholder="username" 
                                        value="{{ old('username') }}" 
                                        required
                                    >
                                </div>
                            </div>
                            <div class="bri-form-group">
                                <label for="email" class="bri-input-label">Email Resmi</label>
                                <div class="bri-input-wrap">
                                    <i data-lucide="mail" class="bri-input-icon"></i>
                                    <input 
                                        type="email" 
                                        name="email" 
                                        id="email" 
                                        class="bri-input-field" 
                                        placeholder="nama@bri.co.id" 
                                        value="{{ old('email') }}" 
                                        required
                                    >
                                </div>
                            </div>
                        </div>

                        <!-- Role Selection (Hanya CS dan SUPERVISOR) -->
                        <div class="bri-form-group">
                            <label for="role" class="bri-input-label">Peran Pengguna (Role) <span style="color: #EF4444;">*</span></label>
                            <div class="bri-input-wrap">
                                <i data-lucide="shield" class="bri-input-icon"></i>
                                <select 
                                    name="role" 
                                    id="role" 
                                    class="bri-input-field" 
                                    required 
                                    style="padding-left: 44px; appearance: auto; cursor: pointer; background-color: #fff;"
                                >
                                    <option value="" disabled {{ old('role') ? '' : 'selected' }}>-- Pilih Peran Akun --</option>
                                    <option value="CS" {{ old('role') == 'CS' ? 'selected' : '' }}>CS (Customer Service - Input & Serahkan Dokumen)</option>
                                    <option value="SUPERVISOR" {{ old('role') == 'SUPERVISOR' ? 'selected' : '' }}>SUPERVISOR (Pemeriksaan & Verifikasi Dokumen)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Password & Confirm Password Grid -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div class="bri-form-group">
                                <label for="password" class="bri-input-label">Kata Sandi</label>
                                <div class="bri-input-wrap">
                                    <i data-lucide="lock" class="bri-input-icon"></i>
                                    <input 
                                        type="password" 
                                        name="password" 
                                        id="password" 
                                        class="bri-input-field" 
                                        placeholder="Min. 8 karakter" 
                                        required
                                    >
                                </div>
                            </div>
                            <div class="bri-form-group">
                                <label for="password_confirmation" class="bri-input-label">Konfirmasi Sandi</label>
                                <div class="bri-input-wrap">
                                    <i data-lucide="check" class="bri-input-icon"></i>
                                    <input 
                                        type="password" 
                                        name="password_confirmation" 
                                        id="password_confirmation" 
                                        class="bri-input-field" 
                                        placeholder="Ulangi kata sandi" 
                                        required
                                    >
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="bri-btn-submit" style="margin-top: 8px;">
                            <span>Daftar Akun Baru</span>
                            <i data-lucide="arrow-right" style="width: 18px; height: 18px;"></i>
                        </button>
                    </form>

                    <!-- Back to Login Option -->
                    <div class="bri-secondary-actions">
                        <span>Sudah memiliki akun?</span>
                        <a href="{{ route('login') }}">Masuk di Sini</a>
                    </div>
                </div>

                <!-- BAGIAN BAWAH: Official Bank BRI Seal & Footer -->
                <div class="bri-bottom-brand-section">
                    <span class="bri-bottom-header-text">Didukung & Dioperasikan Oleh</span>
                    
                    <div class="bri-bottom-logo-wrapper">
                        <img 
                            src="{{ asset('images/bri-logo.png') }}" 
                            alt="Logo Bank BRI" 
                            class="bri-bottom-logo-img"
                        >
                    </div>

                    <div class="bri-bottom-entity-name">
                        PT BANK RAKYAT INDONESIA (PERSERO) Tbk.
                    </div>

                    <p class="bri-regulatory-note">
                        Terdaftar dan diawasi oleh Otoritas Jasa Keuangan (OJK) serta merupakan peserta penjaminan Lembaga Penjamin Simpanan (LPS).
                    </p>

                    <div class="bri-partner-badges">
                        <img src="{{ asset('images/ojk-logo.png') }}" alt="Logo Otoritas Jasa Keuangan" class="bri-ojk-badge" title="Berizin dan Diawasi oleh OJK">
                        <img src="{{ asset('images/lps-logo.svg') }}" alt="Logo Lembaga Penjamin Simpanan" class="bri-lps-badge" title="Peserta Penjaminan LPS">
                    </div>

                    <div class="bri-system-version">
                        <span class="version-dot"></span>
                        <span>BRIMEN Core v2.4.0 • Server Aktif & Aman</span>
                    </div>
                </div>

            </section>
        </main>
    </div>

    <!-- Script: Lucide Icons -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
</body>
</html>
