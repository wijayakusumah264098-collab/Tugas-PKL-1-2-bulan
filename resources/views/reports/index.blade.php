@extends('layouts.app')

@section('title', 'Laporan Agunan - BRIMEN Financial Management')

@section('content')
<div class="reports-container animate-fade-in">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-title-area">
            <h2>Laporan & Analisis Agunan</h2>
            <p>
                Visualisasi sebaran aset agunan, trend pendaftaran, dan audit kepatuhan dokumen
                @if (Auth::user()->unit_kerja)
                    • <strong style="color: #00529C;">{{ Auth::user()->unit_kerja }}</strong>
                @endif
            </p>
        </div>
        <div class="page-actions-area">
            <button onclick="window.print();" class="btn btn-secondary">
                <i data-lucide="printer"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="metrics-grid">
        <div class="metric-card">
            <div class="metric-details">
                <span>Total Nilai Taksasi</span>
                <h3>{{ $totalCollaterals }}</h3>
                <div class="metric-trend trend-neutral">
                    <i data-lucide="landmark"></i> Taksasi aset terdaftar
                </div>
            </div>
            <div class="metric-icon-box icon-blue">
                <i data-lucide="calculator"></i>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-details">
                <span>Rasio Verifikasi</span>
                <h3>{{ $verificationRatio }}%</h3>
                <div class="metric-trend trend-up">
                    <i data-lucide="check-circle-2"></i> {{ $verifiedCount }} dari {{ $totalCount }} Agunan
                </div>
            </div>
            <div class="metric-icon-box icon-green">
                <i data-lucide="shield-check"></i>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-details">
                <span>Menunggu Verifikasi</span>
                <h3>{{ $waitingCount }}</h3>
                <div class="metric-trend trend-neutral">
                    <i data-lucide="hourglass"></i> Perlu verifikasi berkas
                </div>
            </div>
            <div class="metric-icon-box icon-yellow">
                <i data-lucide="clock"></i>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-details">
                <span>Audit Ulang / Risiko</span>
                <h3>{{ $reAuditCount }}</h3>
                <div class="metric-trend trend-down">
                    <i data-lucide="alert-triangle"></i> Dokumen bermasalah
                </div>
            </div>
            <div class="metric-icon-box icon-red">
                <i data-lucide="alert-octagon"></i>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="charts-row" style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 28px; margin-bottom: 32px;">
        <!-- Chart 1: Distribution (Doughnut) -->
        <div class="card-panel">
            <div class="panel-header">
                <h3><i data-lucide="pie-chart" style="color: var(--primary);"></i> Distribusi Jenis Agunan</h3>
            </div>
            <div class="panel-body" style="height: 320px; display: flex; align-items: center; justify-content: center; position: relative;">
                <canvas id="collateralDistributionChart" style="max-height: 100%; max-width: 100%;"></canvas>
            </div>
        </div>

        <!-- Chart 2: Trend (Line) -->
        <div class="card-panel">
            <div class="panel-header">
                <h3><i data-lucide="trending-up" style="color: var(--primary);"></i> Trend Pendaftaran Berkas Bulanan</h3>
            </div>
            <div class="panel-body" style="height: 320px; position: relative;">
                <canvas id="collateralTrendChart" style="max-height: 100%; max-width: 100%;"></canvas>
            </div>
        </div>
    </div>

    <!-- Filter & Table Section -->
    <div class="card-panel">
        <div class="panel-header">
            <h3><i data-lucide="database" style="color: var(--primary);"></i> Inventaris Detail Aset Agunan</h3>
            @if ($typeFilter || $statusFilter)
                <a href="{{ route('reports') }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8rem;">
                    Hapus Filter
                </a>
            @endif
        </div>
        <div class="panel-body" style="padding: 16px 24px; border-bottom: 1px solid var(--border-color);">
            <!-- Filters form -->
            <form action="{{ route('reports') }}" method="GET" style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap;">
                <div style="width: 200px;">
                    <select name="type" class="search-input" style="width: 100%; padding-left: 12px; background: #fff;">
                        <option value="">Semua Jenis Agunan</option>
                        <option value="Rumah Tinggal" {{ $typeFilter == 'Rumah Tinggal' ? 'selected' : '' }}>Rumah Tinggal</option>
                        <option value="Gedung Perkantoran" {{ $typeFilter == 'Gedung Perkantoran' ? 'selected' : '' }}>Gedung Perkantoran</option>
                        <option value="Ruko" {{ $typeFilter == 'Ruko' ? 'selected' : '' }}>Ruko</option>
                        <option value="Armada Logistik" {{ $typeFilter == 'Armada Logistik' ? 'selected' : '' }}>Armada Logistik</option>
                        <option value="Logam Mulia" {{ $typeFilter == 'Logam Mulia' ? 'selected' : '' }}>Logam Mulia</option>
                    </select>
                </div>

                <div style="width: 200px;">
                    <select name="status" class="search-input" style="width: 100%; padding-left: 12px; background: #fff;">
                        <option value="">Semua Status Audit</option>
                        <option value="Diverifikasi" {{ $statusFilter == 'Diverifikasi' ? 'selected' : '' }}>Diverifikasi</option>
                        <option value="Menunggu" {{ $statusFilter == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Audit Ulang" {{ $statusFilter == 'Audit Ulang' ? 'selected' : '' }}>Audit Ulang</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">
                    Filter
                </button>
            </form>
        </div>
        
        <div class="panel-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>ID Agunan</th>
                            <th>Debitur Pemilik</th>
                            <th>Jenis Aset</th>
                            <th>Nilai Taksasi</th>
                            <th>No. Dokumen / Sertifikat</th>
                            <th>Pemilik Rekening</th>
                            <th>Status Audit</th>
                            <th>Tgl Audit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($assets as $asset)
                            <tr>
                                <td style="font-weight: 600; color: var(--primary);">{{ $asset->id }}</td>
                                <td>
                                    @if ($asset->debtor)
                                        <div style="font-weight: 600;">{{ $asset->debtor->name }}</div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">ID: {{ $asset->debtor->id }}</div>
                                    @else
                                        <span style="color: var(--text-light); font-style: italic;">Debitur terhapus</span>
                                    @endif
                                </td>
                                <td>{{ $asset->jenis }}</td>
                                <td style="font-weight: 600;">Rp {{ number_format($asset->nilai_taksasi, 0, ',', '.') }}</td>
                                <td>{{ $asset->nomor_agunan }}</td>
                                <td>{{ $asset->nama_pemilik }}</td>
                                <td>
                                    @if ($asset->status_verifikasi === 'Diverifikasi')
                                        <span class="status-badge status-diverifikasi">Diverifikasi</span>
                                    @elseif ($asset->status_verifikasi === 'Menunggu')
                                        <span class="status-badge status-menunggu">Menunggu</span>
                                    @elseif ($asset->status_verifikasi === 'Audit Ulang')
                                        <span class="status-badge status-audit">Audit Ulang</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $asset->tanggal_audit ? \Carbon\Carbon::parse($asset->tanggal_audit)->format('d M Y') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 48px; color: var(--text-muted);">
                                    <i data-lucide="archive" style="width: 48px; height: 48px; margin-bottom: 8px; stroke-width: 1;"></i>
                                    <div>Data agunan tidak ditemukan.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($assets->hasPages())
            <div class="panel-header" style="border-top: 1px solid var(--border-color); border-bottom: none; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center;">
                <div style="font-size: 0.85rem; color: var(--text-muted);">
                    Menampilkan {{ $assets->firstItem() }} - {{ $assets->lastItem() }} dari {{ $assets->total() }} aset agunan
                </div>
                <div>
                    {{ $assets->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Outfit font and Inter typography configurations
        const brandFont = "'Outfit', sans-serif";
        const bodyFont = "'Inter', sans-serif";

        // Chart 1: Collateral Type Distribution Doughnut
        const ctxDist = document.getElementById('collateralDistributionChart').getContext('2d');
        const distributionData = @json($distributionData);
        
        new Chart(ctxDist, {
            type: 'doughnut',
            data: {
                labels: Object.keys(distributionData),
                datasets: [{
                    data: Object.values(distributionData),
                    backgroundColor: [
                        '#00529C', // Properti: Deep BRIMEN Blue
                        '#0284C7', // Kendaraan: Accent Sky Blue
                        '#10B981', // Logam Mulia: Emerald Green
                        '#F59E0B'  // Lainnya: Orange
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: {
                                family: bodyFont,
                                size: 12
                            },
                            color: '#64748B',
                            usePointStyle: true,
                            padding: 16
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ` ${context.label}: ${context.raw}%`;
                            }
                        }
                    }
                },
                cutout: '65%'
            }
        });

        // Chart 2: Monthly Collateral Trends Line
        const ctxTrend = document.getElementById('collateralTrendChart').getContext('2d');
        const trendsData = @json($trendsData);

        // Create gradient fill
        const gradient = ctxTrend.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(0, 82, 156, 0.25)');
        gradient.addColorStop(1, 'rgba(0, 82, 156, 0.0)');

        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: Object.keys(trendsData),
                datasets: [{
                    label: 'Registrasi Berkas',
                    data: Object.values(trendsData),
                    borderColor: '#00529C',
                    borderWidth: 3,
                    fill: true,
                    backgroundColor: gradient,
                    tension: 0.35,
                    pointBackgroundColor: '#00529C',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                family: bodyFont,
                                size: 11
                            },
                            color: '#64748B'
                        }
                    },
                    y: {
                        grid: {
                            color: '#E2E8F0',
                            borderDash: [5, 5]
                        },
                        ticks: {
                            font: {
                                family: bodyFont,
                                size: 11
                            },
                            color: '#64748B',
                            stepSize: 10
                        },
                        beginAtZero: true
                    }
                }
            }
        });
    });
</script>
@endsection
