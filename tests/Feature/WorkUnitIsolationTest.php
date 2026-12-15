<?php

namespace Tests\Feature;

use App\Models\Debtor;
use App\Models\User;
use App\Support\WorkUnits;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkUnitIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_requires_valid_work_unit_and_shows_west_java_and_outside_options(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Jawa Barat');
        $response->assertSee('Luar Jawa Barat');
        $response->assertSee('BRI Unit Karanganyar Subang');
        $response->assertSee('BRI Unit Kota Subang');
        $response->assertSee('BRI Kantor Cabang Surabaya');

        $invalid = $this->post('/register', [
            'name' => 'Test CS',
            'username' => 'test_cs_invalid',
            'email' => 'invalid@bri.co.id',
            'role' => 'CS',
            'unit_kerja' => 'Unit Fiktif',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $invalid->assertSessionHasErrors('unit_kerja');

        $valid = $this->post('/register', [
            'name' => 'CS Karanganyar',
            'username' => 'cs_karanganyar',
            'email' => 'cs.karanganyar@bri.co.id',
            'role' => 'CS',
            'unit_kerja' => 'BRI Unit Karanganyar Subang',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $valid->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'username' => 'cs_karanganyar',
            'role' => 'CS',
            'unit_kerja' => 'BRI Unit Karanganyar Subang',
        ]);
    }

    public function test_cs_and_supervisor_data_is_isolated_per_work_unit(): void
    {
        $csKaranganyar = User::factory()->create([
            'username' => 'cs_ka',
            'role' => 'CS',
            'unit_kerja' => 'BRI Unit Karanganyar Subang',
        ]);
        $spvKaranganyar = User::factory()->create([
            'username' => 'spv_ka',
            'role' => 'SUPERVISOR',
            'unit_kerja' => 'BRI Unit Karanganyar Subang',
        ]);
        $csKotaSubang = User::factory()->create([
            'username' => 'cs_ks',
            'role' => 'CS',
            'unit_kerja' => 'BRI Unit Kota Subang',
        ]);
        $spvKotaSubang = User::factory()->create([
            'username' => 'spv_ks',
            'role' => 'SUPERVISOR',
            'unit_kerja' => 'BRI Unit Kota Subang',
        ]);

        // CS Karanganyar submits a debtor
        $this->actingAs($csKaranganyar)->post(route('files.store'), [
            'no_sph' => 'SPH/KRA/2026/001',
            'tanggal_pencairan' => '2026-12-01',
            'tanggal_jatuh_tempo' => '2027-12-01',
            'periode_pelaporan' => 'Desember 2026',
            'branch_cabang' => 'BRI Unit Kota Subang', // Should be ignored/overridden to CS unit
            'nomor_rekening' => '3201000111',
            'nama_debitur' => 'Debitur Karanganyar Satu',
            'cif' => 'CIFKRA01',
            'jenis_pinjaman' => 'KUR Mikro',
            'total_plafon' => '150000000',
            'jenis_agunan' => 'Rumah Tinggal',
            'nomor_agunan' => 'SHM-KRA-01',
            'nama_pemilik_agunan' => 'Debitur Karanganyar Satu',
            'ruang' => 'Ruang 1 (Aktif)',
            'lemari' => 'A',
            'rak' => '1',
            'baris' => 'Baris 1',
            'has_physical_file' => '1',
        ])->assertRedirect(route('debtors.index'));

        $debtorKaranganyar = Debtor::where('no_sph', 'SPH/KRA/2026/001')->firstOrFail();
        $this->assertSame('BRI Unit Karanganyar Subang', $debtorKaranganyar->unit_kerja);

        // CS Kota Subang submits a different debtor
        $this->actingAs($csKotaSubang)->post(route('files.store'), [
            'no_sph' => 'SPH/SUB/2026/002',
            'tanggal_pencairan' => '2026-12-02',
            'tanggal_jatuh_tempo' => '2027-12-02',
            'periode_pelaporan' => 'Desember 2026',
            'nomor_rekening' => '3202000222',
            'nama_debitur' => 'Debitur Kota Subang Dua',
            'cif' => 'CIFSUB02',
            'jenis_pinjaman' => 'Kupedes',
            'total_plafon' => '250000000',
            'jenis_agunan' => 'Ruko',
            'nomor_agunan' => 'SHM-SUB-02',
            'nama_pemilik_agunan' => 'Debitur Kota Subang Dua',
            'ruang' => 'Ruang 1 (Aktif)',
            'lemari' => 'B',
            'rak' => '2',
            'baris' => 'Baris 2',
            'has_physical_file' => '1',
        ])->assertRedirect(route('debtors.index'));

        // Supervisor Karanganyar sees ONLY Karanganyar data across Dashboard and Debtors
        $this->actingAs($spvKaranganyar)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Debitur Karanganyar Satu')
            ->assertDontSee('Debitur Kota Subang Dua')
            ->assertDontSee('Laporan Agunan')
            ->assertDontSee('data-lucide="bell"', false);

        $this->actingAs($spvKaranganyar)
            ->get(route('debtors.index'))
            ->assertOk()
            ->assertSee('Debitur Karanganyar Satu')
            ->assertDontSee('Debitur Kota Subang Dua');

        $this->actingAs($csKaranganyar)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('data-lucide="bell"', false);

        $this->actingAs($spvKaranganyar)
            ->get('/reports')
            ->assertNotFound();

        // Supervisor Kota Subang sees ONLY Kota Subang data
        $this->actingAs($spvKotaSubang)
            ->get(route('debtors.index'))
            ->assertOk()
            ->assertSee('Debitur Kota Subang Dua')
            ->assertDontSee('Debitur Karanganyar Satu');

        // Supervisor Kota Subang CANNOT approve or reject Karanganyar debtor
        $this->actingAs($spvKotaSubang)
            ->post(route('debtors.approve', $debtorKaranganyar->id))
            ->assertStatus(403);

        $this->actingAs($spvKotaSubang)
            ->post(route('debtors.reject', $debtorKaranganyar->id), ['catatan_penolakan' => 'Cross-unit'])
            ->assertStatus(403);

        // Supervisor Karanganyar CAN approve Karanganyar debtor
        $this->actingAs($spvKaranganyar)
            ->post(route('debtors.approve', $debtorKaranganyar->id))
            ->assertRedirect();

        $this->assertSame('SUDAH VERIFIKASI', $debtorKaranganyar->fresh()->status_dokumen);
        $this->assertSame($spvKaranganyar->id, $debtorKaranganyar->fresh()->verified_by);
    }

    public function test_work_units_catalog_has_both_regions(): void
    {
        $grouped = WorkUnits::grouped();
        $this->assertArrayHasKey('Jawa Barat', $grouped);
        $this->assertArrayHasKey('Luar Jawa Barat', $grouped);
        $this->assertContains('BRI Unit Karanganyar Subang', $grouped['Jawa Barat']);
        $this->assertContains('BRI Unit Kota Subang', $grouped['Jawa Barat']);
        $this->assertNotEmpty($grouped['Luar Jawa Barat']);
    }
}
