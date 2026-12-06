@extends('layouts.app')

@section('title', 'Daftar Debitur - BRIMEN Financial Management')

@section('content')
<div class="debtors-container animate-fade-in">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-title-area">
            <h2>Data Master Debitur</h2>
            <p>
                Kelola profil debitur, riwayat agunan, dan letak berkas arsip
                @if (Auth::user()->unit_kerja)
                    • <strong style="color: #00529C;">{{ Auth::user()->unit_kerja }}</strong>
                @endif
            </p>
        </div>
        <div class="page-actions-area">
            <a href="{{ route('debtors.export') }}" class="btn btn-secondary">
                <i data-lucide="download"></i> Ekspor CSV
            </a>
            <a href="{{ route('files.create') }}" class="btn btn-primary">
                <i data-lucide="plus"></i> Tambah Berkas
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" style="background-color: #DEF7EC; color: #03543F; padding: 12px 16px; border-radius: var(--radius-md); margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-weight: 500;">
            <i data-lucide="check-circle" style="width: 18px; height: 18px;"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Debtor Metrics Grid -->
    <div class="metrics-grid">
        <div class="metric-card">
            <div class="metric-details">
                <span>Total Debitur</span>
                <h3>{{ $totalDebtors }}</h3>
                <div class="metric-trend trend-neutral">
                    <i data-lucide="users"></i> Entitas aktif
                </div>
            </div>
            <div class="metric-icon-box icon-blue">
                <i data-lucide="user-check"></i>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-details">
                <span>Total Plafon</span>
                <h3>{{ $totalPlafon }}</h3>
                <div class="metric-trend trend-up">
                    <i data-lucide="wallet"></i> Total eksposur kredit
                </div>
            </div>
            <div class="metric-icon-box icon-green">
                <i data-lucide="coins"></i>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-details">
                <span>Rasio Agunan Terverifikasi</span>
                <h3>{{ $verifiedRatio }}%</h3>
                <div class="metric-trend trend-up">
                    <i data-lucide="shield-check"></i> Tingkat aman
                </div>
            </div>
            <div class="metric-icon-box icon-blue">
                <i data-lucide="check-square"></i>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-details">
                <span>Dalam Perhatian/Macet</span>
                <h3>{{ $tunggakanCount }}</h3>
                <div class="metric-trend trend-down">
                    <i data-lucide="alert-triangle"></i> Sektor berisiko
                </div>
            </div>
            <div class="metric-icon-box icon-red">
                <i data-lucide="alert-octagon"></i>
            </div>
        </div>
    </div>

    <!-- Document Workflow Tabs -->
    <div style="display: flex; gap: 10px; margin-bottom: 16px; overflow-x: auto; padding-bottom: 4px;">
        <a href="{{ route('debtors.index', array_merge(request()->except('status_dokumen', 'page'))) }}" 
           class="btn {{ !request('status_dokumen') ? 'btn-primary' : 'btn-secondary' }}" 
           style="padding: 8px 16px; font-size: 0.85rem; border-radius: 20px; font-weight: 600;">
            Semua Dokumen ({{ $totalDebtors }})
        </a>
        <a href="{{ route('debtors.index', array_merge(request()->except('status_dokumen', 'page'), ['status_dokumen' => 'MENUNGGU VERIFIKASI'])) }}" 
           class="btn {{ request('status_dokumen') == 'MENUNGGU VERIFIKASI' ? 'btn-primary' : 'btn-secondary' }}" 
           style="padding: 8px 16px; font-size: 0.85rem; border-radius: 20px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; {{ request('status_dokumen') == 'MENUNGGU VERIFIKASI' ? 'background: #D97706; border-color: #B45309;' : '' }}">
            <i data-lucide="clock" style="width: 14px; height: 14px;"></i> Menunggu Verifikasi ({{ $menungguVerifikasiCount }})
        </a>
        <a href="{{ route('debtors.index', array_merge(request()->except('status_dokumen', 'page'), ['status_dokumen' => 'SUDAH VERIFIKASI'])) }}" 
           class="btn {{ request('status_dokumen') == 'SUDAH VERIFIKASI' ? 'btn-primary' : 'btn-secondary' }}" 
           style="padding: 8px 16px; font-size: 0.85rem; border-radius: 20px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; {{ request('status_dokumen') == 'SUDAH VERIFIKASI' ? 'background: #059669; border-color: #047857;' : '' }}">
            <i data-lucide="check-circle" style="width: 14px; height: 14px;"></i> Sudah Verifikasi ({{ $sudahVerifikasiCount }})
        </a>
        <a href="{{ route('debtors.index', array_merge(request()->except('status_dokumen', 'page'), ['status_dokumen' => 'DITOLAK'])) }}" 
           class="btn {{ request('status_dokumen') == 'DITOLAK' ? 'btn-primary' : 'btn-secondary' }}" 
           style="padding: 8px 16px; font-size: 0.85rem; border-radius: 20px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; {{ request('status_dokumen') == 'DITOLAK' ? 'background: #DC2626; border-color: #B91C1C;' : '' }}">
            <i data-lucide="x-circle" style="width: 14px; height: 14px;"></i> Ditolak ({{ $ditolakCount }})
        </a>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-panel">
        <div class="panel-body" style="padding: 16px 24px;">
            <form action="{{ route('debtors.index') }}" method="GET" class="filter-form" style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap;">
                @if(request('status_dokumen'))
                    <input type="hidden" name="status_dokumen" value="{{ request('status_dokumen') }}">
                @endif
                <div style="flex: 1; min-width: 250px; position: relative;">
                    <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-light); width: 16px;"></i>
                    <input type="text" name="search" class="search-input" placeholder="Cari No. SPH, nama debitur, No. Rekening, CIF, jenis pinjaman..." value="{{ $search }}" style="padding-left: 36px; width: 100%;">
                </div>
                
                <div style="width: 200px;">
                    <select name="status" class="search-input" style="width: 100%; padding-left: 12px;">
                        <option value="">Semua Status Kredit</option>
                        <option value="LANCAR" {{ $status == 'LANCAR' ? 'selected' : '' }}>LANCAR</option>
                        <option value="PERHATIAN" {{ $status == 'PERHATIAN' ? 'selected' : '' }}>DALAM PERHATIAN</option>
                        <option value="KURANG LANCAR" {{ $status == 'KURANG LANCAR' ? 'selected' : '' }}>KURANG LANCAR</option>
                        <option value="DIRAGUKAN" {{ $status == 'DIRAGUKAN' ? 'selected' : '' }}>DIRAGUKAN</option>
                        <option value="MACET" {{ $status == 'MACET' ? 'selected' : '' }}>MACET</option>
                    </select>
                </div>

                <div style="display: flex; gap: 8px;">
                    <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">
                        Filter
                    </button>
                    @if ($search || $status || request('status_dokumen'))
                        <a href="{{ route('debtors.index') }}" class="btn btn-secondary" style="padding: 10px 16px;">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Debtors Data Table Panel -->
    <div class="card-panel">
        <div class="panel-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>NO SPH & Rekening</th>
                            <th>Nama Debitur</th>
                            <th>Tgl Pencairan & Jatuh Tempo</th>
                            <th>Foto Agunan</th>
                            <th>Status Dokumen</th>
                            <th>Status Kredit</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($debtors as $debtor)
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: #00529C; font-size: 0.92rem;">
                                        {{ $debtor->no_sph ?: '-' }}
                                    </div>
                                    <div style="font-size: 0.75rem; color: #64748B;">
                                        Rek: {{ $debtor->nomor_rekening }}
                                    </div>
                                </td>
                                <td style="font-weight: 600; font-family: 'Outfit', sans-serif;">
                                    {{ $debtor->name }}
                                    @if ($debtor->cif && $debtor->cif !== '-')
                                        <span class="cif-badge" style="font-size: 0.72rem; background: #F1F5F9; color: #475569; padding: 2px 6px; border-radius: 4px; margin-left: 4px; font-weight: 600; border: 1px solid #CBD5E1;">
                                            CIF: {{ $debtor->cif }}
                                        </span>
                                    @endif
                                    <div style="font-size: 0.75rem; color: #0284C7; font-weight: 500;">
                                        {{ $debtor->jenis_pinjaman }} • Rp {{ number_format($debtor->total_plafon, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 0.8rem; line-height: 1.4;">
                                        <div><span style="color: #64748B;">Cair:</span> <strong>{{ $debtor->tanggal_pencairan ? \Carbon\Carbon::parse($debtor->tanggal_pencairan)->format('d/m/Y') : '-' }}</strong></div>
                                        <div><span style="color: #64748B;">Tempo:</span> <strong style="color: #00529C;">{{ $debtor->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($debtor->tanggal_jatuh_tempo)->format('d/m/Y') : '-' }}</strong></div>
                                    </div>
                                </td>
                                <td>
                                    @if ($debtor->foto_penerimaan_agunan)
                                        <div style="cursor: pointer; display: inline-block;" onclick="openImagePreview('{{ asset('storage/' . $debtor->foto_penerimaan_agunan) }}', '{{ $debtor->name }}')" title="Klik untuk memperbesar foto agunan">
                                            <img src="{{ asset('storage/' . $debtor->foto_penerimaan_agunan) }}" alt="Agunan" style="width: 44px; height: 44px; object-fit: cover; border-radius: 6px; border: 1.5px solid #CBD5E1; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                                        </div>
                                    @else
                                        <span style="font-size: 0.75rem; color: #94A3B8; font-style: italic;">Tidak Ada</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($debtor->status_dokumen === 'SUDAH VERIFIKASI')
                                        <span class="status-badge" style="background: #DEF7EC; color: #03543F; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                                            <i data-lucide="check-circle-2" style="width: 14px; height: 14px;"></i> Sudah Verifikasi
                                        </span>
                                    @elseif ($debtor->status_dokumen === 'DITOLAK')
                                        <span class="status-badge" style="background: #FEE2E2; color: #991B1B; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;" title="Catatan: {{ $debtor->catatan_penolakan }}">
                                            <i data-lucide="x-circle" style="width: 14px; height: 14px;"></i> Ditolak
                                        </span>
                                        @if($debtor->catatan_penolakan)
                                            <div style="font-size: 0.72rem; color: #DC2626; max-width: 130px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 2px;" title="{{ $debtor->catatan_penolakan }}">
                                                "{{ $debtor->catatan_penolakan }}"
                                            </div>
                                        @endif
                                    @else
                                        <span class="status-badge" style="background: #FEF3C7; color: #92400E; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                                            <i data-lucide="clock" style="width: 14px; height: 14px;"></i> Menunggu Verifikasi
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if ($debtor->status === 'LANCAR')
                                        <span class="status-badge status-lancar">Lancar</span>
                                    @elseif ($debtor->status === 'PERHATIAN')
                                        <span class="status-badge status-perhatian">Perhatian</span>
                                    @elseif ($debtor->status === 'KURANG LANCAR')
                                        <span class="status-badge status-kurang-lancar">Kurang Lancar</span>
                                    @elseif ($debtor->status === 'DIRAGUKAN')
                                        <span class="status-badge status-diragukan">Diragukan</span>
                                    @elseif ($debtor->status === 'MACET')
                                        <span class="status-badge status-macet">Macet</span>
                                    @else
                                        <span class="status-badge status-lancar">{{ $debtor->status }}</span>
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    <div style="display: inline-flex; gap: 6px; justify-content: flex-end; align-items: center;">
                                        <!-- Detail Button (Bisa dilihat CS & SUPERVISOR) -->
                                        <button class="action-btn btn-view-debtor" 
                                                data-debtor="{{ json_encode($debtor) }}" 
                                                title="Lihat Detail & Foto Agunan">
                                            <i data-lucide="eye" style="width: 16px; height: 16px;"></i>
                                        </button>

                                        @if (Auth::user()->isSupervisor())
                                            <!-- Fitur SUPERVISOR: TERIMA & TOLAK -->
                                            @if ($debtor->status_dokumen !== 'SUDAH VERIFIKASI')
                                                <!-- Tombol Terima -->
                                                <form action="{{ route('debtors.approve', $debtor->id) }}" method="POST" style="margin: 0; display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin MENERIMA dan memverifikasi dokumen debitur {{ $debtor->name }}?');">
                                                    @csrf
                                                    <button type="submit" class="action-btn" style="background: #DEF7EC; color: #03543F; border-color: #31C48D;" title="Terima & Verifikasi Dokumen">
                                                        <i data-lucide="check" style="width: 16px; height: 16px;"></i>
                                                    </button>
                                                </form>

                                                <!-- Tombol Tolak -->
                                                <button type="button" class="action-btn btn-open-reject-modal" data-id="{{ $debtor->id }}" data-name="{{ $debtor->name }}" style="background: #FEE2E2; color: #991B1B; border-color: #F87171;" title="Tolak Dokumen & Kembalikan ke CS">
                                                    <i data-lucide="x" style="width: 16px; height: 16px;"></i>
                                                </button>
                                            @else
                                                <span style="font-size: 0.72rem; color: #059669; font-weight: 700; padding: 3px 6px; background: #ECFDF5; border-radius: 4px; border: 1px solid #A7F3D0;">Diterima</span>
                                            @endif
                                        @else
                                            <!-- Fitur CS: Jika Ditolak, ada tombol Perbaiki Data -->
                                            @if ($debtor->status_dokumen === 'DITOLAK')
                                                <button type="button" class="btn btn-warning btn-sm btn-resubmit-doc" data-debtor="{{ json_encode($debtor) }}" style="padding: 4px 10px; font-size: 0.78rem; font-weight: 700; display: inline-flex; align-items: center; gap: 4px; background: #FEF08A; color: #854D0E; border: 1px solid #FACC15; border-radius: 6px;" title="Perbaiki & Masukkan Ulang Data yang Benar">
                                                    <i data-lucide="refresh-cw" style="width: 13px; height: 13px;"></i> Perbaiki
                                                </button>
                                            @elseif ($debtor->status_dokumen === 'SUDAH VERIFIKASI')
                                                <span style="font-size: 0.72rem; color: #059669; font-weight: 700; display: inline-flex; align-items: center; gap: 3px; background: #ECFDF5; padding: 2px 6px; border-radius: 4px; border: 1px solid #A7F3D0;">
                                                    <i data-lucide="shield-check" style="width: 13px; height: 13px;"></i> Terverifikasi
                                                </span>
                                            @else
                                                <span style="font-size: 0.72rem; color: #D97706; font-weight: 600;">Menunggu</span>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 48px; color: var(--text-muted);">
                                    <i data-lucide="users-2" style="width: 48px; height: 48px; margin-bottom: 8px; stroke-width: 1;"></i>
                                    <div>Data debitur tidak ditemukan.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($debtors->hasPages())
            <div class="panel-header" style="border-top: 1px solid var(--border-color); border-bottom: none; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center;">
                <div style="font-size: 0.85rem; color: var(--text-muted);">
                    Menampilkan {{ $debtors->firstItem() }} - {{ $debtors->lastItem() }} dari {{ $debtors->total() }} debitur
                </div>
                <div>
                    {{ $debtors->links() }}
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Debtor Details Modal (Custom UI overlay) -->
<div id="debtor-detail-modal" class="modal-overlay" style="display: none;">
    <div class="modal-card animate-scale-in" style="max-width: 900px;">
        <div class="modal-header" style="background: linear-gradient(135deg, #00529C 0%, #003366 100%); color: #fff;">
            <h3 style="color: #fff;"><i data-lucide="file-text" style="color: #FFA048;"></i> Rincian Dokumen & Data Debitur</h3>
            <button class="modal-close-btn" id="modal-close" style="color: #fff;">&times;</button>
        </div>
        <div class="modal-body" style="padding: 24px;">
            <!-- Document Verification Banner in Modal -->
            <div id="modal-verification-banner" style="margin-bottom: 20px; padding: 14px 18px; border-radius: 8px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="shield" id="modal-banner-icon" style="width: 22px; height: 22px;"></i>
                    <div>
                        <div style="font-size: 0.75rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;" id="modal-banner-title">STATUS VERIFIKASI DOKUMEN</div>
                        <div style="font-size: 0.95rem; font-weight: 700;" id="modal-banner-status">Menunggu Verifikasi</div>
                    </div>
                </div>
                <div id="modal-banner-meta" style="font-size: 0.8rem;"></div>
            </div>

            <!-- Rejection Notice Box if Ditolak -->
            <div id="modal-debtor-rejection-box" style="display: none; background: #FEF2F2; border: 1px solid #FCA5A5; color: #991B1B; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px;">
                <div style="font-weight: 700; font-size: 0.85rem; display: flex; align-items: center; gap: 6px;">
                    <i data-lucide="alert-circle" style="width: 16px; height: 16px;"></i> Catatan Penolakan Supervisor:
                </div>
                <p id="modal-debtor-rejection-text" style="margin: 4px 0 0 0; font-size: 0.88rem;"></p>
            </div>

            <!-- 3 Pilihan Akad Utama (CS Required Fields) -->
            <div style="background: #F0F9FF; border: 1px solid #BAE6FD; border-radius: 8px; padding: 16px; margin-bottom: 20px;">
                <div style="font-size: 0.8rem; font-weight: 700; color: #0369A1; text-transform: uppercase; margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                    <i data-lucide="file-check-2" style="width: 16px; height: 16px;"></i> 3 Parameter Akad & Tanggal Pembiayaan
                </div>
                <div style="display: grid; grid-template-columns: 1.2fr 1fr 1fr; gap: 16px;">
                    <div style="background: #fff; padding: 10px 14px; border-radius: 6px; border: 1px solid #E0F2FE;">
                        <label style="font-size: 0.72rem; color: #64748B; font-weight: 700; text-transform: uppercase;">1. NO SPH</label>
                        <p id="modal-debtor-sph" style="font-size: 1rem; font-weight: 700; color: #00529C; margin: 4px 0 0 0;">-</p>
                    </div>
                    <div style="background: #fff; padding: 10px 14px; border-radius: 6px; border: 1px solid #E0F2FE;">
                        <label style="font-size: 0.72rem; color: #64748B; font-weight: 700; text-transform: uppercase;">2. Tanggal Pencairan</label>
                        <p id="modal-debtor-pencairan" style="font-size: 0.95rem; font-weight: 700; color: #0F172A; margin: 4px 0 0 0;">-</p>
                    </div>
                    <div style="background: #fff; padding: 10px 14px; border-radius: 6px; border: 1px solid #E0F2FE;">
                        <label style="font-size: 0.72rem; color: #64748B; font-weight: 700; text-transform: uppercase;">3. Tanggal Jatuh Tempo</label>
                        <p id="modal-debtor-jatuh-tempo" style="font-size: 0.95rem; font-weight: 700; color: #00529C; margin: 4px 0 0 0;">-</p>
                    </div>
                </div>
            </div>

            <!-- Grid info debitur -->
            <div class="modal-info-grid">
                <div class="info-group">
                    <label>Nama Debitur</label>
                    <p id="modal-debtor-name" style="font-weight: 700; color: #000; font-size: 1.05rem;"></p>
                </div>
                <div class="info-group">
                    <label>No. Rekening Pinjaman</label>
                    <p id="modal-debtor-rekening" style="font-weight: 700; color: var(--primary);"></p>
                </div>
                <div class="info-group">
                    <label>Nomor CIF Debitur</label>
                    <p id="modal-debtor-cif" style="font-weight: 600;"></p>
                </div>
                <div class="info-group">
                    <label>Jenis Pinjaman</label>
                    <p id="modal-debtor-jenis-pinjaman" style="font-weight: 600; color: #0284C7;"></p>
                </div>
                <div class="info-group">
                    <label>ID Debitur System</label>
                    <p id="modal-debtor-id"></p>
                </div>
                <div class="info-group">
                    <label>Sektor Bisnis</label>
                    <p id="modal-debtor-sector"></p>
                </div>
                <div class="info-group">
                    <label>Total Plafon Kredit</label>
                    <p id="modal-debtor-plafon" style="font-weight: 700; color: var(--primary);"></p>
                </div>
                <div class="info-group">
                    <label>Wilayah / Cabang</label>
                    <p id="modal-debtor-wilayah"></p>
                </div>
                <div class="info-group">
                    <label>Status Kredit</label>
                    <p id="modal-debtor-status"></p>
                </div>
            </div>

            <!-- Additional Detail: Foto Penerimaan Agunan (HD Display) & Keterangan -->
            <div style="margin-top: 20px; display: grid; grid-template-columns: 1.3fr 1fr; gap: 16px;">
                <div style="padding: 16px; background: #F8FAFC; border-radius: 8px; border: 1.5px solid #CBD5E1;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <label style="font-size: 0.8rem; color: #00529C; font-weight: 700; text-transform: uppercase;">
                            <i data-lucide="image" style="width: 14px; height: 14px; vertical-align: middle;"></i> Foto Penerimaan Agunan
                        </label>
                        <span style="font-size: 0.72rem; color: #64748B;">Klik gambar untuk memperbesar</span>
                    </div>
                    <div id="modal-debtor-foto-container" style="display: flex; align-items: center; justify-content: center; min-height: 160px; background: #fff; border-radius: 6px; border: 1px solid #E2E8F0; padding: 8px;">
                        <!-- JS injected -->
                    </div>
                </div>

                <div style="padding: 16px; background: #F8FAFC; border-radius: 8px; border: 1.5px solid #CBD5E1;">
                    <label style="font-size: 0.8rem; color: #334155; font-weight: 700; text-transform: uppercase; margin-bottom: 8px; display: block;">
                        <i data-lucide="file-text" style="width: 14px; height: 14px; vertical-align: middle;"></i> Keterangan & Catatan Fisik
                    </label>
                    <p id="modal-debtor-keterangan" style="margin-top: 6px; font-size: 0.9rem; color: #334155; white-space: pre-line; line-height: 1.5;">-</p>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 24px 0;">

            <!-- Tabs in Modal -->
            <div class="modal-tabs" style="display: flex; gap: 16px; border-bottom: 1px solid var(--border-color); margin-bottom: 16px;">
                <button class="modal-tab-btn active" id="tab-agunan-btn">Agunan / Collateral</button>
                <button class="modal-tab-btn" id="tab-berkas-btn">Arsip Berkas / Files</button>
            </div>

            <!-- Tab Content: Agunan -->
            <div class="modal-tab-content" id="tab-agunan">
                <div class="table-responsive">
                    <table class="custom-table" style="font-size: 0.85rem;">
                        <thead>
                            <tr>
                                <th>ID Agunan</th>
                                <th>Jenis Agunan</th>
                                <th>Nilai Taksasi</th>
                                <th>No. Dokumen</th>
                                <th>Nama Pemilik</th>
                                <th>Status Audit</th>
                            </tr>
                        </thead>
                        <tbody id="modal-agunan-list">
                            <!-- Populated by JS -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Content: Berkas -->
            <div class="modal-tab-content" id="tab-berkas" style="display: none;">
                <div class="table-responsive">
                    <table class="custom-table" style="font-size: 0.85rem;">
                        <thead>
                            <tr>
                                <th>ID Berkas</th>
                                <th>Produk</th>
                                <th>No Rekening / CIF</th>
                                <th>Letak Fisik (Ruang/Lemari/Rak/Baris)</th>
                                <th>Tgl Masuk</th>
                                <th>Fisik Dokumen</th>
                            </tr>
                        </thead>
                        <tbody id="modal-berkas-list">
                            <!-- Populated by JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="modal-footer" style="padding: 16px 24px; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; background: #FAFDFE;">
            <div id="modal-supervisor-actions" style="display: flex; gap: 10px;">
                <!-- Injected dynamically if user is Supervisor -->
            </div>
            <button class="btn btn-secondary" id="modal-close-footer">Tutup</button>
        </div>
    </div>
</div>

<!-- Modal Tolak Dokumen (Supervisor) -->
<div id="reject-debtor-modal" class="modal-overlay" style="display: none; z-index: 1050;">
    <div class="modal-card animate-scale-in" style="max-width: 520px;">
        <form id="reject-debtor-form" method="POST" action="">
            @csrf
            <div class="modal-header" style="background: #FEE2E2; border-bottom: 1px solid #FCA5A5;">
                <h3 style="color: #991B1B; font-size: 1.05rem;"><i data-lucide="x-circle" style="color: #DC2626;"></i> Tolak Dokumen Debitur</h3>
                <button type="button" class="modal-close-btn" id="reject-modal-close" style="color: #991B1B;">&times;</button>
            </div>
            <div class="modal-body" style="padding: 20px;">
                <p style="font-size: 0.9rem; color: #374151; margin-bottom: 14px;">
                    Anda akan menolak pengajuan dokumen untuk debitur <strong id="reject-debtor-name-display" style="color: #000;"></strong>. Dokumen akan dikembalikan ke status CS untuk diperbaiki.
                </p>
                <div class="form-group">
                    <label for="catatan_penolakan" class="form-label" style="font-weight: 700; display: block; margin-bottom: 6px; color: #1F2937;">
                        Alasan / Catatan Penolakan untuk CS <span style="color: #DC2626;">*</span>
                    </label>
                    <textarea 
                        name="catatan_penolakan" 
                        id="catatan_penolakan" 
                        class="search-input" 
                        rows="4" 
                        placeholder="Tuliskan data yang salah atau foto yang buram agar CS dapat memperbaikinya..." 
                        required 
                        style="width: 100%; background: #fff; height: auto; padding: 12px; border: 1.5px solid #FCA5A5;"
                    ></textarea>
                </div>
            </div>
            <div class="modal-footer" style="padding: 14px 20px; border-top: 1px solid #E5E7EB; display: flex; justify-content: flex-end; gap: 10px; background: #F9FAFB;">
                <button type="button" class="btn btn-secondary" id="reject-modal-cancel">Batal</button>
                <button type="submit" class="btn btn-danger" style="background: #DC2626; border-color: #B91C1C; color: #fff; font-weight: 700;">
                    <i data-lucide="x"></i> Tolak & Kembalikan ke CS
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Perbaiki & Serahkan Ulang Dokumen (CS Resubmit) -->
<div id="resubmit-debtor-modal" class="modal-overlay" style="display: none; z-index: 1050;">
    <div class="modal-card animate-scale-in" style="max-width: 720px; max-height: 90vh; overflow: hidden; display: flex; flex-direction: column;">
        <form id="resubmit-debtor-form" method="POST" action="" enctype="multipart/form-data" style="display: flex; flex-direction: column; height: 100%; overflow: hidden;">
            @csrf
            <div class="modal-header" style="background: linear-gradient(135deg, #00529C 0%, #003366 100%); color: #fff; flex-shrink: 0;">
                <h3 style="color: #fff; font-size: 1.05rem;"><i data-lucide="refresh-cw" style="color: #FFA048;"></i> Perbaiki Data & Serahkan Ulang ke Supervisor</h3>
                <button type="button" class="modal-close-btn" id="resubmit-modal-close" style="color: #fff;">&times;</button>
            </div>
            <div class="modal-body" style="padding: 24px; overflow-y: auto; flex: 1; display: flex; flex-direction: column; gap: 18px;">
                
                <!-- Notice Catatan Penolakan Sebelumnya -->
                <div id="resubmit-rejection-alert" style="background: #FEF2F2; border: 1px solid #FCA5A5; color: #991B1B; padding: 12px 16px; border-radius: 8px;">
                    <div style="font-weight: 700; font-size: 0.85rem; display: flex; align-items: center; gap: 6px;">
                        <i data-lucide="alert-triangle" style="width: 16px; height: 16px;"></i> Catatan Penolakan dari Supervisor:
                    </div>
                    <p id="resubmit-rejection-text" style="margin: 4px 0 0 0; font-size: 0.88rem; font-style: italic;"></p>
                </div>

                <!-- 1. Validasi Akad: SPH & Tanggal Kredit -->
                <div style="background: #F8FAFC; border: 1.5px solid #00529C; border-radius: 8px; padding: 16px;">
                    <div style="font-size: 0.85rem; font-weight: 700; color: #00529C; margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                        <i data-lucide="file-check-2"></i> 3 Pilihan Akad: NO SPH, Tgl Pencairan, Tgl Jatuh Tempo
                    </div>

                    <div class="form-group" style="margin-bottom: 12px;">
                        <label class="form-label" style="font-weight: 700; display: block; margin-bottom: 6px;">1. NO SPH (Bisa Diketik) <span style="color: #DC2626;">*</span></label>
                        <input type="text" name="no_sph" id="resubmit-no-sph" class="search-input" placeholder="e.g. SPH/BRI/2026/0892" required style="width: 100%; background: #fff; font-weight: 600;">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                        <div class="form-group">
                            <label class="form-label" style="font-weight: 700; display: block; margin-bottom: 6px;">2. Tanggal Pencairan <span style="color: #DC2626;">*</span></label>
                            <input type="date" name="tanggal_pencairan" id="resubmit-tanggal-pencairan" class="search-input" required style="width: 100%; background: #fff;">
                        </div>
                        <div class="form-group">
                            <label class="form-label" style="font-weight: 700; display: block; margin-bottom: 6px;">3. Tanggal Jatuh Tempo <span style="color: #DC2626;">*</span></label>
                            <input type="date" name="tanggal_jatuh_tempo" id="resubmit-tanggal-jatuh-tempo" class="search-input" required style="width: 100%; background: #fff;">
                        </div>
                    </div>

                    <!-- Warning Box Resubmit -->
                    <div id="resubmit-date-warning" style="padding: 10px 14px; border-radius: 6px; font-size: 0.82rem; margin-bottom: 10px; background: #FFFBEB; border: 1px solid #FDE68A; color: #92400E;">
                        Tanggal Jatuh Tempo harus melebihi Tanggal Pencairan agar dapat dikonfirmasi.
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span id="resubmit-confirm-status" style="font-size: 0.82rem; font-weight: 700; color: #64748B;">Status: Belum Dikonfirmasi</span>
                        <button type="button" id="btn-resubmit-confirm-dates" class="btn btn-secondary" style="font-size: 0.82rem; padding: 6px 14px;" disabled>
                            <i data-lucide="check-check"></i> Konfirmasi SPH & Tanggal
                        </button>
                    </div>
                </div>

                <!-- 2. Data Debitur -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Nama Lengkap Debitur <span style="color: #DC2626;">*</span></label>
                        <input type="text" name="name" id="resubmit-name" class="search-input" required style="width: 100%; background: #fff;">
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Nomor Rekening Pinjaman <span style="color: #DC2626;">*</span></label>
                        <input type="text" name="nomor_rekening" id="resubmit-rekening" class="search-input" required style="width: 100%; background: #fff;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Nomor CIF Debitur <span style="color: #DC2626;">*</span></label>
                        <input type="text" name="cif" id="resubmit-cif" class="search-input" required style="width: 100%; background: #fff;">
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Jenis Pinjaman</label>
                        <select name="jenis_pinjaman" id="resubmit-jenis-pinjaman" class="search-input" style="width: 100%; background: #fff; padding-left: 12px;">
                            <option value="KUR Mikro">KUR Mikro</option>
                            <option value="Kupedes">Kupedes</option>
                            <option value="Kupra">Kupra</option>
                        </select>
                    </div>
                </div>

                <!-- 3. Foto Penerimaan Agunan Baru (Opsional jika ingin mengganti) -->
                <div class="form-group">
                    <label class="form-label" style="font-weight: 700; display: block; margin-bottom: 6px;">Upload Foto Penerimaan Agunan yang Benar</label>
                    <input type="file" name="foto_penerimaan_agunan" id="resubmit-foto" class="search-input" accept="image/*" style="width: 100%; background: #fff; padding: 8px;" onchange="previewResubmitPhoto(this)">
                    <div id="resubmit-foto-preview-box" style="margin-top: 8px; display: none;">
                        <span style="font-size: 0.75rem; color: #64748B; display: block; margin-bottom: 4px;">Foto baru yang dipilih:</span>
                        <img id="resubmit-preview-img" src="" alt="Pratinjau Foto" style="max-height: 140px; border-radius: 6px; border: 1px solid #CBD5E1;">
                    </div>
                </div>

                <!-- 4. Keterangan -->
                <div class="form-group">
                    <label class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Keterangan / Catatan Tambahan</label>
                    <textarea name="keterangan" id="resubmit-keterangan" class="search-input" rows="2" style="width: 100%; background: #fff; height: auto; padding: 10px;" placeholder="Catatan perbaikan..."></textarea>
                </div>

            </div>
            <div class="modal-footer" style="padding: 16px 24px; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 12px; background: #FAFDFE; flex-shrink: 0;">
                <button type="button" class="btn btn-secondary" id="resubmit-modal-cancel">Batal</button>
                <button type="submit" id="btn-submit-resubmit" class="btn btn-primary" style="background: linear-gradient(135deg, #00529C 0%, #002B52 100%); opacity: 0.5; cursor: not-allowed;" disabled>
                    <i data-lucide="send"></i> Serahkan Ulang Dokumen ke Supervisor
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Lightbox Modal untuk Preview Foto Agunan HD -->
<div id="lightbox-modal" class="modal-overlay" style="display: none; z-index: 2000;" onclick="closeLightbox()">
    <div style="position: relative; max-width: 90vw; max-height: 90vh; display: flex; flex-direction: column; align-items: center;" onclick="event.stopPropagation()">
        <img id="lightbox-img" src="" alt="Foto Agunan Penuh" style="max-width: 100%; max-height: 80vh; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
        <div id="lightbox-caption" style="margin-top: 12px; color: #fff; font-size: 0.95rem; font-weight: 600; text-align: center;"></div>
        <button onclick="closeLightbox()" style="position: absolute; top: -40px; right: 0; background: none; border: none; color: #fff; font-size: 2rem; cursor: pointer;">&times;</button>
    </div>
</div>

<!-- Debtor Edit Modal -->
<div id="debtor-edit-modal" class="modal-overlay" style="display: none;">
    <div class="modal-card animate-scale-in" style="max-width: 700px; max-height: 90vh; display: flex; flex-direction: column; overflow: hidden;">
        <form id="edit-debtor-form" method="POST" action="" enctype="multipart/form-data" style="display: flex; flex-direction: column; height: 100%; max-height: 90vh; overflow: hidden;">
            @csrf
            <div class="modal-header" style="flex-shrink: 0;">
                <h3><i data-lucide="edit" style="color: var(--primary);"></i> Edit Data Debitur</h3>
                <button type="button" class="modal-close-btn" id="modal-edit-close">&times;</button>
            </div>
            <div class="modal-body" style="display: flex; flex-direction: column; gap: 16px; overflow-y: auto; flex: 1; padding: 24px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">No. Rekening Pinjaman <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="nomor_rekening" id="edit-nomor-rekening" class="search-input" style="width: 100%; background: #fff;" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Nomor CIF Debitur <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="cif" id="edit-cif" class="search-input" style="width: 100%; background: #fff;" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Nama Lengkap Debitur <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="name" id="edit-name" class="search-input" style="width: 100%; background: #fff;" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Jenis Pinjaman <span style="color: var(--danger);">*</span></label>
                        <select name="jenis_pinjaman" id="edit-jenis-pinjaman" class="search-input" style="width: 100%; background: #fff; padding-left: 12px;" required>
                            <option value="KUR Mikro">KUR Mikro</option>
                            <option value="Kupedes">Kupedes</option>
                            <option value="Kupra">Kupra</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Sektor Bisnis</label>
                        <input type="text" name="sector" id="edit-sector" class="search-input" placeholder="Ketik sektor bisnis..." style="width: 100%; background: #fff;">
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Total Plafon Kredit (Rp)</label>
                        <input type="number" name="total_plafon" id="edit-plafon" class="search-input" style="width: 100%; background: #fff;">
                        <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;">
                            Format Nominal: <span id="edit-plafon-formatted-preview" style="font-weight: 600; color: var(--primary);">Rp 0</span>
                        </div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Wilayah Kerja / Cabang</label>
                        <input type="text" name="lokasi_wilayah" id="edit-wilayah" class="search-input" placeholder="Ketik wilayah kerja..." style="width: 100%; background: #fff;">
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Status Kredit <span style="color: var(--danger);">*</span></label>
                        <select name="status" id="edit-status" class="search-input" style="width: 100%; background: #fff; padding-left: 12px;" required>
                            <option value="LANCAR">LANCAR</option>
                            <option value="PERHATIAN">DALAM PERHATIAN</option>
                            <option value="KURANG LANCAR">KURANG LANCAR</option>
                            <option value="DIRAGUKAN">DIRAGUKAN</option>
                            <option value="MACET">MACET</option>
                        </select>
                    </div>
                </div>

                <!-- Foto Penerimaan Agunan -->
                <div class="form-group">
                    <label class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Foto Penerimaan Agunan</label>
                    <input type="file" name="foto_penerimaan_agunan" id="edit-foto-agunan" class="search-input" accept="image/*" style="width: 100%; background: #fff; padding: 8px;">
                    <div id="edit-foto-preview" style="margin-top: 10px; display: none;">
                        <span style="font-size: 0.8rem; color: var(--text-muted); display: block; margin-bottom: 4px;">Foto Agunan Saat Ini:</span>
                        <img id="img-preview-tag" src="" alt="Foto Agunan" style="max-height: 160px; border-radius: 8px; border: 1px solid var(--border-color); object-fit: cover;">
                    </div>
                </div>

                <!-- Keterangan -->
                <div class="form-group">
                    <label class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Keterangan</label>
                    <textarea name="keterangan" id="edit-keterangan" class="search-input" rows="3" placeholder="Tambahkan keterangan atau rincian penerimaan agunan..." style="width: 100%; background: #fff; height: auto; padding: 10px;"></textarea>
                </div>
            </div>

            <div class="modal-footer" style="padding: 16px 24px; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 12px; flex-shrink: 0; background: #fff;">
                <button type="button" class="btn btn-secondary" id="modal-edit-cancel">Batal</button>
                <button type="submit" class="btn btn-primary"><i data-lucide="check" style="width: 16px; height: 16px;"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Premium Modal Styles */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(15, 23, 42, 0.4);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        transition: opacity 0.25s ease;
    }

    .modal-card {
        background-color: #FFFFFF;
        width: 90%;
        max-width: 850px;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        max-height: 90vh;
    }

    .modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h3 {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 1.2rem;
    }

    .modal-close-btn {
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: var(--text-light);
        transition: var(--transition);
    }

    .modal-close-btn:hover {
        color: var(--danger);
    }

    .modal-body {
        padding: 24px;
        overflow-y: auto;
    }

    .modal-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px 24px;
    }

    .info-group label {
        font-size: 0.75rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
        display: block;
        margin-bottom: 4px;
    }

    .info-group p {
        font-size: 0.95rem;
        font-weight: 500;
        color: var(--text-main);
    }

    .modal-tab-btn {
        background: none;
        border: none;
        padding: 10px 4px;
        font-weight: 600;
        color: var(--text-muted);
        cursor: pointer;
        font-size: 0.9rem;
        position: relative;
        transition: var(--transition);
        outline: none;
    }

    .modal-tab-btn:hover {
        color: var(--primary);
    }

    .modal-tab-btn.active {
        color: var(--primary);
    }

    .modal-tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background-color: var(--primary);
        border-radius: 3px;
    }

    /* Modal Animation */
    @keyframes scaleIn {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .animate-scale-in {
        animation: scaleIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
</style>
@endsection

@section('scripts')
<script>
    const isSupervisorUser = {{ Auth::user()->isSupervisor() ? 'true' : 'false' }};
    const csrfToken = "{{ csrf_token() }}";

    // Lightbox functions
    window.openLightbox = function(src, name) {
        const modal = document.getElementById('lightbox-modal');
        const img = document.getElementById('lightbox-img');
        const caption = document.getElementById('lightbox-caption');
        img.src = src;
        caption.textContent = 'Foto Penerimaan Agunan - ' + name;
        modal.style.display = 'flex';
        if (window.lucide) lucide.createIcons();
    };

    window.openImagePreview = function(src, name) {
        window.openLightbox(src, name);
    };

    window.closeLightbox = function() {
        document.getElementById('lightbox-modal').style.display = 'none';
    };

    // Resubmit photo preview
    window.previewResubmitPhoto = function(input) {
        const box = document.getElementById('resubmit-foto-preview-box');
        const img = document.getElementById('resubmit-preview-img');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                box.style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    };

    document.addEventListener('DOMContentLoaded', function() {
        // Detail Modal Elements
        const modal = document.getElementById('debtor-detail-modal');
        const closeBtn = document.getElementById('modal-close');
        const closeFooterBtn = document.getElementById('modal-close-footer');
        const viewBtns = document.querySelectorAll('.btn-view-debtor');

        const mName = document.getElementById('modal-debtor-name');
        const mRekening = document.getElementById('modal-debtor-rekening');
        const mCif = document.getElementById('modal-debtor-cif');
        const mJenisPinjaman = document.getElementById('modal-debtor-jenis-pinjaman');
        const mId = document.getElementById('modal-debtor-id');
        const mSector = document.getElementById('modal-debtor-sector');
        const mPlafon = document.getElementById('modal-debtor-plafon');
        const mWilayah = document.getElementById('modal-debtor-wilayah');
        const mStatus = document.getElementById('modal-debtor-status');
        const mKeterangan = document.getElementById('modal-debtor-keterangan');
        const mFotoContainer = document.getElementById('modal-debtor-foto-container');

        const mSph = document.getElementById('modal-debtor-sph');
        const mPencairan = document.getElementById('modal-debtor-pencairan');
        const mJatuhTempo = document.getElementById('modal-debtor-jatuh-tempo');
        const mVerificationBanner = document.getElementById('modal-verification-banner');
        const mBannerStatus = document.getElementById('modal-banner-status');
        const mBannerMeta = document.getElementById('modal-banner-meta');
        const mRejectionBox = document.getElementById('modal-debtor-rejection-box');
        const mRejectionText = document.getElementById('modal-debtor-rejection-text');
        const mSupervisorActions = document.getElementById('modal-supervisor-actions');

        const agunanList = document.getElementById('modal-agunan-list');
        const berkasList = document.getElementById('modal-berkas-list');

        // Reject Modal Elements (Supervisor)
        const rejectModal = document.getElementById('reject-debtor-modal');
        const rejectForm = document.getElementById('reject-debtor-form');
        const rejectNameDisplay = document.getElementById('reject-debtor-name-display');
        const rejectCloseBtn = document.getElementById('reject-modal-close');
        const rejectCancelBtn = document.getElementById('reject-modal-cancel');
        const rejectOpenBtns = document.querySelectorAll('.btn-open-reject-modal');

        function openRejectModal(id, name) {
            rejectForm.action = `/debtors/${id}/reject`;
            rejectNameDisplay.textContent = name;
            document.getElementById('catatan_penolakan').value = '';
            rejectModal.style.display = 'flex';
            if (window.lucide) lucide.createIcons();
        }

        window.openRejectModalFromDetail = function(id, name) {
            modal.style.display = 'none';
            openRejectModal(id, name);
        };

        rejectOpenBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                openRejectModal(this.getAttribute('data-id'), this.getAttribute('data-name'));
            });
        });

        const closeRejectModal = () => { rejectModal.style.display = 'none'; };
        if (rejectCloseBtn) rejectCloseBtn.addEventListener('click', closeRejectModal);
        if (rejectCancelBtn) rejectCancelBtn.addEventListener('click', closeRejectModal);

        // Resubmit Modal Elements (CS)
        const resubmitModal = document.getElementById('resubmit-debtor-modal');
        const resubmitForm = document.getElementById('resubmit-debtor-form');
        const resubmitCloseBtn = document.getElementById('resubmit-modal-close');
        const resubmitCancelBtn = document.getElementById('resubmit-modal-cancel');
        const resubmitBtns = document.querySelectorAll('.btn-resubmit-doc');

        const rSph = document.getElementById('resubmit-no-sph');
        const rPencairan = document.getElementById('resubmit-tanggal-pencairan');
        const rJatuhTempo = document.getElementById('resubmit-tanggal-jatuh-tempo');
        const rDateWarning = document.getElementById('resubmit-date-warning');
        const rConfirmStatus = document.getElementById('resubmit-confirm-status');
        const btnRConfirm = document.getElementById('btn-resubmit-confirm-dates');
        const btnRSubmit = document.getElementById('btn-submit-resubmit');

        let isResubmitDatesConfirmed = false;

        function resetResubmitConfirmation() {
            isResubmitDatesConfirmed = false;
            btnRSubmit.disabled = true;
            btnRSubmit.style.opacity = '0.5';
            btnRSubmit.style.cursor = 'not-allowed';
            rConfirmStatus.innerHTML = '<span style="color: #64748B;">Status: Belum Dikonfirmasi</span>';
            btnRConfirm.className = 'btn btn-secondary';
            btnRConfirm.disabled = true;
        }

        function validateResubmitDates() {
            resetResubmitConfirmation();

            const sphVal = rSph.value.trim();
            const pencairanVal = rPencairan.value;
            const jatuhTempoVal = rJatuhTempo.value;

            if (pencairanVal && jatuhTempoVal) {
                const datePencairan = new Date(pencairanVal);
                const dateJatuhTempo = new Date(jatuhTempoVal);

                if (dateJatuhTempo <= datePencairan) {
                    rDateWarning.style.background = '#FEF2F2';
                    rDateWarning.style.borderColor = '#FCA5A5';
                    rDateWarning.style.color = '#991B1B';
                    rDateWarning.innerHTML = '<strong>❌ Tidak Bisa Dikonfirmasi:</strong> Tanggal Jatuh Tempo harus melebihi Tanggal Pencairan!';
                    btnRConfirm.disabled = true;
                    return;
                }

                if (!sphVal) {
                    rDateWarning.style.background = '#EFF6FF';
                    rDateWarning.style.borderColor = '#BFDBFE';
                    rDateWarning.style.color = '#1E40AF';
                    rDateWarning.innerHTML = 'Tanggal valid, harap isi NO SPH terlebih dahulu.';
                    btnRConfirm.disabled = true;
                    return;
                }

                // Valid
                rDateWarning.style.background = '#ECFDF5';
                rDateWarning.style.borderColor = '#A7F3D0';
                rDateWarning.style.color = '#065F46';
                rDateWarning.innerHTML = '<strong>✅ Valid:</strong> Tanggal Jatuh Tempo melebihi Pencairan. Klik "Konfirmasi SPH & Tanggal".';
                btnRConfirm.disabled = false;
                btnRConfirm.className = 'btn btn-primary';
            } else {
                rDateWarning.style.background = '#FFFBEB';
                rDateWarning.style.borderColor = '#FDE68A';
                rDateWarning.style.color = '#92400E';
                rDateWarning.innerHTML = 'Harap lengkapi NO SPH, Tanggal Pencairan, dan Tanggal Jatuh Tempo.';
                btnRConfirm.disabled = true;
            }
        }

        if (rSph) rSph.addEventListener('input', validateResubmitDates);
        if (rPencairan) rPencairan.addEventListener('change', validateResubmitDates);
        if (rJatuhTempo) rJatuhTempo.addEventListener('change', validateResubmitDates);

        if (btnRConfirm) {
            btnRConfirm.addEventListener('click', function() {
                const pencairanVal = rPencairan.value;
                const jatuhTempoVal = rJatuhTempo.value;
                const sphVal = rSph.value.trim();

                if (!sphVal || !pencairanVal || !jatuhTempoVal) {
                    alert('Harap lengkapi NO SPH dan kedua tanggal!');
                    return;
                }

                if (new Date(jatuhTempoVal) <= new Date(pencairanVal)) {
                    alert('Tanggal Jatuh Tempo tidak bisa dikonfirmasi jika kurang dari atau sama dengan Tanggal Pencairan!');
                    return;
                }

                isResubmitDatesConfirmed = true;
                rConfirmStatus.innerHTML = '<span style="color: #10B981;">✅ Terkonfirmasi: SPH & Tanggal Valid</span>';
                rDateWarning.innerHTML = '<strong>✅ Terkonfirmasi:</strong> Tanggal & SPH siap diserahkan ulang.';
                btnRConfirm.disabled = true;

                btnRSubmit.disabled = false;
                btnRSubmit.style.opacity = '1';
                btnRSubmit.style.cursor = 'pointer';
            });
        }

        if (resubmitForm) {
            resubmitForm.addEventListener('submit', function(e) {
                if (!isResubmitDatesConfirmed) {
                    e.preventDefault();
                    alert('Harap lakukan konfirmasi NO SPH & Tanggal terlebih dahulu!');
                    return false;
                }
            });
        }

        resubmitBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const debtor = JSON.parse(this.getAttribute('data-debtor'));

                resubmitForm.action = `/debtors/${debtor.id}/resubmit`;
                rSph.value = debtor.no_sph || '';
                rPencairan.value = debtor.tanggal_pencairan ? debtor.tanggal_pencairan.substring(0, 10) : '';
                rJatuhTempo.value = debtor.tanggal_jatuh_tempo ? debtor.tanggal_jatuh_tempo.substring(0, 10) : '';
                
                document.getElementById('resubmit-name').value = debtor.name || '';
                document.getElementById('resubmit-rekening').value = debtor.nomor_rekening || '';
                document.getElementById('resubmit-cif').value = debtor.cif || '';
                document.getElementById('resubmit-jenis-pinjaman').value = debtor.jenis_pinjaman || 'KUR Mikro';
                document.getElementById('resubmit-keterangan').value = debtor.keterangan || '';

                const rejectAlert = document.getElementById('resubmit-rejection-alert');
                const rejectText = document.getElementById('resubmit-rejection-text');
                if (debtor.catatan_penolakan) {
                    rejectText.textContent = '"' + debtor.catatan_penolakan + '"';
                    rejectAlert.style.display = 'block';
                } else {
                    rejectAlert.style.display = 'none';
                }

                document.getElementById('resubmit-foto-preview-box').style.display = 'none';
                document.getElementById('resubmit-foto').value = '';

                validateResubmitDates();

                resubmitModal.style.display = 'flex';
                if (window.lucide) lucide.createIcons();
            });
        });

        const closeResubmitModal = () => { resubmitModal.style.display = 'none'; };
        if (resubmitCloseBtn) resubmitCloseBtn.addEventListener('click', closeResubmitModal);
        if (resubmitCancelBtn) resubmitCancelBtn.addEventListener('click', closeResubmitModal);

        // Edit Modal Elements (Existing)
        const editModal = document.getElementById('debtor-edit-modal');
        const editForm = document.getElementById('edit-debtor-form');
        const editCloseBtn = document.getElementById('modal-edit-close');
        const editCancelBtn = document.getElementById('modal-edit-cancel');
        const editBtns = document.querySelectorAll('.btn-edit-debtor');

        const editRekening = document.getElementById('edit-nomor-rekening');
        const editCif = document.getElementById('edit-cif');
        const editName = document.getElementById('edit-name');
        const editJenisPinjaman = document.getElementById('edit-jenis-pinjaman');
        const editSector = document.getElementById('edit-sector');
        const editPlafon = document.getElementById('edit-plafon');
        const editPlafonPreview = document.getElementById('edit-plafon-formatted-preview');
        const editWilayah = document.getElementById('edit-wilayah');
        const editStatus = document.getElementById('edit-status');
        const editKeterangan = document.getElementById('edit-keterangan');
        const editFotoPreview = document.getElementById('edit-foto-preview');
        const imgPreviewTag = document.getElementById('img-preview-tag');

        function updateEditPlafonPreview() {
            if (!editPlafon || !editPlafonPreview) return;
            let val = String(editPlafon.value).replace(/[^0-9]/g, '');
            if (val) {
                editPlafonPreview.textContent = 'Rp ' + Number(val).toLocaleString('id-ID');
            } else {
                editPlafonPreview.textContent = 'Rp 0';
            }
        }

        if (editPlafon) {
            editPlafon.addEventListener('input', updateEditPlafonPreview);
        }

        // Open Detail Modal
        viewBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const debtor = JSON.parse(this.getAttribute('data-debtor'));
                
                mName.textContent = debtor.name;
                mRekening.textContent = debtor.nomor_rekening || '-';
                mCif.textContent = debtor.cif || '-';
                mJenisPinjaman.textContent = debtor.jenis_pinjaman || '-';
                mId.textContent = debtor.id;
                mSector.textContent = debtor.sector ? debtor.sector.replace('Sektor: ', '') : '-';
                mPlafon.textContent = 'Rp ' + Number(debtor.total_plafon).toLocaleString('id-ID');
                mWilayah.textContent = debtor.unit_kerja
                    ? (debtor.lokasi_wilayah && debtor.lokasi_wilayah !== debtor.unit_kerja
                        ? `${debtor.unit_kerja} (${debtor.lokasi_wilayah})`
                        : debtor.unit_kerja)
                    : (debtor.lokasi_wilayah || '-');
                mKeterangan.textContent = debtor.keterangan || 'Tidak ada keterangan.';
                
                // 3 Pilihan Akad
                mSph.textContent = debtor.no_sph || '-';
                mPencairan.textContent = debtor.tanggal_pencairan ? new Date(debtor.tanggal_pencairan).toLocaleDateString('id-ID', {day: '2-digit', month: '2-digit', year: 'numeric'}) : '-';
                mJatuhTempo.textContent = debtor.tanggal_jatuh_tempo ? new Date(debtor.tanggal_jatuh_tempo).toLocaleDateString('id-ID', {day: '2-digit', month: '2-digit', year: 'numeric'}) : '-';

                // Verification Banner
                const docStatus = debtor.status_dokumen || 'MENUNGGU VERIFIKASI';
                if (docStatus === 'SUDAH VERIFIKASI') {
                    mVerificationBanner.style.background = '#ECFDF5';
                    mVerificationBanner.style.border = '1.5px solid #A7F3D0';
                    mVerificationBanner.style.color = '#065F46';
                    mBannerStatus.innerHTML = '<span style="color: #059669;">SUDAH VERIFIKASI (DITERIMA SUPERVISOR)</span>';
                    mBannerMeta.innerHTML = '<span style="background: #DEF7EC; color: #03543F; padding: 4px 10px; border-radius: 20px; font-weight: 700;">✅ Terverifikasi Resmi</span>';
                    mRejectionBox.style.display = 'none';
                } else if (docStatus === 'DITOLAK') {
                    mVerificationBanner.style.background = '#FEF2F2';
                    mVerificationBanner.style.border = '1.5px solid #FCA5A5';
                    mVerificationBanner.style.color = '#991B1B';
                    mBannerStatus.innerHTML = '<span style="color: #DC2626;">DITOLAK SUPERVISOR (PERLU PERBAIKAN)</span>';
                    mBannerMeta.innerHTML = '<span style="background: #FEE2E2; color: #991B1B; padding: 4px 10px; border-radius: 20px; font-weight: 700;">❌ Dikembalikan ke CS</span>';
                    if (debtor.catatan_penolakan) {
                        mRejectionText.textContent = debtor.catatan_penolakan;
                        mRejectionBox.style.display = 'block';
                    } else {
                        mRejectionBox.style.display = 'none';
                    }
                } else {
                    mVerificationBanner.style.background = '#FFFBEB';
                    mVerificationBanner.style.border = '1.5px solid #FDE68A';
                    mVerificationBanner.style.color = '#92400E';
                    mBannerStatus.innerHTML = '<span style="color: #D97706;">MENUNGGU VERIFIKASI SUPERVISOR</span>';
                    mBannerMeta.innerHTML = '<span style="background: #FEF3C7; color: #92400E; padding: 4px 10px; border-radius: 20px; font-weight: 700;">⏳ Dalam Antrean Review</span>';
                    mRejectionBox.style.display = 'none';
                }

                // Foto Penerimaan Agunan (HD Display with click to zoom)
                if (debtor.foto_penerimaan_agunan) {
                    mFotoContainer.innerHTML = `
                        <div style="cursor: pointer; text-align: center; width: 100%;" onclick="openLightbox('/storage/${debtor.foto_penerimaan_agunan}', '${debtor.name}')">
                            <img src="/storage/${debtor.foto_penerimaan_agunan}" alt="Foto Penerimaan Agunan" style="max-width: 100%; max-height: 220px; border-radius: 8px; border: 1.5px solid #00529C; box-shadow: 0 4px 12px rgba(0,0,0,0.1); object-fit: contain;">
                            <div style="font-size: 0.75rem; color: #00529C; font-weight: 700; margin-top: 6px; display: flex; align-items: center; justify-content: center; gap: 4px;">
                                <i data-lucide="zoom-in" style="width: 14px; height: 14px;"></i> Klik untuk melihat foto resolusi penuh
                            </div>
                        </div>
                    `;
                } else {
                    mFotoContainer.innerHTML = `<span style="font-size: 0.85rem; color: var(--text-muted); font-style: italic;">Belum ada foto penerimaan agunan yang diunggah</span>`;
                }

                // Status Kredit
                let statusBadge = '';
                if (debtor.status === 'LANCAR') {
                    statusBadge = '<span class="status-badge status-lancar">Lancar</span>';
                } else if (debtor.status === 'PERHATIAN') {
                    statusBadge = '<span class="status-badge status-perhatian">Perhatian</span>';
                } else if (debtor.status === 'KURANG LANCAR') {
                    statusBadge = '<span class="status-badge status-kurang-lancar">Kurang Lancar</span>';
                } else if (debtor.status === 'DIRAGUKAN') {
                    statusBadge = '<span class="status-badge status-diragukan">Diragukan</span>';
                } else if (debtor.status === 'MACET') {
                    statusBadge = '<span class="status-badge status-macet">Macet</span>';
                } else {
                    statusBadge = `<span class="status-badge status-lancar">${debtor.status}</span>`;
                }
                mStatus.innerHTML = statusBadge;

                // Supervisor Actions inside modal
                mSupervisorActions.innerHTML = '';
                if (isSupervisorUser && docStatus !== 'SUDAH VERIFIKASI') {
                    mSupervisorActions.innerHTML = `
                        <form action="/debtors/${debtor.id}/approve" method="POST" style="margin: 0; display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin MENERIMA dan memverifikasi dokumen debitur ini?');">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <button type="submit" class="btn btn-primary" style="background: #10B981; border-color: #059669; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                                <i data-lucide="check"></i> Terima Dokumen
                            </button>
                        </form>
                        <button type="button" class="btn btn-danger" onclick="openRejectModalFromDetail('${debtor.id}', '${debtor.name}')" style="background: #DC2626; border-color: #B91C1C; color: #fff; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                            <i data-lucide="x"></i> Tolak Dokumen
                        </button>
                    `;
                }

                // Populate Agunan List
                agunanList.innerHTML = '';
                if (debtor.collaterals && debtor.collaterals.length > 0) {
                    debtor.collaterals.forEach(agn => {
                        let statusAgnClass = '';
                        if (agn.status_verifikasi === 'Diverifikasi') statusAgnClass = 'status-diverifikasi';
                        else if (agn.status_verifikasi === 'Menunggu') statusAgnClass = 'status-menunggu';
                        else statusAgnClass = 'status-audit';

                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td style="font-weight: 600; color: var(--primary);">${agn.id}</td>
                            <td>${agn.jenis}</td>
                            <td style="font-weight: 600;">Rp ${Number(agn.nilai_taksasi).toLocaleString('id-ID')}</td>
                            <td>${agn.nomor_agunan}</td>
                            <td>${agn.nama_pemilik}</td>
                            <td><span class="status-badge ${statusAgnClass}">${agn.status_verifikasi}</span></td>
                        `;
                        agunanList.appendChild(tr);
                    });
                } else {
                    agunanList.innerHTML = `<tr><td colspan="6" style="text-align: center; color: var(--text-muted); padding: 16px;">Tidak ada data agunan.</td></tr>`;
                }

                // Populate Berkas List
                berkasList.innerHTML = '';
                if (debtor.files && debtor.files.length > 0) {
                    debtor.files.forEach(f => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td style="font-weight: 600; color: var(--primary);">${f.id}</td>
                            <td>${f.tipe_produk}</td>
                            <td>
                                <div>Rek: ${f.nomor_rekening}</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">CIF: ${f.cif}</div>
                            </td>
                            <td>
                                <span style="font-weight: 600;">R: ${f.ruang} / L: ${f.lemari} / Rk: ${f.rak} / B: ${f.baris}</span>
                            </td>
                            <td>${new Date(f.tanggal_masuk).toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'})}</td>
                            <td>
                                ${f.has_physical_file 
                                    ? '<span class="status-badge status-lengkap"><i data-lucide="check" style="width: 10px;"></i> Ada</span>' 
                                    : '<span class="status-badge status-macet"><i data-lucide="x" style="width: 10px;"></i> Kosong</span>'}
                            </td>
                        `;
                        berkasList.appendChild(tr);
                    });
                } else {
                    berkasList.innerHTML = `<tr><td colspan="6" style="text-align: center; color: var(--text-muted); padding: 16px;">Tidak ada berkas arsip.</td></tr>`;
                }

                lucide.createIcons();
                modal.style.display = 'flex';
            });
        });

        // Open Edit Modal
        editBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const debtor = JSON.parse(this.getAttribute('data-debtor'));
                
                editForm.action = `/debtors/${debtor.id}/update`;
                editRekening.value = debtor.nomor_rekening || '';
                editCif.value = debtor.cif || '';
                editName.value = debtor.name || '';
                editJenisPinjaman.value = debtor.jenis_pinjaman || 'KUR Mikro';
                editSector.value = debtor.sector ? debtor.sector.replace('Sektor: ', '') : '';
                editPlafon.value = debtor.total_plafon || '';
                updateEditPlafonPreview();
                editWilayah.value = debtor.lokasi_wilayah || '';
                editStatus.value = debtor.status || 'LANCAR';
                editKeterangan.value = debtor.keterangan || '';

                if (debtor.foto_penerimaan_agunan) {
                    imgPreviewTag.src = `/storage/${debtor.foto_penerimaan_agunan}`;
                    editFotoPreview.style.display = 'block';
                } else {
                    imgPreviewTag.src = '';
                    editFotoPreview.style.display = 'none';
                }

                lucide.createIcons();
                editModal.style.display = 'flex';
            });
        });

        // Close functions
        const closeModal = () => { modal.style.display = 'none'; };
        const closeEditModal = () => { editModal.style.display = 'none'; };

        closeBtn.addEventListener('click', closeModal);
        closeFooterBtn.addEventListener('click', closeModal);
        editCloseBtn.addEventListener('click', closeEditModal);
        editCancelBtn.addEventListener('click', closeEditModal);

        window.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
            if (e.target === editModal) closeEditModal();
            if (e.target === rejectModal) closeRejectModal();
            if (e.target === resubmitModal) closeResubmitModal();
        });

        // Modal Tab Toggles
        const tabAgunanBtn = document.getElementById('tab-agunan-btn');
        const tabBerkasBtn = document.getElementById('tab-berkas-btn');
        const tabAgunanContent = document.getElementById('tab-agunan');
        const tabBerkasContent = document.getElementById('tab-berkas');

        tabAgunanBtn.addEventListener('click', () => {
            tabAgunanBtn.classList.add('active');
            tabBerkasBtn.classList.remove('active');
            tabAgunanContent.style.display = 'block';
            tabBerkasContent.style.display = 'none';
        });

        tabBerkasBtn.addEventListener('click', () => {
            tabBerkasBtn.classList.add('active');
            tabAgunanBtn.classList.remove('active');
            tabBerkasContent.style.display = 'block';
            tabBerkasContent.style.display = 'none';
        });
    });
</script>
@endsection
