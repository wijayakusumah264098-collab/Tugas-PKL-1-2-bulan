<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - BRIMEN Financial Management System</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/lucide/dist/umd/lucide.min.js"></script>
</head>
<body>
    <div class="auth-page">
        <div class="auth-card animate-fade-in">
            <img src="https://logodownload.org/wp-content/uploads/2016/09/banco-do-brasil-logo-1.png" alt="Brimen Logo" class="auth-logo" onerror="this.src='https://placehold.co/100x100/00529c/ffffff?text=B'">
            
            <div class="auth-title">
                <h2>BRIMEN</h2>
                <p>Financial Management System</p>
            </div>
            
            @if ($errors->any())
                <div class="alert alert-danger" style="width: 100%;">
                    <i data-lucide="alert-circle" style="flex-shrink: 0;"></i>
                    <span style="font-size: 0.85rem;">{{ $errors->first() }}</span>
                </div>
            @endif
            
            <form action="{{ url('/login') }}" method="POST" class="auth-form">
                @csrf
                
                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <div style="position: relative;">
                        <i data-lucide="user" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: #94A3B8;"></i>
                        <input type="text" name="username" id="username" class="form-control" placeholder="Enter your username" style="padding-left: 40px;" value="{{ old('username') }}" required autofocus>
                    </div>
                </div>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <label for="password" class="form-label" style="margin-bottom: 0;">Password</label>
                        <a href="#" class="form-link" style="font-size: 0.75rem; font-weight: 600; color: var(--primary);" onclick="alert('Silakan hubungi Administrator atau IT Support untuk mereset kata sandi Anda.')">Lupa Kata Sandi?</a>
                    </div>
                    <div style="position: relative;">
                        <i data-lucide="lock" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: #94A3B8;"></i>
                        <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" style="padding-left: 40px; padding-right: 40px;" required>
                        <button type="button" id="toggle-password" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #94A3B8; display: flex; align-items: center; justify-content: center;">
                            <i data-lucide="eye" id="eye-icon" style="width: 18px; height: 18px;"></i>
                        </button>
                    </div>
                </div>
                
                <div class="auth-actions">
                    <label class="radio-label">
                        <input type="checkbox" name="remember" class="radio-input">
                        <span>Ingat perangkat ini</span>
                    </label>
                </div>
                
                <button type="submit" class="btn-auth-submit">
                    Masuk <i data-lucide="arrow-right" style="width: 18px; height: 18px;"></i>
                </button>
            </form>
            
            <div class="auth-help">
                Belum punya akun? <a href="{{ route('register') }}" style="font-weight: 600; color: var(--primary);">Daftar Baru</a>
                <span style="margin: 0 8px; color: #CBD5E1;">|</span>
                Butuh bantuan? <a href="#" style="font-weight: 600; color: var(--primary);" onclick="alert('Hubungi IT Support: support@brimen.co.id | Ekstensi: 2901')">IT Support</a>
            </div>
            
            <div class="auth-system-status">
                <span class="status-dot"></span>
                <span>Sistem Berjalan Normal</span>
                <span style="margin: 0 8px; color: #CBD5E1;">|</span>
                <span>v2.4.0-STABLE</span>
            </div>
        </div>
    </div>
    
    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Password Show/Hide Toggle
        const passwordInput = document.getElementById('password');
        const togglePasswordBtn = document.getElementById('toggle-password');
        const eyeIcon = document.getElementById('eye-icon');

        if (togglePasswordBtn && passwordInput) {
            togglePasswordBtn.addEventListener('click', () => {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Toggle Lucide Icon
                if (type === 'text') {
                    eyeIcon.setAttribute('data-lucide', 'eye-off');
                } else {
                    eyeIcon.setAttribute('data-lucide', 'eye');
                }
                lucide.createIcons();
            });
        }
    </script>
</body>
</html>
