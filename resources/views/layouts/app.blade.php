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
                <img src="https://logodownload.org/wp-content/uploads/2016/09/banco-do-brasil-logo-1.png" alt="Brimen Logo" class="brand-logo" onerror="this.src='https://placehold.co/80x80/00529c/ffffff?text=B'">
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
                <li class="menu-item {{ Route::is('debtors.index') ? 'active' : '' }}">
                    <a href="{{ route('debtors.index') }}">
                        <i data-lucide="users"></i> Debtors
                    </a>
                </li>
                <li class="menu-item {{ Route::is('reports') ? 'active' : '' }}">
                    <a href="{{ route('reports') }}">
                        <i data-lucide="bar-chart-3"></i> Collateral
                    </a>
                </li>
                <li class="menu-item {{ Route::is('reports') ? 'active' : '' }}">
                    <a href="{{ route('reports') }}">
                        <i data-lucide="file-text"></i> Reports
                    </a>
                </li>
                <li class="menu-item {{ Route::is('settings') ? 'active' : '' }}">
                    <a href="{{ route('settings') }}">
                        <i data-lucide="settings"></i> Settings
                    </a>
                </li>
            </ul>
            
            <div class="sidebar-actions">
                <a href="{{ route('files.create') }}" class="btn-new-entry">
                    <i data-lucide="plus-circle"></i> New Entry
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
                            <span>{{ Auth::user()->role }}</span>
                        </div>
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=150" alt="Avatar" class="profile-avatar" onerror="this.src='https://placehold.co/150/00529c/ffffff?text=Admin'">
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
