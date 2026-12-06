<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Debtor;
use App\Models\Collateral;
use App\Models\FileEntry;
use App\Models\ActivityLog;
use App\Models\Setting;
use App\Support\WorkUnits;
use Illuminate\Support\Facades\Hash;

class BrimenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Admin User
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Utama',
                'email' => 'admin@brimen.co.id',
                'role' => 'SUPER ADMINISTRATOR',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Seed Default Settings
        Setting::set('app_name', 'BRIMEN Financial Management System', 'general');
        Setting::set('system_status', 'Normal', 'general');
        Setting::set('system_version', 'v2.4.0-STABLE', 'general');
        Setting::set('office_branches', json_encode(WorkUnits::all()), 'general');

        // Location settings
        Setting::set('ruang_options', json_encode(['A1', 'A2', 'A3', 'A4']), 'location');
        Setting::set('lemari_options', json_encode(range('A', 'Z')), 'location');
        Setting::set('rak_options', json_encode(['R-01', 'R-02', 'R-03', 'R-04']), 'location');
        Setting::set('baris_options', json_encode(['B-01', 'B-02', 'B-03', 'B-04']), 'location');

        // 3. Seed Debtors (Data Master Debitur)
        $debtors = [
            [
                'id' => 'DB-98210',
                'nomor_rekening' => '32019928372',
                'cif' => 'CIF98210',
                'jenis_pinjaman' => 'KUR Mikro',
                'name' => 'PT. Dirgantara Sejahtera',
                'sector' => 'Sektor: Konstruksi',
                'total_plafon' => 12500000000, // Rp 12.5 Miliar
                'lokasi_wilayah' => 'Jakarta Selatan, DKI Jakarta',
                'unit_kerja' => 'BRI Kantor Cabang Jakarta Selatan',
                'status' => 'LANCAR',
            ],
            [
                'id' => 'DB-88123',
                'nomor_rekening' => '32019928373',
                'cif' => 'CIF88123',
                'jenis_pinjaman' => 'Kupedes',
                'name' => 'CV. Maju Berdikari',
                'sector' => 'Sektor: Perdagangan',
                'total_plafon' => 4200000000, // Rp 4.2 Miliar
                'lokasi_wilayah' => 'Surabaya, Jawa Timur',
                'unit_kerja' => 'BRI Kantor Cabang Surabaya',
                'status' => 'PERHATIAN',
            ],
            [
                'id' => 'DB-77541',
                'nomor_rekening' => '32019928374',
                'cif' => 'CIF77541',
                'jenis_pinjaman' => 'Kupra',
                'name' => 'Ahmad Subagyo (Individu)',
                'sector' => 'Sektor: Properti',
                'total_plafon' => 2150000000, // Rp 2.15 Miliar
                'lokasi_wilayah' => 'Bandung, Jawa Barat',
                'unit_kerja' => 'BRI Kantor Cabang Bandung Asia Afrika',
                'status' => 'LANCAR',
            ],
            [
                'id' => 'DB-66002',
                'nomor_rekening' => '32019928375',
                'cif' => 'CIF66002',
                'jenis_pinjaman' => 'KUR Mikro',
                'name' => 'Koperasi Simpan Pinjam X',
                'sector' => 'Sektor: Keuangan',
                'total_plafon' => 850000000, // Rp 850 Juta
                'lokasi_wilayah' => 'Medan, Sumatera Utara',
                'unit_kerja' => 'BRI Kantor Cabang Medan',
                'status' => 'MACET',
            ],
            [
                'id' => 'DB-55119',
                'nomor_rekening' => '32019928376',
                'cif' => 'CIF55119',
                'jenis_pinjaman' => 'Kupedes',
                'name' => 'PT. Samudera Biru',
                'sector' => 'Sektor: Perikanan',
                'total_plafon' => 8700000000, // Rp 8.7 Miliar
                'lokasi_wilayah' => 'Makassar, Sulawesi Selatan',
                'unit_kerja' => 'BRI Kantor Cabang Makassar',
                'status' => 'LANCAR',
            ]
        ];

        foreach ($debtors as $d) {
            Debtor::updateOrCreate(['id' => $d['id']], $d);
        }

        // 4. Seed Collaterals (Laporan Agunan)
        $collaterals = [
            [
                'id' => 'AGN-2023-0801',
                'debtor_id' => 'DB-98210',
                'jenis' => 'Rumah Tinggal',
                'nilai_taksasi' => 12500000000,
                'nomor_agunan' => 'SHM No. 12345/Jakarta Selatan',
                'nama_pemilik' => 'PT. Dirgantara Sejahtera',
                'status_verifikasi' => 'Diverifikasi',
                'tanggal_audit' => '2024-05-12',
            ],
            [
                'id' => 'AGN-2023-0802',
                'debtor_id' => 'DB-88123',
                'jenis' => 'Toyota Alphard',
                'nilai_taksasi' => 850000000,
                'nomor_agunan' => 'B 1234 ABC - BPKB No. 9821-C',
                'nama_pemilik' => 'CV. Maju Berdikari',
                'status_verifikasi' => 'Menunggu',
                'tanggal_audit' => '2024-05-14',
            ],
            [
                'id' => 'AGN-2023-0805',
                'debtor_id' => 'DB-77541',
                'jenis' => 'Emas Antam 100g',
                'nilai_taksasi' => 112500000,
                'nomor_agunan' => 'CERT-ANTAM-9999-XYZ',
                'nama_pemilik' => 'Ahmad Subagyo',
                'status_verifikasi' => 'Diverifikasi',
                'tanggal_audit' => '2024-05-15',
            ],
            [
                'id' => 'AGN-2023-0890',
                'debtor_id' => 'DB-66002',
                'jenis' => 'Ruko Sudirman',
                'nilai_taksasi' => 4500000000,
                'nomor_agunan' => 'SHGB No. 87654/Medan',
                'nama_pemilik' => 'Koperasi Simpan Pinjam X',
                'status_verifikasi' => 'Audit Ulang',
                'tanggal_audit' => '2024-05-16',
            ],
            [
                'id' => 'AGN-2023-0900',
                'debtor_id' => 'DB-55119',
                'jenis' => 'Kapal Tangkap 30 GT',
                'nilai_taksasi' => 8700000000,
                'nomor_agunan' => 'PAS-BESAR-88123-MKS',
                'nama_pemilik' => 'PT. Samudera Biru',
                'status_verifikasi' => 'Diverifikasi',
                'tanggal_audit' => '2024-05-18',
            ]
        ];

        foreach ($collaterals as $c) {
            Collateral::updateOrCreate(['id' => $c['id']], $c);
        }

        // 5. Seed Files / Berkas (Dashboard & Detail Berkas)
        $files = [
            [
                'id' => 'DR-09221',
                'debtor_id' => 'DB-98210',
                'collateral_id' => 'AGN-2023-0801',
                'tipe_produk' => 'KUR Mikro',
                'nomor_rekening' => '32019928372',
                'cif' => 'CIF98210',
                'periode_pelaporan' => '2023-10',
                'branch_cabang' => 'BRI Kantor Cabang Jakarta Selatan',
                'unit_kerja' => 'BRI Kantor Cabang Jakarta Selatan',
                'ruang' => 'A1',
                'lemari' => 'A',
                'rak' => 'R-01',
                'baris' => 'B-01',
                'keterangan_tambahan' => 'Berkas lengkap dan jaminan terverifikasi sesuai akta.',
                'is_verified' => true,
                'has_physical_file' => true,
                'tanggal_masuk' => '2023-10-12',
            ],
            [
                'id' => 'DR-09222',
                'debtor_id' => 'DB-88123',
                'collateral_id' => 'AGN-2023-0802',
                'tipe_produk' => 'Kupedes',
                'nomor_rekening' => '32019928373',
                'cif' => 'CIF88123',
                'periode_pelaporan' => '2023-10',
                'branch_cabang' => 'BRI Kantor Cabang Surabaya',
                'unit_kerja' => 'BRI Kantor Cabang Surabaya',
                'ruang' => 'A1',
                'lemari' => 'B',
                'rak' => 'R-02',
                'baris' => 'B-02',
                'keterangan_tambahan' => 'Sertifikat jaminan BPKB masih dalam verifikasi blokir di Korlantas.',
                'is_verified' => false,
                'has_physical_file' => true,
                'tanggal_masuk' => '2023-10-12',
            ],
            [
                'id' => 'DR-09223',
                'debtor_id' => 'DB-77541',
                'collateral_id' => 'AGN-2023-0805',
                'tipe_produk' => 'Kupra',
                'nomor_rekening' => '32019928374',
                'cif' => 'CIF77541',
                'periode_pelaporan' => '2023-10',
                'branch_cabang' => 'BRI Kantor Cabang Bandung Asia Afrika',
                'unit_kerja' => 'BRI Kantor Cabang Bandung Asia Afrika',
                'ruang' => 'A2',
                'lemari' => 'C',
                'rak' => 'R-01',
                'baris' => 'B-01',
                'keterangan_tambahan' => 'Fisik sertifikat emas disimpan di Safe Deposit Box (SDB).',
                'is_verified' => false,
                'has_physical_file' => false,
                'tanggal_masuk' => '2023-10-11',
            ],
            [
                'id' => 'DR-09224',
                'debtor_id' => 'DB-66002',
                'collateral_id' => 'AGN-2023-0890',
                'tipe_produk' => 'KUR Mikro',
                'nomor_rekening' => '32019928375',
                'cif' => 'CIF66002',
                'periode_pelaporan' => '2023-10',
                'branch_cabang' => 'BRI Kantor Cabang Medan',
                'unit_kerja' => 'BRI Kantor Cabang Medan',
                'ruang' => 'A3',
                'lemari' => 'D',
                'rak' => 'R-03',
                'baris' => 'B-03',
                'keterangan_tambahan' => 'Kondisi bangunan ruko perlu ditinjau ulang karena sengketa batas lahan.',
                'is_verified' => true,
                'has_physical_file' => true,
                'tanggal_masuk' => '2023-10-10',
            ],
            [
                'id' => 'DR-09225',
                'debtor_id' => 'DB-55119',
                'collateral_id' => 'AGN-2023-0900',
                'tipe_produk' => 'Kupedes',
                'nomor_rekening' => '32019928376',
                'cif' => 'CIF55119',
                'periode_pelaporan' => '2023-10',
                'branch_cabang' => 'BRI Kantor Cabang Makassar',
                'unit_kerja' => 'BRI Kantor Cabang Makassar',
                'ruang' => 'A4',
                'lemari' => 'E',
                'rak' => 'R-04',
                'baris' => 'B-04',
                'keterangan_tambahan' => 'Dokumen jaminan kapal lengkap dengan Grosse Akta Pendaftaran Kapal.',
                'is_verified' => true,
                'has_physical_file' => true,
                'tanggal_masuk' => '2023-10-10',
            ]
        ];

        foreach ($files as $f) {
            FileEntry::updateOrCreate(['id' => $f['id']], $f);
        }

        // 6. Seed Activity Logs
        $logs = [
            'Update Berkas #DR-09221 - PT. Dirgantara Sejahtera - Dokumen Lengkap',
            'Debitur Baru Terdaftar - CV. Maju Berdikari - Kupedes',
            'Download Laporan Bulanan - Exported by Admin',
            'Status Flag: Urgent Koperasi Simpan Pinjam X - Kelengkapan',
            'Sistem Berhasil Diinisialisasi - Database SQLite terhubung'
        ];

        foreach ($logs as $log) {
            ActivityLog::create(['description' => $log]);
        }
    }
}
