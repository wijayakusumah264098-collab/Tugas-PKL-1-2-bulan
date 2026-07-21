@extends('layouts.app')

@section('title', 'Tambah Berkas Baru - BRIMEN Financial Management')

@section('content')
<div class="create-file-container animate-fade-in">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-title-area">
            <h2>Tambah Berkas Baru</h2>
            <p>Daftarkan data debitur, agunan, serta tentukan letak penyimpanan berkas arsip.</p>
        </div>
        <div class="page-actions-area">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i data-lucide="arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <!-- Main Form -->
    <form action="{{ route('files.store') }}" method="POST" id="create-file-form">
        @csrf
        
        <div class="form-grid" style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 28px; align-items: start;">
            
            <!-- Left Column: Data Debitur & Agunan -->
            <div style="display: flex; flex-direction: column; gap: 28px;">
                <!-- Panel 1: Data Debitur -->
                <div class="card-panel">
                    <div class="panel-header">
                        <h3><i data-lucide="user" style="color: var(--primary);"></i> Data Debitur & Rekening</h3>
                    </div>
                    <div class="panel-body" style="display: flex; flex-direction: column; gap: 16px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label for="periode_pelaporan" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Periode Pelaporan <span style="color: var(--danger);">*</span></label>
                                <input type="text" name="periode_pelaporan" id="periode_pelaporan" class="search-input" placeholder="e.g. Juni 2026" value="{{ old('periode_pelaporan', date('F Y')) }}" required style="width: 100%; background: #fff;">
                            </div>
                            <div class="form-group">
                                <label for="branch_cabang" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Kantor Cabang Pengelola <span style="color: var(--danger);">*</span></label>
                                <select name="branch_cabang" id="branch_cabang" class="search-input" required style="width: 100%; background: #fff; padding-left: 12px;">
                                    <option value="">Pilih Kantor Cabang</option>
                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch }}" {{ old('branch_cabang') == $branch ? 'selected' : '' }}>{{ $branch }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="nama_debitur" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Nama Lengkap Debitur <span style="color: var(--danger);">*</span></label>
                            <input type="text" name="nama_debitur" id="nama_debitur" class="search-input" placeholder="Masukkan nama debitur / perusahaan..." value="{{ old('nama_debitur') }}" required style="width: 100%; background: #fff;">
                        </div>

                        <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label for="nomor_rekening" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Nomor Rekening Pinjaman <span style="color: var(--danger);">*</span></label>
                                <input type="text" name="nomor_rekening" id="nomor_rekening" class="search-input" placeholder="e.g. 0922109823901" value="{{ old('nomor_rekening') }}" required style="width: 100%; background: #fff;">
                            </div>
                            <div class="form-group">
                                <label for="cif" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Nomor CIF Debitur <span style="color: var(--danger);">*</span></label>
                                <input type="text" name="cif" id="cif" class="search-input" placeholder="e.g. CIF82719" value="{{ old('cif') }}" required style="width: 100%; background: #fff;">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Panel 2: Data Agunan -->
                <div class="card-panel">
                    <div class="panel-header">
                        <h3><i data-lucide="shield" style="color: var(--primary);"></i> Spesifikasi Agunan</h3>
                    </div>
                    <div class="panel-body" style="display: flex; flex-direction: column; gap: 16px;">
                        <div class="form-group">
                            <label for="jenis_agunan" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Jenis Agunan <span style="color: var(--danger);">*</span></label>
                            <select name="jenis_agunan" id="jenis_agunan" class="search-input" required style="width: 100%; background: #fff; padding-left: 12px;">
                                <option value="">Pilih Jenis Agunan</option>
                                <option value="Rumah Tinggal" {{ old('jenis_agunan') == 'Rumah Tinggal' ? 'selected' : '' }}>Rumah Tinggal</option>
                                <option value="Gedung Perkantoran" {{ old('jenis_agunan') == 'Gedung Perkantoran' ? 'selected' : '' }}>Gedung Perkantoran</option>
                                <option value="Ruko" {{ old('jenis_agunan') == 'Ruko' ? 'selected' : '' }}>Rumah Toko (Ruko)</option>
                                <option value="Armada Logistik" {{ old('jenis_agunan') == 'Armada Logistik' ? 'selected' : '' }}>Armada Logistik / Kendaraan</option>
                                <option value="Logam Mulia" {{ old('jenis_agunan') == 'Logam Mulia' ? 'selected' : '' }}>Emas / Logam Mulia</option>
                                <option value="Lainnya" {{ old('jenis_agunan') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label for="nomor_agunan" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Nomor Dokumen Agunan (SHM/BPKB) <span style="color: var(--danger);">*</span></label>
                                <input type="text" name="nomor_agunan" id="nomor_agunan" class="search-input" placeholder="e.g. SHM No. 9812/2021" value="{{ old('nomor_agunan') }}" required style="width: 100%; background: #fff;">
                            </div>
                            <div class="form-group">
                                <label for="nama_pemilik_agunan" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Nama Pemilik Agunan <span style="color: var(--danger);">*</span></label>
                                <input type="text" name="nama_pemilik_agunan" id="nama_pemilik_agunan" class="search-input" placeholder="Nama sesuai sertifikat..." value="{{ old('nama_pemilik_agunan') }}" required style="width: 100%; background: #fff;">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="keterangan_tambahan" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Keterangan Tambahan / Catatan Fisik</label>
                            <textarea name="keterangan_tambahan" id="keterangan_tambahan" class="search-input" rows="3" placeholder="Tambahkan rincian letak spesifik atau kondisi berkas jika ada..." style="width: 100%; background: #fff; height: auto; padding: 12px;">{{ old('keterangan_tambahan') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Letak Penyimpanan & Verifikasi -->
            <div style="display: flex; flex-direction: column; gap: 28px;">
                <!-- Panel 3: Letak Berkas (Fisik) & Kode Lokasi (Sistem) -->
                <div class="card-panel">
                    <div class="panel-header" style="background: var(--primary-light);">
                        <h3 style="color: var(--primary);"><i data-lucide="archive-restore"></i> Penempatan Arsip & Lokasi</h3>
                    </div>
                    <div class="panel-body" style="display: flex; flex-direction: column; gap: 20px;">
                        
                        <!-- Letak Berkas (Fisik) - Helper Set -->
                        <div style="background-color: #F8FAFC; border: 1px dashed var(--border-color); padding: 14px; border-radius: var(--radius-md);">
                            <h4 style="font-size: 0.85rem; margin-bottom: 10px; color: var(--primary); text-transform: uppercase; letter-spacing: 0.5px;">1. Letak Berkas (Fisik)</h4>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">
                                <div>
                                    <label style="font-size: 0.75rem; font-weight: 600; color: var(--text-muted);">Ruang</label>
                                    <select id="letak_ruang" class="search-input" style="width: 100%; font-size: 0.85rem; padding: 8px; background: #fff;">
                                        <option value="">Pilih</option>
                                        @foreach ($ruangOptions as $opt)
                                            <option value="{{ $opt }}">{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label style="font-size: 0.75rem; font-weight: 600; color: var(--text-muted);">Lemari</label>
                                    <select id="letak_lemari" class="search-input" style="width: 100%; font-size: 0.85rem; padding: 8px; background: #fff;">
                                        <option value="">Pilih</option>
                                        @foreach ($lemariOptions as $opt)
                                            <option value="{{ $opt }}">{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <div>
                                    <label style="font-size: 0.75rem; font-weight: 600; color: var(--text-muted);">Rak</label>
                                    <select id="letak_rak" class="search-input" style="width: 100%; font-size: 0.85rem; padding: 8px; background: #fff;">
                                        <option value="">Pilih</option>
                                        @foreach ($rakOptions as $opt)
                                            <option value="{{ $opt }}">{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label style="font-size: 0.75rem; font-weight: 600; color: var(--text-muted);">Baris</label>
                                    <select id="letak_baris" class="search-input" style="width: 100%; font-size: 0.85rem; padding: 8px; background: #fff;">
                                        <option value="">Pilih</option>
                                        @foreach ($barisOptions as $opt)
                                            <option value="{{ $opt }}">{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Sync Arrow Icon -->
                        <div style="display: flex; justify-content: center; align-items: center; margin: -10px 0; color: var(--primary);">
                            <i data-lucide="arrow-down-up" style="stroke-width: 1.5; width: 20px; height: 20px;"></i>
                            <span style="font-size: 0.75rem; font-weight: 600; margin-left: 6px; color: var(--text-light);">Auto-sinkronisasi Aktif</span>
                        </div>

                        <!-- Kode Lokasi (Sistem/Arsip) - Submitted Set -->
                        <div style="background-color: var(--primary-light); border: 1px solid rgba(0, 82, 156, 0.15); padding: 14px; border-radius: var(--radius-md);">
                            <h4 style="font-size: 0.85rem; margin-bottom: 10px; color: var(--primary-dark); text-transform: uppercase; letter-spacing: 0.5px;">2. Kode Lokasi (Sistem / Arsip)</h4>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">
                                <div>
                                    <label for="ruang" style="font-size: 0.75rem; font-weight: 600; color: var(--primary-dark);">Ruang <span style="color: var(--danger);">*</span></label>
                                    <select name="ruang" id="kode_ruang" class="search-input" required style="width: 100%; font-size: 0.85rem; padding: 8px; background: #fff;">
                                        <option value="">Pilih</option>
                                        @foreach ($ruangOptions as $opt)
                                            <option value="{{ $opt }}" {{ old('ruang') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="lemari" style="font-size: 0.75rem; font-weight: 600; color: var(--primary-dark);">Lemari <span style="color: var(--danger);">*</span></label>
                                    <select name="lemari" id="kode_lemari" class="search-input" required style="width: 100%; font-size: 0.85rem; padding: 8px; background: #fff;">
                                        <option value="">Pilih</option>
                                        @foreach ($lemariOptions as $opt)
                                            <option value="{{ $opt }}" {{ old('lemari') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Box & Rak -->
                            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; margin-bottom: 10px;">
                                <div style="grid-column: span 2;">
                                    <label for="rak" style="font-size: 0.75rem; font-weight: 600; color: var(--primary-dark);">Rak <span style="color: var(--danger);">*</span></label>
                                    <select name="rak" id="kode_rak" class="search-input" required style="width: 100%; font-size: 0.85rem; padding: 8px; background: #fff;">
                                        <option value="">Pilih</option>
                                        @foreach ($rakOptions as $opt)
                                            <option value="{{ $opt }}" {{ old('rak') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label style="font-size: 0.75rem; font-weight: 600; color: var(--primary-dark);">Box</label>
                                    <input type="text" class="search-input" placeholder="Box 1" readonly value="Box A" style="width: 100%; font-size: 0.85rem; padding: 8px; background: #E2E8F0; text-align: center; font-weight: 600;">
                                </div>
                            </div>

                            <div>
                                <label for="baris" style="font-size: 0.75rem; font-weight: 600; color: var(--primary-dark);">Baris <span style="color: var(--danger);">*</span></label>
                                <select name="baris" id="kode_baris" class="search-input" required style="width: 100%; font-size: 0.85rem; padding: 8px; background: #fff;">
                                    <option value="">Pilih</option>
                                    @foreach ($barisOptions as $opt)
                                        <option value="{{ $opt }}" {{ old('baris') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Panel 4: Status Verifikasi & Berkas Fisik -->
                <div class="card-panel">
                    <div class="panel-header">
                        <h3><i data-lucide="shield-check" style="color: var(--primary);"></i> Status Dokumen</h3>
                    </div>
                    <div class="panel-body" style="display: flex; flex-direction: column; gap: 20px;">
                        
                        <!-- Verifikasi Status -->
                        <div>
                            <label style="font-weight: 600; font-size: 0.85rem; display: block; margin-bottom: 8px;">Status Verifikasi Berkas <span style="color: var(--danger);">*</span></label>
                            <input type="hidden" name="is_verified" id="is_verified_input" value="0">
                            
                            <div class="selector-cards-container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                                <div class="selector-card active" id="verified-card-no" onclick="selectVerified('0')">
                                    <i data-lucide="clock" class="card-icon" style="color: var(--warning);"></i>
                                    <div class="card-label">Menunggu</div>
                                </div>
                                <div class="selector-card" id="verified-card-yes" onclick="selectVerified('1')">
                                    <i data-lucide="check-circle" class="card-icon" style="color: var(--success);"></i>
                                    <div class="card-label">Diverifikasi</div>
                                </div>
                            </div>
                        </div>

                        <!-- Fisik Status -->
                        <div>
                            <label style="font-weight: 600; font-size: 0.85rem; display: block; margin-bottom: 8px;">Ketersediaan Fisik Berkas <span style="color: var(--danger);">*</span></label>
                            <input type="hidden" name="has_physical_file" id="has_physical_file_input" value="1">
                            
                            <div class="selector-cards-container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                                <div class="selector-card" id="physical-card-no" onclick="selectPhysical('0')">
                                    <i data-lucide="file-x" class="card-icon" style="color: var(--danger);"></i>
                                    <div class="card-label">Kosong</div>
                                </div>
                                <div class="selector-card active" id="physical-card-yes" onclick="selectPhysical('1')">
                                    <i data-lucide="file-text" class="card-icon" style="color: var(--success);"></i>
                                    <div class="card-label">Ada Fisik</div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary" style="padding: 14px; width: 100%; display: flex; justify-content: center; font-weight: 700; font-size: 1rem; border-radius: var(--radius-md); box-shadow: var(--shadow-md);">
                    <i data-lucide="save"></i> Simpan & Daftarkan Berkas
                </button>
            </div>

        </div>
    </form>
</div>

<style>
    /* Status Card Selector Styles */
    .selector-card {
        border: 1px solid var(--border-color);
        background: #fff;
        padding: 16px 12px;
        border-radius: var(--radius-md);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: var(--transition);
        text-align: center;
    }

    .selector-card:hover {
        border-color: var(--primary-light);
        background-color: var(--bg-main);
    }

    .selector-card.active {
        border-color: var(--primary);
        background-color: var(--primary-light);
        box-shadow: 0 0 0 2px var(--primary);
    }

    .selector-card.active .card-label {
        font-weight: 700;
        color: var(--primary-dark);
    }

    .card-icon {
        width: 24px;
        height: 24px;
    }

    .card-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-muted);
    }
</style>
@endsection

@section('scripts')
<script>
    // Functions to toggle custom card selectors
    function selectVerified(val) {
        document.getElementById('is_verified_input').value = val;
        
        const cardYes = document.getElementById('verified-card-yes');
        const cardNo = document.getElementById('verified-card-no');
        
        if (val === '1') {
            cardYes.classList.add('active');
            cardNo.classList.remove('active');
        } else {
            cardNo.classList.add('active');
            cardYes.classList.remove('active');
        }
    }

    function selectPhysical(val) {
        document.getElementById('has_physical_file_input').value = val;
        
        const cardYes = document.getElementById('physical-card-yes');
        const cardNo = document.getElementById('physical-card-no');
        
        if (val === '1') {
            cardYes.classList.add('active');
            cardNo.classList.remove('active');
        } else {
            cardNo.classList.add('active');
            cardYes.classList.remove('active');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Dropdown synchronization logic (Fisik -> Sistem/Arsip)
        const lRuang = document.getElementById('letak_ruang');
        const lLemari = document.getElementById('letak_lemari');
        const lRak = document.getElementById('letak_rak');
        const lBaris = document.getElementById('letak_baris');

        const kRuang = document.getElementById('kode_ruang');
        const kLemari = document.getElementById('kode_lemari');
        const kRak = document.getElementById('kode_rak');
        const kBaris = document.getElementById('kode_baris');

        // Sync Ruang
        lRuang.addEventListener('change', function() {
            kRuang.value = this.value;
        });
        kRuang.addEventListener('change', function() {
            lRuang.value = this.value;
        });

        // Sync Lemari
        lLemari.addEventListener('change', function() {
            kLemari.value = this.value;
        });
        kLemari.addEventListener('change', function() {
            lLemari.value = this.value;
        });

        // Sync Rak
        lRak.addEventListener('change', function() {
            kRak.value = this.value;
        });
        kRak.addEventListener('change', function() {
            lRak.value = this.value;
        });

        // Sync Baris
        lBaris.addEventListener('change', function() {
            kBaris.value = this.value;
        });
        kBaris.addEventListener('change', function() {
            lBaris.value = this.value;
        });
    });
</script>
@endsection
