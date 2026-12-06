<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BRIMEN Financial Management')</title>
    
    <!-- Custom Style Sheet -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    <!-- Lucide Icons -->
    <script src="https://cdn.jsdelivr.net/npm/lucide/dist/umd/lucide.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="app-container">
        
        <!-- Sidebar -->
        <aside class="app-sidebar" id="sidebar">
            <div class="sidebar-brand">
                <img src="{{ asset('images/bri-logo.png') }}" alt="Bank BRI - BRIMEN Logo" class="brand-logo" onerror="this.src='{{ asset('images/bri-logo.svg') }}'">
                <div class="brand-info">
                    <h3>BRIMEN</h3>
                    <span>Financial Management</span>
                </div>
            </div>
            
            <ul class="sidebar-menu">
                <li class="menu-item {{ Route::is('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i data-lucide="layout-dashboard"></i> Dashboard
                    </a>
                </li>

                @if (Auth::user()->isSupervisor())
                    <li class="menu-item {{ Route::is('debtors.index') && request('status_dokumen') == 'MENUNGGU VERIFIKASI' ? 'active' : '' }}">
                        <a href="{{ route('debtors.index', ['status_dokumen' => 'MENUNGGU VERIFIKASI']) }}">
                            <i data-lucide="shield-alert" style="color: #FFA048;"></i> Verifikasi Dokumen
                        </a>
                    </li>
                    <li class="menu-item {{ Route::is('debtors.index') && !request('status_dokumen') ? 'active' : '' }}">
                        <a href="{{ route('debtors.index') }}">
                            <i data-lucide="users"></i> Data Nasabah
                        </a>
                    </li>
                    <li class="menu-item {{ Route::is('reports') ? 'active' : '' }}">
                        <a href="{{ route('reports') }}">
                            <i data-lucide="file-text"></i> Laporan Agunan
                        </a>
                    </li>
                    <li class="menu-item {{ Route::is('settings') ? 'active' : '' }}">
                        <a href="{{ route('settings') }}">
                            <i data-lucide="settings"></i> Pengaturan
                        </a>
                    </li>
                @else
                    <!-- Menu CS (Customer Service) -->
                    <li class="menu-item {{ Route::is('debtors.index') ? 'active' : '' }}">
                        <a href="{{ route('debtors.index') }}">
                            <i data-lucide="users"></i> Data Nasabah & Status
                        </a>
                    </li>
                    <li class="menu-item {{ Route::is('files.create') ? 'active' : '' }}">
                        <a href="{{ route('files.create') }}">
                            <i data-lucide="file-plus"></i> Input Nasabah & Dokumen
                        </a>
                    </li>
                @endif
            </ul>
            
            <div class="sidebar-actions">
                <a href="{{ route('files.create') }}" class="btn-new-entry">
                    <i data-lucide="plus-circle"></i> Input Nasabah Baru
                </a>
            </div>
            
            <div class="sidebar-footer">
                <a href="#" class="footer-link">
                    <i data-lucide="help-circle"></i> Support
                </a>
                
                <form action="{{ route('logout') }}" method="POST" id="logout-form" style="display: none;">
                    @csrf
                </form>
                <a href="#" class="footer-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i data-lucide="log-out"></i> Logout
                </a>
            </div>
        </aside>
        
        <!-- Main Wrapper -->
        <div class="main-wrapper">
            
            <!-- Header Navbar -->
            <header class="app-header">
                <!-- Hamburger menu for mobile -->
                <button class="hamburger" id="hamburger-toggle" aria-label="Toggle Menu">
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                </button>
                
                <div class="header-search">
                    <form action="{{ route('dashboard') }}" method="GET">
                        <i data-lucide="search" class="search-icon"></i>
                        <input type="text" name="search" id="global-search" class="search-input" placeholder="Search debtors, ID, or assets... (Ctrl + K)" value="{{ request('search') }}">
                        <span class="search-shortcut">Ctrl+K</span>
                    </form>
                </div>
                
                <div class="header-tools">
                    <div class="tool-icon">
                        <i data-lucide="bell"></i>
                        <span class="notification-badge"></span>
                    </div>
                    
                    <div class="tool-icon" onclick="window.location.reload();">
                        <i data-lucide="rotate-cw"></i>
                    </div>
                    
                    <div class="user-profile">
                        <div class="profile-info">
                            <h4>{{ Auth::user()->name }}</h4>
                            <span>{{ Auth::user()->role }}@if(Auth::user()->unit_kerja) • {{ Auth::user()->unit_kerja }}@endif</span>
                        </div>
                        @if (Auth::user()->profile_photo && \Illuminate\Support\Facades\Storage::disk('public')->exists(Auth::user()->profile_photo))
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Avatar" class="profile-avatar" style="object-fit: cover;">
                        @else
                            <div class="profile-avatar-default" style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.1rem; border: 2px solid var(--primary-light); flex-shrink: 0;" title="{{ Auth::user()->name }}">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                </div>
            </header>
            
            <!-- Content Area -->
            <main class="content-body">
                <!-- Alert Success -->
                @if (session('success'))
                    <div class="alert alert-success">
                        <i data-lucide="check-circle-2"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                
                <!-- Alert Error -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <i data-lucide="alert-triangle"></i>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
    
    <!-- Script Initializations -->
    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Responsive Sidebar Toggle
        const hamburger = document.getElementById('hamburger-toggle');
        const sidebar = document.getElementById('sidebar');

        if (hamburger && sidebar) {
            hamburger.addEventListener('click', (e) => {
                sidebar.classList.toggle('active');
                e.stopPropagation();
            });

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', (e) => {
                if (sidebar.classList.contains('active') && !sidebar.contains(e.target) && e.target !== hamburger) {
                    sidebar.classList.remove('active');
                }
            });
        }

        // Global Search Shortcut key (Ctrl + K)
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                const searchInput = document.getElementById('global-search');
                if (searchInput) {
                    searchInput.focus();
                }
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
