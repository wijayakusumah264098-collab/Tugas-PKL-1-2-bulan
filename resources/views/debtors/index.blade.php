@extends('layouts.app')

@section('title', 'Daftar Debitur - BRIMEN Financial Management')

@section('content')
<div class="debtors-container animate-fade-in">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-title-area">
            <h2>Data Master Debitur</h2>
            <p>Kelola profil debitur, riwayat agunan, dan letak berkas arsip.</p>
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

    <!-- Filter & Search Toolbar -->
    <div class="card-panel">
        <div class="panel-body" style="padding: 16px 24px;">
            <form action="{{ route('debtors.index') }}" method="GET" class="filter-form" style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 250px; position: relative;">
                    <i data-lucide="search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-light); width: 16px;"></i>
                    <input type="text" name="search" class="search-input" placeholder="Cari nama debitur, ID, sektor, atau wilayah..." value="{{ $search }}" style="padding-left: 36px; width: 100%;">
                </div>
                
                <div style="width: 200px;">
                    <select name="status" class="search-input" style="width: 100%; padding-left: 12px;">
                        <option value="">Semua Status Kredit</option>
                        <option value="LANCAR" {{ $status == 'LANCAR' ? 'selected' : '' }}>LANCAR</option>
                        <option value="PERHATIAN" {{ $status == 'PERHATIAN' ? 'selected' : '' }}>DALAM PERHATIAN</option>
                        <option value="MACET" {{ $status == 'MACET' ? 'selected' : '' }}>MACET</option>
                    </select>
                </div>

                <div style="display: flex; gap: 8px;">
                    <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">
                        Filter
                    </button>
                    @if ($search || $status)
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
                            <th>ID Debitur</th>
                            <th>Nama Debitur</th>
                            <th>Sektor Bisnis</th>
                            <th>Total Plafon</th>
                            <th>Wilayah Kerja</th>
                            <th>Status Kredit</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($debtors as $debtor)
                            <tr>
                                <td style="font-weight: 600; color: var(--primary);">{{ $debtor->id }}</td>
                                <td style="font-weight: 600; font-family: 'Outfit', sans-serif;">{{ $debtor->name }}</td>
                                <td>{{ str_replace('Sektor: ', '', $debtor->sector) }}</td>
                                <td style="font-weight: 600;">Rp {{ number_format($debtor->total_plafon, 0, ',', '.') }}</td>
                                <td>{{ $debtor->lokasi_wilayah }}</td>
                                <td>
                                    @if ($debtor->status === 'LANCAR')
                                        <span class="status-badge status-lancar">Lancar</span>
                                    @elseif ($debtor->status === 'PERHATIAN')
                                        <span class="status-badge status-perhatian">Perhatian</span>
                                    @elseif ($debtor->status === 'MACET')
                                        <span class="status-badge status-macet">Macet</span>
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    <div style="display: inline-flex; gap: 8px; justify-content: flex-end;">
                                        <!-- Detail Button -->
                                        <button class="action-btn btn-view-debtor" 
                                                data-debtor="{{ json_encode($debtor) }}" 
                                                title="Lihat Detail Debitur">
                                            <i data-lucide="eye" style="width: 16px; height: 16px;"></i>
                                        </button>

                                        <!-- Soft Delete Form -->
                                        <form action="{{ route('debtors.destroy', $debtor->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data debitur ini? (Data dapat dipulihkan)');">
                                            @csrf
                                            <button type="submit" class="action-btn btn-delete" title="Hapus (Soft Delete)">
                                                <i data-lucide="trash-2" style="width: 16px; height: 16px;"></i>
                                            </button>
                                        </form>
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
    <div class="modal-card animate-scale-in">
        <div class="modal-header">
            <h3><i data-lucide="user" style="color: var(--primary);"></i> Rincian Informasi Debitur</h3>
            <button class="modal-close-btn" id="modal-close">&times;</button>
        </div>
        <div class="modal-body">
            <!-- Grid info debitur -->
            <div class="modal-info-grid">
                <div class="info-group">
                    <label>Nama Debitur</label>
                    <p id="modal-debtor-name" style="font-weight: 700; color: #000;"></p>
                </div>
                <div class="info-group">
                    <label>ID Debitur</label>
                    <p id="modal-debtor-id"></p>
                </div>
                <div class="info-group">
                    <label>Sektor Bisnis</label>
                    <p id="modal-debtor-sector"></p>
                </div>
                <div class="info-group">
                    <label>Total Plafon Kredit</label>
                    <p id="modal-debtor-plafon" style="font-weight: 600; color: var(--primary);"></p>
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
        <div class="modal-footer" style="padding: 16px 24px; border-top: 1px solid var(--border-color); text-align: right;">
            <button class="btn btn-secondary" id="modal-close-footer">Tutup</button>
        </div>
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
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('debtor-detail-modal');
        const closeBtn = document.getElementById('modal-close');
        const closeFooterBtn = document.getElementById('modal-close-footer');
        const viewBtns = document.querySelectorAll('.btn-view-debtor');

        // Modal fields
        const mName = document.getElementById('modal-debtor-name');
        const mId = document.getElementById('modal-debtor-id');
        const mSector = document.getElementById('modal-debtor-sector');
        const mPlafon = document.getElementById('modal-debtor-plafon');
        const mWilayah = document.getElementById('modal-debtor-wilayah');
        const mStatus = document.getElementById('modal-debtor-status');

        // Modal Lists
        const agunanList = document.getElementById('modal-agunan-list');
        const berkasList = document.getElementById('modal-berkas-list');

        // Open Modal
        viewBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const debtor = JSON.parse(this.getAttribute('data-debtor'));
                
                // Set text contents
                mName.textContent = debtor.name;
                mId.textContent = debtor.id;
                mSector.textContent = debtor.sector ? debtor.sector.replace('Sektor: ', '') : '-';
                mPlafon.textContent = 'Rp ' + Number(debtor.total_plafon).toLocaleString('id-ID');
                mWilayah.textContent = debtor.lokasi_wilayah;
                
                // Status badge logic
                let statusBadge = '';
                if (debtor.status === 'LANCAR') {
                    statusBadge = '<span class="status-badge status-lancar">Lancar</span>';
                } else if (debtor.status === 'PERHATIAN') {
                    statusBadge = '<span class="status-badge status-perhatian">Perhatian</span>';
                } else {
                    statusBadge = '<span class="status-badge status-macet">Macet</span>';
                }
                mStatus.innerHTML = statusBadge;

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

                // Re-init icons dynamically generated
                lucide.createIcons();

                // Open modal
                modal.style.display = 'flex';
            });
        });

        // Close functions
        const closeModal = () => {
            modal.style.display = 'none';
        };

        closeBtn.addEventListener('click', closeModal);
        closeFooterBtn.addEventListener('click', closeModal);
        window.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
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
            tabAgunanContent.style.display = 'none';
        });
    });
</script>
@endsection
