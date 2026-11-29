<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Masuk - BRIMEN | Bank Rakyat Indonesia</title>
    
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
                        <span>Portal Resmi Internal Bank BRI</span>
                    </div>

                    <div class="bri-hero-brand">
                        <div class="bri-hero-logo-box">
                            <img src="{{ asset('images/bri-logo.png') }}" alt="Bank BRI Logo" class="bri-hero-logo-img">
                        </div>
                        <h1 class="bri-hero-title">
                            BRIMEN <span>System</span>
                        </h1>
                        <p class="bri-hero-desc">
                            Sistem Manajemen Dokumen & Agunan Kredit Terpadu PT Bank Rakyat Indonesia (Persero) Tbk. Menghadirkan tata kelola berkas pembiayaan yang aman, terstruktur, dan akuntabel.
                        </p>
                    </div>

                    <!-- Highlight Features -->
                    <div class="bri-feature-list">
                        <div class="bri-feature-item">
                            <div class="bri-feature-icon">
                                <i data-lucide="shield-check"></i>
                            </div>
                            <div class="bri-feature-content">
                                <h4>Bank-Grade Security</h4>
                                <p>Proteksi data berlapis dengan enkripsi standar industri perbankan.</p>
                            </div>
                        </div>

                        <div class="bri-feature-item">
                            <div class="bri-feature-icon">
                                <i data-lucide="folder-archive"></i>
                            </div>
                            <div class="bri-feature-content">
                                <h4>Manajemen Berkas & Agunan</h4>
                                <p>Pengarsipan digital perjanjian kredit, sertifikat, dan jaminan debitur.</p>
                            </div>
                        </div>

                        <div class="bri-feature-item">
                            <div class="bri-feature-icon">
                                <i data-lucide="activity"></i>
                            </div>
                            <div class="bri-feature-content">
                                <h4>Pemantauan Portofolio Real-Time</h4>
                                <p>Pelacakan status berkas dan riwayat mutasi agunan secara transparan.</p>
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

            <!-- RIGHT PANEL: Login Form Card -->
            <section class="bri-form-panel">
                <div>
                    <!-- Card Top Header -->
                    <div class="bri-card-header">
                        <div class="bri-card-badge">
                            <i data-lucide="lock-keyhole" style="width: 24px; height: 24px;"></i>
                        </div>
                        <h2>Masuk ke Akun</h2>
                        <p>Silakan masukkan kredensial akun Anda untuk mengakses sistem</p>
                    </div>

                    <!-- Error Alert -->
                    @if ($errors->any())
                        <div class="bri-alert-error" role="alert">
                            <i data-lucide="alert-triangle"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    @if (session('status'))
                        <div class="bri-alert-error" style="background: #ECFDF5; border-color: #A7F3D0; border-left-color: #10B981; color: #065F46;" role="alert">
                            <i data-lucide="check-circle" style="color: #10B981;"></i>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    <!-- Demo Roles Quick Selector -->
                    <div style="background: #F0F9FF; border: 1px solid #BAE6FD; border-radius: 10px; padding: 12px; margin-bottom: 20px;">
                        <div style="font-size: 0.78rem; font-weight: 700; color: #0369A1; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; display: flex; align-items: center; gap: 6px;">
                            <i data-lucide="shield" style="width: 14px; height: 14px;"></i> Akses Sistem (2 Peran):
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                            <button type="button" onclick="fillLogin('cs', 'password')" style="background: #fff; border: 1px solid #93C5FD; border-radius: 8px; padding: 8px; text-align: left; cursor: pointer; transition: all 0.2s;">
                                <div style="font-size: 0.8rem; font-weight: 700; color: #1D4ED8;">CS (Customer Service)</div>
                                <div style="font-size: 0.7rem; color: #64748B;">cs / password</div>
                            </button>
                            <button type="button" onclick="fillLogin('supervisor', 'password')" style="background: #fff; border: 1px solid #FDBA74; border-radius: 8px; padding: 8px; text-align: left; cursor: pointer; transition: all 0.2s;">
                                <div style="font-size: 0.8rem; font-weight: 700; color: #C2410C;">SUPERVISOR</div>
                                <div style="font-size: 0.7rem; color: #64748B;">supervisor / password</div>
                            </button>
                        </div>
                    </div>

                    <!-- Login Form -->
                    <form action="{{ url('/login') }}" method="POST" class="bri-form" autocomplete="on">
                        @csrf

                        <!-- Username Field -->
                        <div class="bri-form-group">
                            <label for="username" class="bri-input-label">Username / Nomor Induk Pegawai</label>
                            <div class="bri-input-wrap">
                                <i data-lucide="user" class="bri-input-icon"></i>
                                <input 
                                    type="text" 
                                    name="username" 
                                    id="username" 
                                    class="bri-input-field" 
                                    placeholder="Masukkan username atau NIP" 
                                    value="{{ old('username') }}" 
                                    required 
                                    autofocus
                                    autocomplete="username"
                                >
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="bri-form-group">
                            <label for="password" class="bri-input-label">Kata Sandi</label>
                            <div class="bri-input-wrap">
                                <i data-lucide="lock" class="bri-input-icon"></i>
                                <input 
                                    type="password" 
                                    name="password" 
                                    id="password" 
                                    class="bri-input-field" 
                                    placeholder="••••••••••••" 
                                    required 
                                    autocomplete="current-password"
                                    style="padding-right: 44px;"
                                >
                                <button 
                                    type="button" 
                                    id="toggle-password" 
                                    class="bri-btn-toggle-eye" 
                                    aria-label="Tampilkan atau sembunyikan kata sandi"
                                    title="Tampilkan / Sembunyikan"
                                >
                                    <i data-lucide="eye" id="eye-icon"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Remember & Forgot Options -->
                        <div class="bri-form-row">
                            <label class="bri-checkbox-label">
                                <input type="checkbox" name="remember" class="bri-checkbox-input" id="remember">
                                <span>Ingat perangkat ini</span>
                            </label>
                            <a href="javascript:void(0)" class="bri-forgot-link" id="btn-forgot-password">
                                Lupa Kata Sandi?
                            </a>
                        </div>

                        <!-- Submit Button with BRI Blue & Orange Stripe -->
                        <button type="submit" class="bri-btn-submit">
                            <span>Masuk ke Sistem</span>
                            <i data-lucide="arrow-right" style="width: 18px; height: 18px;"></i>
                        </button>
                    </form>

                    <!-- Secondary Register & Help Options -->
                    <div class="bri-secondary-actions">
                        <span>Belum memiliki akun BRIMEN?</span>
                        <a href="{{ route('register') }}">Daftar Pengguna Baru</a>
                        <span style="margin: 0 6px; color: #CBD5E1;">•</span>
                        <a href="javascript:void(0)" id="btn-open-help">Bantuan IT</a>
                    </div>
                </div>

                <!-- ========================================================
                     BAGIAN BAWAH TAMPILAN LOGIN: Official Bank BRI Seal & Footer
                     (Requested explicitly by user)
                     ======================================================== -->
                <div class="bri-bottom-brand-section">
                    <span class="bri-bottom-header-text">Didukung & Dioperasikan Oleh</span>
                    
                    <!-- Official Bank BRI Logo -->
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

                    <!-- OJK & LPS Regulatory Badges -->
                    <div class="bri-partner-badges">
                        <img src="{{ asset('images/ojk-logo.png') }}" alt="Logo Otoritas Jasa Keuangan" class="bri-ojk-badge" title="Berizin dan Diawasi oleh OJK">
                        <img src="{{ asset('images/lps-logo.svg') }}" alt="Logo Lembaga Penjamin Simpanan" class="bri-lps-badge" title="Peserta Penjaminan LPS">
                    </div>

                    <!-- System Version & Status -->
                    <div class="bri-system-version">
                        <span class="version-dot"></span>
                        <span>BRIMEN Core v2.4.0 • Server Aktif & Aman</span>
                    </div>
                </div>

            </section>
        </main>
    </div>

    <!-- Interactive Modal: Reset Password & IT Support Info -->
    <div class="bri-modal-overlay" id="help-modal">
        <div class="bri-modal-card">
            <button class="bri-modal-close" id="btn-close-modal" aria-label="Tutup Dialog">
                <i data-lucide="x" style="width: 18px; height: 18px;"></i>
            </button>
            <div class="bri-modal-icon-badge">
                <i data-lucide="headphones" style="width: 24px; height: 24px;"></i>
            </div>
            <h3>Pusat Bantuan & Reset Sandi</h3>
            <p>
                Untuk alasan kepatuhan dan keamanan perbankan Bank BRI, perubahan kredensial dan pembukaan akun terkunci diverifikasi langsung oleh Unit IT & Operasional.
            </p>

            <div class="bri-contact-box">
                <div class="bri-contact-item">
                    <i data-lucide="mail"></i>
                    <span>Email: <strong>it.support@bri.co.id</strong></span>
                </div>
                <div class="bri-contact-item">
                    <i data-lucide="phone"></i>
                    <span>Ekstensi Kantor: <strong>2901 / 2902</strong></span>
                </div>
                <div class="bri-contact-item">
                    <i data-lucide="clock"></i>
                    <span>Jam Layanan: <strong>07:30 - 17:00 WIB</strong></span>
                </div>
            </div>

            <button type="button" class="bri-modal-btn" id="btn-modal-understood">
                Saya Mengerti
            </button>
        </div>
    </div>

    <!-- Script: Password Visibility Toggle & Modal Interactions -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize Lucide Icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            // Quick fill login for CS & SUPERVISOR
            window.fillLogin = function(u, p) {
                document.getElementById('username').value = u;
                document.getElementById('password').value = p;
            };

            // Password Show/Hide Toggle
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.getElementById('toggle-password');
            const eyeIcon = document.getElementById('eye-icon');

            if (togglePasswordBtn && passwordInput && eyeIcon) {
                togglePasswordBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    
                    eyeIcon.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');
                    if (typeof lucide !== 'undefined') {
                        lucide.createIcons();
                    }
                });
            }

            // Help Modal Controls
            const modal = document.getElementById('help-modal');
            const btnForgot = document.getElementById('btn-forgot-password');
            const btnHelp = document.getElementById('btn-open-help');
            const btnClose = document.getElementById('btn-close-modal');
            const btnUnderstood = document.getElementById('btn-modal-understood');

            function openModal() {
                if (modal) {
                    modal.classList.add('active');
                }
            }

            function closeModal() {
                if (modal) {
                    modal.classList.remove('active');
                }
            }

            if (btnForgot) btnForgot.addEventListener('click', openModal);
            if (btnHelp) btnHelp.addEventListener('click', openModal);
            if (btnClose) btnClose.addEventListener('click', closeModal);
            if (btnUnderstood) btnUnderstood.addEventListener('click', closeModal);

            if (modal) {
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) {
                        closeModal();
                    }
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && modal && modal.classList.contains('active')) {
                    closeModal();
                }
            });
        });
    </script>
</body>
</html>
