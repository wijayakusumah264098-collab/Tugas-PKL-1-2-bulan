<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - BRIMEN Financial Management System</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/lucide/dist/umd/lucide.min.js"></script>
</head>
<body>
    <div class="auth-page">
        <div class="auth-card animate-fade-in" style="max-width: 500px;">
            <img src="https://logodownload.org/wp-content/uploads/2016/09/banco-do-brasil-logo-1.png" alt="Brimen Logo" class="auth-logo" onerror="this.src='https://placehold.co/100x100/00529c/ffffff?text=B'">
            
            <div class="auth-title">
                <h2>BRIMEN</h2>
                <p>Pendaftaran Akun Administrator</p>
            </div>
            
            @if ($errors->any())
                <div class="alert alert-danger" style="width: 100%;">
                    <i data-lucide="alert-circle" style="flex-shrink: 0;"></i>
                    <ul style="font-size: 0.85rem; padding-left: 16px; margin: 0; text-align: left;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ url('/register') }}" method="POST" class="auth-form" style="display: flex; flex-direction: column; gap: 16px;">
                @csrf
                
                <div class="form-group">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <div style="position: relative;">
                        <i data-lucide="user" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: #94A3B8;"></i>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Nama Lengkap Anda" style="padding-left: 40px;" value="{{ old('name') }}" required autofocus>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <div style="position: relative;">
                            <i data-lucide="user-check" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: #94A3B8;"></i>
                            <input type="text" name="username" id="username" class="form-control" placeholder="username" style="padding-left: 40px;" value="{{ old('username') }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <div style="position: relative;">
                            <i data-lucide="mail" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: #94A3B8;"></i>
                            <input type="email" name="email" id="email" class="form-control" placeholder="nama@brimen.co.id" style="padding-left: 40px;" value="{{ old('email') }}" required>
                        </div>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div style="position: relative;">
                            <i data-lucide="lock" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: #94A3B8;"></i>
                            <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" style="padding-left: 40px;" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <div style="position: relative;">
                            <i data-lucide="lock" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: #94A3B8;"></i>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="••••••••" style="padding-left: 40px;" required>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn-auth-submit" style="margin-top: 10px;">
                    Daftar Sekarang <i data-lucide="arrow-right" style="width: 18px; height: 18px;"></i>
                </button>
            </form>
            
            <div class="auth-help">
                Sudah memiliki akun? <a href="{{ route('login') }}" style="font-weight: 600; color: var(--primary);">Masuk di Sini</a>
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
    </script>
</body>
</html>
