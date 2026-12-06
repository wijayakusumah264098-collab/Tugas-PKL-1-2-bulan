@extends('layouts.app')

@section('title', 'Dashboard - BRIMEN Financial Management')

@section('content')
<div class="dashboard-container animate-fade-in">
    <!-- Active Work Unit Banner -->
    <div style="background: linear-gradient(135deg, #EFF6FF 0%, #F8FAFC 100%); border: 1px solid #BFDBFE; border-radius: 12px; padding: 12px 18px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 36px; height: 36px; border-radius: 8px; background: #00529C; color: #fff; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="building-2" style="width: 18px; height: 18px;"></i>
            </div>
            <div>
                <div style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #0369A1;">Unit / Cabang Kerja Aktif</div>
                <div style="font-size: 0.98rem; font-weight: 700; color: #0F172A;">
                    {{ Auth::user()->unit_kerja ?? 'Semua Unit Kerja (Super Administrator)' }}
                </div>
            </div>
        </div>
        <span style="font-size: 0.78rem; font-weight: 600; color: #1E40AF; background: #DBEAFE; padding: 4px 12px; border-radius: 20px;">
            Peran: {{ Auth::user()->role }}
        </span>
    </div>

    <!-- Metrics Grid -->
    <div class="metrics-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
        <!-- Card 1: Total Nasabah/Berkas -->
        <div class="metric-card">
            <div class="metric-details">
                <span>Total Berkas</span>
                <h3>{{ $totalFiles }}</h3>
                <div class="metric-trend trend-neutral">
                    <i data-lucide="folder"></i> Terdaftar di sistem
                </div>
            </div>
            <div class="metric-icon-box icon-blue">
                <i data-lucide="files"></i>
            </div>
        </div>

        <!-- Card 2: Menunggu Verifikasi Dokumen -->
        <a href="{{ route('debtors.index', ['status_dokumen' => 'MENUNGGU VERIFIKASI']) }}" style="text-decoration: none; color: inherit;">
            <div class="metric-card" style="border: 1.5px solid #FCD34D;">
                <div class="metric-details">
                    <span style="color: #92400E; font-weight: 700;">Menunggu Verifikasi</span>
                    <h3 style="color: #D97706;">{{ $menungguVerifikasiCount }}</h3>
                    <div class="metric-trend" style="color: #D97706;">
                        <i data-lucide="clock"></i> Perlu ditindak Supervisor
                    </div>
                </div>
                <div class="metric-icon-box icon-yellow">
                    <i data-lucide="alert-circle"></i>
                </div>
            </div>
        </a>

        <!-- Card 3: Sudah Verifikasi -->
        <a href="{{ route('debtors.index', ['status_dokumen' => 'SUDAH VERIFIKASI']) }}" style="text-decoration: none; color: inherit;">
            <div class="metric-card" style="border: 1.5px solid #86EFAC;">
                <div class="metric-details">
                    <span style="color: #166534; font-weight: 700;">Sudah Verifikasi</span>
                    <h3 style="color: #16A34A;">{{ $sudahVerifikasiCount }}</h3>
                    <div class="metric-trend trend-up">
                        <i data-lucide="check-circle-2"></i> Dokumen Terverifikasi
                    </div>
                </div>
                <div class="metric-icon-box icon-green">
                    <i data-lucide="shield-check"></i>
                </div>
            </div>
        </a>

        <!-- Card 4: Ditolak Supervisor -->
        <a href="{{ route('debtors.index', ['status_dokumen' => 'DITOLAK']) }}" style="text-decoration: none; color: inherit;">
            <div class="metric-card" style="border: 1.5px solid #FCA5A5;">
                <div class="metric-details">
                    <span style="color: #991B1B; font-weight: 700;">Ditolak Supervisor</span>
                    <h3 style="color: #DC2626;">{{ $ditolakCount }}</h3>
                    <div class="metric-trend trend-down">
                        <i data-lucide="x-circle"></i> Perlu perbaikan CS
                    </div>
                </div>
                <div class="metric-icon-box icon-red">
                    <i data-lucide="alert-triangle"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- Smart Search Banner -->
    <div class="search-banner">
        <h3>Smart Search Arsip</h3>
        <p>Cari data debitur, nomor rekening, nomor CIF, atau letak fisik berkas secara instan di seluruh sistem.</p>
        <form action="{{ route('dashboard') }}" method="GET" class="banner-search-form">
            <div class="banner-search-box">
                <i data-lucide="search" class="banner-search-icon"></i>
                <input type="text" name="search" class="banner-search-input" placeholder="Ketik nama debitur, rekening, atau kata kunci..." value="{{ $search }}">
            </div>
        </form>
        <div class="banner-badges">
            <span class="banner-badge"><i data-lucide="info" style="width: 12px; height: 12px;"></i> Tips: Gunakan shortcut Ctrl+K untuk fokus pencarian cepat</span>
        </div>
    </div>

    <!-- Bottom Dashboard Layout -->
    <div class="dashboard-grid">
        <!-- Left Panel: Recent Files -->
        <div class="card-panel">
            <div class="panel-header">
                <h3><i data-lucide="clock" style="color: var(--primary);"></i> Berkas Terbaru</h3>
                @if($search)
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8rem;">
                        <i data-lucide="x"></i> Hapus Filter
                    </a>
                @endif
            </div>
            <div class="panel-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>ID Berkas</th>
                                <th>Nama Debitur</th>
                                <th>No. Rekening</th>
                                <th>Jenis Pinjaman</th>
                                <th>Letak Fisik</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentFiles as $file)
                                <tr>
                                    <td style="font-weight: 600; color: var(--primary);">{{ $file->id }}</td>
                                    <td>
                                        <div style="font-weight: 600;">{{ $file->debtor?->name ?? 'Debitur Terhapus' }}</div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">CIF: {{ $file->cif }}</div>
                                    </td>
                                    <td>{{ $file->nomor_rekening }}</td>
                                    <td>{{ $file->tipe_produk }}</td>
                                    <td>
                                        <span style="font-size: 0.85rem; font-weight: 500;">
                                            R: {{ $file->ruang }} / L: {{ $file->lemari }} / Rk: {{ $file->rak }} / B: {{ $file->baris }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($file->is_verified)
                                            <span class="status-badge status-lengkap">
                                                <i data-lucide="check"></i> Lengkap
                                            </span>
                                        @else
                                            <span class="status-badge status-menunggu">
                                                <i data-lucide="clock"></i> Menunggu
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 32px; color: var(--text-muted);">
                                        <i data-lucide="inbox" style="width: 48px; height: 48px; margin-bottom: 8px; stroke-width: 1;"></i>
                                        <div>Tidak ada data berkas ditemukan.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Panel: Activity Logs -->
        <div class="card-panel">
            <div class="panel-header">
                <h3><i data-lucide="activity" style="color: var(--primary);"></i> Aktivitas Sistem</h3>
            </div>
            <div class="panel-body">
                <div class="activity-list">
                    @forelse ($activityLogs as $log)
                        <div class="activity-item">
                            <div class="activity-dot">
                                <i data-lucide="circle" style="width: 8px; height: 8px; fill: var(--primary);"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-desc">{{ $log->description }}</div>
                                <div class="activity-time">{{ $log->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 24px 0; color: var(--text-muted);">
                            Tidak ada aktivitas tercatat.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
