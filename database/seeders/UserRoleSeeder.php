<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Customer Service (CS) - BRI Unit Karanganyar Subang
        User::updateOrCreate(
            ['username' => 'cs'],
            [
                'name' => 'Customer Service',
                'email' => 'cs@brimen.co.id',
                'role' => 'CS',
                'unit_kerja' => 'BRI Unit Karanganyar Subang',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Akun SUPERVISOR - BRI Unit Karanganyar Subang
        User::updateOrCreate(
            ['username' => 'supervisor'],
            [
                'name' => 'Supervisor Kredit',
                'email' => 'supervisor@brimen.co.id',
                'role' => 'SUPERVISOR',
                'unit_kerja' => 'BRI Unit Karanganyar Subang',
                'password' => Hash::make('password'),
            ]
        );
    }
}
