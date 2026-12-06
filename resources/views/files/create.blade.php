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
    <form action="{{ route('files.store') }}" method="POST" id="create-file-form" enctype="multipart/form-data">
        @csrf
        
        <div class="form-grid" style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 28px; align-items: start;">
            
            <!-- Left Column: Data Debitur & Agunan -->
            <div style="display: flex; flex-direction: column; gap: 28px;">
                <!-- Panel 0: 3 Pilihan Wajib CS (NO SPH, Tanggal Pencairan, Tanggal Jatuh Tempo) -->
                <div class="card-panel" style="border: 2px solid #00529C; box-shadow: 0 4px 12px rgba(0, 82, 156, 0.12); overflow: hidden;">
                    <div class="panel-header" style="background: linear-gradient(135deg, #00529C 0%, #003366 100%); color: #fff; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="color: #fff; font-size: 1rem; display: flex; align-items: center; gap: 8px; margin: 0;">
                            <i data-lucide="file-check-2" style="color: #FFA048;"></i> Validasi Akad Pembiayaan (3 Pilihan Wajib CS)
                        </h3>
                        <span style="background: #FFA048; color: #fff; font-size: 0.72rem; padding: 4px 10px; border-radius: 20px; font-weight: 700; letter-spacing: 0.5px;">WAJIB DIKONFIRMASI</span>
                    </div>
                    <div class="panel-body" style="padding: 20px; display: flex; flex-direction: column; gap: 16px; background: #FAFDFE;">
                        
                        <!-- 1. NO SPH -->
                        <div class="form-group">
                            <label for="no_sph" class="form-label" style="font-weight: 700; display: block; margin-bottom: 6px; color: #0F172A;">
                                1. NO SPH (Bisa Diketik) <span style="color: var(--danger);">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="no_sph" 
                                id="no_sph" 
                                class="search-input" 
                                placeholder="Ketik No. SPH (contoh: SPH/BRI/2026/0892)" 
                                value="{{ old('no_sph') }}" 
                                required 
                                style="width: 100%; background: #fff; font-size: 0.95rem; font-weight: 600; color: #00529C; border: 1.5px solid #CBD5E1;"
                            >
                        </div>

                        <!-- 2. Tanggal Pencairan & 3. Tanggal Jatuh Tempo -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label for="tanggal_pencairan" class="form-label" style="font-weight: 700; display: block; margin-bottom: 6px; color: #0F172A;">
                                    2. TANGGAL Pencairan <span style="color: var(--danger);">*</span>
                                </label>
                                <input 
                                    type="date" 
                                    name="tanggal_pencairan" 
                                    id="tanggal_pencairan" 
                                    class="search-input" 
                                    value="{{ old('tanggal_pencairan') }}" 
                                    required 
                                    style="width: 100%; background: #fff; border: 1.5px solid #CBD5E1;"
                                >
                            </div>
                            <div class="form-group">
                                <label for="tanggal_jatuh_tempo" class="form-label" style="font-weight: 700; display: block; margin-bottom: 6px; color: #0F172A;">
                                    3. TANGGAL Jatuh Tempo <span style="color: var(--danger);">*</span>
                                </label>
                                <input 
                                    type="date" 
                                    name="tanggal_jatuh_tempo" 
                                    id="tanggal_jatuh_tempo" 
                                    class="search-input" 
                                    value="{{ old('tanggal_jatuh_tempo') }}" 
                                    required 
                                    style="width: 100%; background: #fff; border: 1.5px solid #CBD5E1;"
                                >
                            </div>
                        </div>

                        <!-- Box Pesan Validasi Real-time -->
                        <div id="date-validation-box" style="padding: 12px 16px; border-radius: 8px; font-size: 0.85rem; display: flex; align-items: flex-start; gap: 10px; background: #FFFBEB; border: 1px solid #FDE68A; color: #92400E; transition: all 0.2s;">
                            <i data-lucide="info" id="date-validation-icon" style="width: 18px; height: 18px; flex-shrink: 0; margin-top: 2px;"></i>
                            <div id="date-validation-message" style="line-height: 1.4;">
                                Masukkan <strong>NO SPH</strong>, <strong>TANGGAL Pencairan</strong>, dan <strong>TANGGAL Jatuh Tempo</strong>. Tanggal jatuh tempo harus melebihi tanggal pencairan sebelum dapat dikonfirmasi.
                            </div>
                        </div>

                        <!-- Confirmation Button & Status -->
                        <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 10px; border-top: 1px dashed #CBD5E1; flex-wrap: wrap; gap: 10px;">
                            <div id="confirmation-status-indicator" style="font-size: 0.82rem; font-weight: 700; color: #64748B; display: flex; align-items: center; gap: 6px;">
                                <i data-lucide="clock" id="status-icon" style="width: 16px; height: 16px;"></i> 
                                <span id="status-text">Status: Belum Dikonfirmasi</span>
                            </div>
                            <button 
                                type="button" 
                                id="btn-konfirmasi-sph-tanggal" 
                                class="btn btn-secondary" 
                                style="font-weight: 700; font-size: 0.85rem; padding: 8px 18px; display: flex; align-items: center; gap: 6px;" 
                                disabled
                            >
                                <i data-lucide="check-check"></i> Konfirmasi SPH & Tanggal
                            </button>
                        </div>

                    </div>
                </div>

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
                                <label for="branch_cabang" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Unit / Kantor Cabang Pengelola <span style="color: var(--danger);">*</span></label>
                                @if ($userUnit)
                                    <input type="hidden" name="branch_cabang" value="{{ $userUnit }}">
                                    <div class="search-input" style="width: 100%; background: #EFF6FF; border: 1.5px solid #93C5FD; color: #1E3A8A; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                                        <i data-lucide="building-2" style="width: 16px; height: 16px; flex-shrink: 0;"></i>
                                        <span>{{ $userUnit }}</span>
                                    </div>
                                    <div style="font-size: 0.74rem; color: #0369A1; margin-top: 4px;">
                                        Otomatis mengikuti tempat kerja Anda dan diteruskan ke Supervisor unit yang sama.
                                    </div>
                                @else
                                    <select name="branch_cabang" id="branch_cabang" class="search-input" required style="width: 100%; background: #fff; padding-left: 12px;">
                                        <option value="">Pilih Unit / Kantor Cabang</option>
                                        @foreach ($workUnitGroups as $region => $units)
                                            <optgroup label="{{ $region }}">
                                                @foreach ($units as $unit)
                                                    <option value="{{ $unit }}" {{ old('branch_cabang') == $unit ? 'selected' : '' }}>{{ $unit }}</option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>
                                @endif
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

                        <div class="form-group">
                            <label for="jenis_pinjaman" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Jenis Pinjaman <span style="color: var(--danger);">*</span></label>
                            <select name="jenis_pinjaman" id="jenis_pinjaman" class="search-input" required style="width: 100%; background: #fff; padding-left: 12px;">
                                <option value="">Pilih Jenis Pinjaman</option>
                                <option value="KUR Mikro" {{ old('jenis_pinjaman') == 'KUR Mikro' ? 'selected' : '' }}>KUR Mikro</option>
                                <option value="Kupedes" {{ old('jenis_pinjaman') == 'Kupedes' ? 'selected' : '' }}>Kupedes</option>
                                <option value="Kupra" {{ old('jenis_pinjaman') == 'Kupra' ? 'selected' : '' }}>Kupra</option>
                            </select>
                        </div>

                        <!-- Sektor Bisnis & Wilayah Kerja (Ketik) -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label for="sektor_bisnis" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Sektor Bisnis</label>
                                <input type="text" name="sektor_bisnis" id="sektor_bisnis" class="search-input" placeholder="Ketik sektor bisnis (e.g. Perdagangan)..." value="{{ old('sektor_bisnis') }}" style="width: 100%; background: #fff;">
                            </div>
                            <div class="form-group">
                                <label for="lokasi_wilayah" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Wilayah Kerja</label>
                                <input type="text" name="lokasi_wilayah" id="lokasi_wilayah" class="search-input" placeholder="Ketik wilayah kerja (e.g. Subang)..." value="{{ old('lokasi_wilayah', $userUnit) }}" style="width: 100%; background: #fff;">
                            </div>
                        </div>

                        <!-- Total Plafon Kredit dengan Format Rp -->
                        <div class="form-group">
                            <label for="total_plafon" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Total Plafon Kredit (Rp)</label>
                            <input type="text" name="total_plafon" id="total_plafon" class="search-input" placeholder="e.g. 750000000" value="{{ old('total_plafon') }}" style="width: 100%; background: #fff;">
                            <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;">
                                Format Nominal: <span id="plafon-formatted-preview" style="font-weight: 600; color: var(--primary);">Rp 0</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Panel 2: Data Agunan & Foto -->
                <div class="card-panel">
                    <div class="panel-header">
                        <h3><i data-lucide="shield" style="color: var(--primary);"></i> Spesifikasi Agunan & Lampiran</h3>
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

                        <!-- Foto Penerimaan Agunan -->
                        <div class="form-group">
                            <label for="foto_penerimaan_agunan" class="form-label" style="font-weight: 700; display: block; margin-bottom: 6px; color: #0F172A;">
                                Foto Penerimaan Agunan <span style="color: var(--danger);">*</span>
                            </label>
                            <input 
                                type="file" 
                                name="foto_penerimaan_agunan" 
                                id="foto_penerimaan_agunan" 
                                class="search-input" 
                                accept="image/*" 
                                required
                                style="width: 100%; background: #fff; padding: 8px; border: 1.5px solid #CBD5E1;"
                                onchange="previewAgunanPhoto(this)"
                            >
                            <div id="agunan-photo-preview-wrap" style="display: none; margin-top: 10px; padding: 12px; background: #F8FAFC; border: 1.5px dashed #00529C; border-radius: 8px; text-align: center;">
                                <img id="agunan-photo-preview-img" src="" alt="Pratinjau Foto Agunan" style="max-height: 180px; max-width: 100%; object-fit: contain; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                <div style="font-size: 0.78rem; color: #00529C; font-weight: 700; margin-top: 6px;">
                                    Foto Penerimaan Agunan Terpilih (Akan diverifikasi oleh Supervisor)
                                </div>
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div class="form-group">
                            <label for="keterangan" class="form-label" style="font-weight: 600; display: block; margin-bottom: 6px;">Keterangan / Catatan Fisik</label>
                            <textarea name="keterangan" id="keterangan" class="search-input" rows="3" placeholder="Tambahkan rincian letak spesifik atau kondisi berkas jika ada..." style="width: 100%; background: #fff; height: auto; padding: 12px;">{{ old('keterangan') }}</textarea>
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
                                        <option value="Ruang 1 (Aktif)">Ruang 1 (Aktif)</option>
                                        <option value="Ruang 2 (DH)">Ruang 2 (DH)</option>
                                    </select>
                                </div>
                                <div>
                                    <label style="font-size: 0.75rem; font-weight: 600; color: var(--text-muted);">Lemari</label>
                                    <select id="letak_lemari" class="search-input" style="width: 100%; font-size: 0.85rem; padding: 8px; background: #fff;">
                                        <option value="">Pilih</option>
                                        @foreach(range('A', 'Z') as $char)
                                            <option value="{{ $char }}">Lemari {{ $char }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <div>
                                    <label style="font-size: 0.75rem; font-weight: 600; color: var(--text-muted);">Rak</label>
                                    <select id="letak_rak" class="search-input" style="width: 100%; font-size: 0.85rem; padding: 8px; background: #fff;">
                                        <option value="">Pilih</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                    </select>
                                </div>
                                <div>
                                    <label style="font-size: 0.75rem; font-weight: 600; color: var(--text-muted);">Baris</label>
                                    <select id="letak_baris" class="search-input" style="width: 100%; font-size: 0.85rem; padding: 8px; background: #fff;">
                                        <option value="">Pilih Ruang Dahulu</option>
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
                                        <option value="Ruang 1 (Aktif)" {{ old('ruang') == 'Ruang 1 (Aktif)' ? 'selected' : '' }}>Ruang 1 (Aktif)</option>
                                        <option value="Ruang 2 (DH)" {{ old('ruang') == 'Ruang 2 (DH)' ? 'selected' : '' }}>Ruang 2 (DH)</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="lemari" style="font-size: 0.75rem; font-weight: 600; color: var(--primary-dark);">Lemari <span style="color: var(--danger);">*</span></label>
                                    <select name="lemari" id="kode_lemari" class="search-input" required style="width: 100%; font-size: 0.85rem; padding: 8px; background: #fff;">
                                        <option value="">Pilih</option>
                                        @foreach(range('A', 'Z') as $char)
                                            <option value="{{ $char }}" {{ old('lemari') == $char ? 'selected' : '' }}>Lemari {{ $char }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <div>
                                    <label for="rak" style="font-size: 0.75rem; font-weight: 600; color: var(--primary-dark);">Rak <span style="color: var(--danger);">*</span></label>
                                    <select name="rak" id="kode_rak" class="search-input" required style="width: 100%; font-size: 0.85rem; padding: 8px; background: #fff;">
                                        <option value="">Pilih</option>
                                        <option value="1" {{ old('rak') == '1' ? 'selected' : '' }}>1</option>
                                        <option value="2" {{ old('rak') == '2' ? 'selected' : '' }}>2</option>
                                        <option value="3" {{ old('rak') == '3' ? 'selected' : '' }}>3</option>
                                        <option value="4" {{ old('rak') == '4' ? 'selected' : '' }}>4</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="baris" style="font-size: 0.75rem; font-weight: 600; color: var(--primary-dark);">Baris <span style="color: var(--danger);">*</span></label>
                                    <select name="baris" id="kode_baris" class="search-input" required style="width: 100%; font-size: 0.85rem; padding: 8px; background: #fff;">
                                        <option value="">Pilih Ruang Dahulu</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Panel 4: Alur Penyerahan & Status Fisik -->
                <div class="card-panel">
                    <div class="panel-header" style="background: #F1F5F9;">
                        <h3 style="color: #334155; font-size: 0.95rem;"><i data-lucide="shield-check" style="color: var(--primary);"></i> Alur Verifikasi Dokumen</h3>
                    </div>
                    <div class="panel-body" style="display: flex; flex-direction: column; gap: 16px;">
                        
                        <!-- Flow Notice -->
                        <div style="background: #F0FDF4; border: 1px solid #BBF7D0; padding: 12px; border-radius: 8px;">
                            <div style="font-size: 0.82rem; font-weight: 700; color: #166534; display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
                                <i data-lucide="info" style="width: 14px; height: 14px;"></i> Prosedur Penyerahan CS:
                            </div>
                            <p style="font-size: 0.78rem; color: #15803D; margin: 0; line-height: 1.4;">
                                Setelah CS klik <strong>"Serahkan Dokumen ke Supervisor"</strong>, data nasabah dan foto agunan akan langsung masuk ke antrean Supervisor untuk diperiksa.
                            </p>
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

                <!-- Submit Button Area (Controlled by Confirmation State) -->
                <div>
                    <button 
                        type="submit" 
                        id="btn-submit-dokumen" 
                        class="btn btn-primary" 
                        style="padding: 14px; width: 100%; display: flex; justify-content: center; align-items: center; gap: 10px; font-weight: 700; font-size: 1.05rem; border-radius: var(--radius-md); box-shadow: var(--shadow-md); opacity: 0.5; cursor: not-allowed; transition: all 0.25s;"
                        disabled
                    >
                        <i data-lucide="send"></i> Serahkan Dokumen ke Supervisor
                    </button>
                    <div id="submit-lock-notice" style="margin-top: 8px; font-size: 0.8rem; color: #DC2626; text-align: center; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 6px;">
                        <i data-lucide="lock" style="width: 14px; height: 14px;"></i> Konfirmasi NO SPH & Tanggal terlebih dahulu agar tombol aktif
                    </div>
                </div>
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
    // Preview Photo Function
    function previewAgunanPhoto(input) {
        const wrap = document.getElementById('agunan-photo-preview-wrap');
        const img = document.getElementById('agunan-photo-preview-img');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                wrap.style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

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
        // Dynamic Plafon Preview Formatting
        const plafonInput = document.getElementById('total_plafon');
        const plafonPreview = document.getElementById('plafon-formatted-preview');

        function updatePlafonPreview() {
            if (!plafonInput || !plafonPreview) return;
            let val = plafonInput.value.replace(/[^0-9]/g, '');
            if (val) {
                let formatted = Number(val).toLocaleString('id-ID');
                plafonPreview.textContent = 'Rp ' + formatted;
            } else {
                plafonPreview.textContent = 'Rp 0';
            }
        }

        if (plafonInput) {
            plafonInput.addEventListener('input', updatePlafonPreview);
            updatePlafonPreview();
        }

        // Dropdown synchronization logic & Dynamic Baris
        const lRuang = document.getElementById('letak_ruang');
        const lLemari = document.getElementById('letak_lemari');
        const lRak = document.getElementById('letak_rak');
        const lBaris = document.getElementById('letak_baris');

        const kRuang = document.getElementById('kode_ruang');
        const kLemari = document.getElementById('kode_lemari');
        const kRak = document.getElementById('kode_rak');
        const kBaris = document.getElementById('kode_baris');

        const oldBarisVal = "{{ old('baris') }}";

        function updateBarisOptions(ruangVal, targetSelect, preservedVal) {
            const currentVal = preservedVal !== undefined ? preservedVal : targetSelect.value;
            targetSelect.innerHTML = '';
            
            if (!ruangVal) {
                const defaultOpt = document.createElement('option');
                defaultOpt.value = '';
                defaultOpt.textContent = 'Pilih Ruang Dahulu';
                targetSelect.appendChild(defaultOpt);
                return;
            }

            const defaultOpt = document.createElement('option');
            defaultOpt.value = '';
            defaultOpt.textContent = 'Pilih Baris';
            targetSelect.appendChild(defaultOpt);

            let max = 0;
            if (ruangVal.includes('1') || ruangVal.toLowerCase().includes('aktif')) {
                max = 45;
            } else if (ruangVal.includes('2') || ruangVal.toLowerCase().includes('dh')) {
                max = 90;
            }

            for (let i = 1; i <= max; i++) {
                const optVal = 'Baris ' + i;
                const option = document.createElement('option');
                option.value = optVal;
                option.textContent = optVal;
                if (currentVal === optVal || currentVal === String(i)) {
                    option.selected = true;
                }
                targetSelect.appendChild(option);
            }
        }

        function handleRuangChange(ruangVal, isFromLetak) {
            if (isFromLetak) {
                kRuang.value = ruangVal;
            } else {
                lRuang.value = ruangVal;
            }
            updateBarisOptions(ruangVal, lBaris);
            updateBarisOptions(ruangVal, kBaris);
        }

        // Event Listeners for Ruang
        lRuang.addEventListener('change', function() {
            handleRuangChange(this.value, true);
        });
        kRuang.addEventListener('change', function() {
            handleRuangChange(this.value, false);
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

        // ========================================================
        // SPH & Tanggal Validation & Confirmation Flow (CS Feature)
        // ========================================================
        const inputSph = document.getElementById('no_sph');
        const inputPencairan = document.getElementById('tanggal_pencairan');
        const inputJatuhTempo = document.getElementById('tanggal_jatuh_tempo');
        const validationBox = document.getElementById('date-validation-box');
        const validationMsg = document.getElementById('date-validation-message');
        const btnKonfirmasi = document.getElementById('btn-konfirmasi-sph-tanggal');
        const statusText = document.getElementById('status-text');
        const statusIndicator = document.getElementById('confirmation-status-indicator');
        const btnSubmitDokumen = document.getElementById('btn-submit-dokumen');
        const submitLockNotice = document.getElementById('submit-lock-notice');
        const createForm = document.getElementById('create-file-form');

        let isSphAndDatesConfirmed = false;

        function resetConfirmation() {
            isSphAndDatesConfirmed = false;
            btnSubmitDokumen.disabled = true;
            btnSubmitDokumen.style.opacity = '0.5';
            btnSubmitDokumen.style.cursor = 'not-allowed';
            if (submitLockNotice) {
                submitLockNotice.style.display = 'flex';
                submitLockNotice.innerHTML = '<i data-lucide="lock" style="width: 14px; height: 14px;"></i> Konfirmasi NO SPH & Tanggal terlebih dahulu agar tombol aktif';
            }
            statusText.textContent = 'Status: Belum Dikonfirmasi';
            statusIndicator.style.color = '#64748B';
            btnKonfirmasi.className = 'btn btn-secondary';
            btnKonfirmasi.disabled = true;
            if (window.lucide) lucide.createIcons();
        }

        function validateSphAndDates() {
            resetConfirmation();

            const sphVal = inputSph.value.trim();
            const pencairanVal = inputPencairan.value;
            const jatuhTempoVal = inputJatuhTempo.value;

            if (!pencairanVal && !jatuhTempoVal && !sphVal) {
                validationBox.style.background = '#FFFBEB';
                validationBox.style.borderColor = '#FDE68A';
                validationBox.style.color = '#92400E';
                validationMsg.innerHTML = 'Masukkan <strong>NO SPH</strong>, <strong>TANGGAL Pencairan</strong>, dan <strong>TANGGAL Jatuh Tempo</strong>. Tanggal jatuh tempo harus melebihi tanggal pencairan sebelum dapat dikonfirmasi.';
                return;
            }

            if (pencairanVal && jatuhTempoVal) {
                const datePencairan = new Date(pencairanVal);
                const dateJatuhTempo = new Date(jatuhTempoVal);

                // ATURAN UTAMA: Tanggal jatuh tempo TIDAK BISA dikonfirmasi jika <= tanggal pencairan!
                if (dateJatuhTempo <= datePencairan) {
                    validationBox.style.background = '#FEF2F2';
                    validationBox.style.borderColor = '#FCA5A5';
                    validationBox.style.color = '#991B1B';
                    validationMsg.innerHTML = '<strong>❌ TIDAK DAPAT DIKONFIRMASI:</strong> Tanggal Jatuh Tempo (<strong>' + jatuhTempoVal + '</strong>) tidak boleh kurang dari atau sama dengan Tanggal Pencairan (<strong>' + pencairanVal + '</strong>)! <u>Tanggal Jatuh Tempo harus melebihi Tanggal Pencairan</u>.';
                    btnKonfirmasi.disabled = true;
                    return;
                }

                // If dates are valid, check SPH
                if (!sphVal) {
                    validationBox.style.background = '#EFF6FF';
                    validationBox.style.borderColor = '#BFDBFE';
                    validationBox.style.color = '#1E40AF';
                    validationMsg.innerHTML = '<strong>⚠️ Perhatian:</strong> Tanggal jatuh tempo valid (melebihi tanggal pencairan). Silakan isi <strong>NO SPH</strong> untuk dapat melakukan konfirmasi.';
                    btnKonfirmasi.disabled = true;
                    return;
                }

                // Both dates valid and SPH filled -> Ready to confirm!
                validationBox.style.background = '#ECFDF5';
                validationBox.style.borderColor = '#A7F3D0';
                validationBox.style.color = '#065F46';
                validationMsg.innerHTML = '<strong>✅ Valid:</strong> Tanggal Jatuh Tempo (<strong>' + jatuhTempoVal + '</strong>) melebihi Tanggal Pencairan (<strong>' + pencairanVal + '</strong>) dan No SPH terisi. <strong>Klik tombol "Konfirmasi SPH & Tanggal"</strong> untuk membuka penyerahan dokumen ke Supervisor.';
                btnKonfirmasi.disabled = false;
                btnKonfirmasi.className = 'btn btn-primary';
                btnKonfirmasi.style.background = '#10B981';
                btnKonfirmasi.style.borderColor = '#059669';
            } else {
                validationBox.style.background = '#FFFBEB';
                validationBox.style.borderColor = '#FDE68A';
                validationBox.style.color = '#92400E';
                validationMsg.innerHTML = 'Harap lengkapi kedua tanggal: <strong>Tanggal Pencairan</strong> dan <strong>Tanggal Jatuh Tempo</strong>.';
                btnKonfirmasi.disabled = true;
            }
        }

        // Event listener on inputs
        if (inputSph) inputSph.addEventListener('input', validateSphAndDates);
        if (inputPencairan) inputPencairan.addEventListener('change', validateSphAndDates);
        if (inputJatuhTempo) inputJatuhTempo.addEventListener('change', validateSphAndDates);

        // Click on Konfirmasi SPH & Tanggal
        if (btnKonfirmasi) {
            btnKonfirmasi.addEventListener('click', function() {
                const pencairanVal = inputPencairan.value;
                const jatuhTempoVal = inputJatuhTempo.value;
                const sphVal = inputSph.value.trim();

                if (!sphVal || !pencairanVal || !jatuhTempoVal) {
                    alert('Harap lengkapi NO SPH, Tanggal Pencairan, dan Tanggal Jatuh Tempo terlebih dahulu!');
                    return;
                }

                const datePencairan = new Date(pencairanVal);
                const dateJatuhTempo = new Date(jatuhTempoVal);

                if (dateJatuhTempo <= datePencairan) {
                    alert('Tanggal Jatuh Tempo tidak bisa dikonfirmasi jika kurang dari atau sama dengan Tanggal Pencairan! Harus melebihi tanggal pencairan.');
                    return;
                }

                // Success confirmation
                isSphAndDatesConfirmed = true;
                statusText.innerHTML = '<span style="color: #10B981;">✅ Terkonfirmasi: SPH & Tanggal Valid</span>';
                statusIndicator.style.color = '#10B981';
                
                validationBox.style.background = '#ECFDF5';
                validationBox.style.borderColor = '#10B981';
                validationBox.style.color = '#065F46';
                validationMsg.innerHTML = '<strong>✅ TERKONFIRMASI:</strong> Data SPH (' + sphVal + ') dan Periode Kredit telah dikonfirmasi. Tombol <strong>"Serahkan Dokumen ke Supervisor"</strong> sekarang aktif.';

                btnKonfirmasi.innerHTML = '<i data-lucide="check"></i> Terkonfirmasi';
                btnKonfirmasi.style.background = '#059669';
                btnKonfirmasi.disabled = true;

                // Unlock Submit button
                btnSubmitDokumen.disabled = false;
                btnSubmitDokumen.style.opacity = '1';
                btnSubmitDokumen.style.cursor = 'pointer';
                btnSubmitDokumen.style.background = 'linear-gradient(135deg, #00529C 0%, #002B52 100%)';
                if (submitLockNotice) {
                    submitLockNotice.style.display = 'none';
                }

                if (window.lucide) lucide.createIcons();
            });
        }

        // Prevent submit if not confirmed
        if (createForm) {
            createForm.addEventListener('submit', function(e) {
                if (!isSphAndDatesConfirmed) {
                    e.preventDefault();
                    alert('PERINGATAN: Anda belum melakukan konfirmasi NO SPH dan Tanggal! Harap pastikan Tanggal Jatuh Tempo melebihi Tanggal Pencairan lalu klik "Konfirmasi SPH & Tanggal" terlebih dahulu sebelum menyerahkan dokumen.');
                    inputSph.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return false;
                }
            });
        }

        // Run initial validation check
        validateSphAndDates();
    });
</script>
@endsection
