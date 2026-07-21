@extends('layouts.app')

@section('title', 'Dashboard - BRIMEN Financial Management')

@section('content')
<div class="dashboard-container animate-fade-in">
    <!-- Metrics Grid -->
    <div class="metrics-grid">
        <!-- Card 1: Total Berkas -->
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

        <!-- Card 2: Berkas Selesai -->
        <div class="metric-card">
            <div class="metric-details">
                <span>Terverifikasi</span>
                <h3>{{ $completedFiles }}</h3>
                <div class="metric-trend trend-up">
                    <i data-lucide="arrow-up-right"></i> {{ $completionRate }}% Rate
                </div>
            </div>
            <div class="metric-icon-box icon-green">
                <i data-lucide="check-circle"></i>
            </div>
        </div>

        <!-- Card 3: Berkas Menunggu -->
        <div class="metric-card">
            <div class="metric-details">
                <span>Menunggu Verifikasi</span>
                <h3>{{ $incompleteFiles }}</h3>
                <div class="metric-trend trend-down">
                    <i data-lucide="clock"></i> Perlu ditindak
                </div>
            </div>
            <div class="metric-icon-box icon-yellow">
                <i data-lucide="alert-circle"></i>
            </div>
        </div>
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
                                <th>Tipe Produk</th>
                                <th>Letak Fisik</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentFiles as $file)
                                <tr>
                                    <td style="font-weight: 600; color: var(--primary);">{{ $file->id }}</td>
                                    <td>
                                        <div style="font-weight: 600;">{{ $file->debtor->name }}</div>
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
