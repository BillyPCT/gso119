<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ===== ADMIN =====
        User::updateOrCreate(
            ['email' => 'admin@gogreen.test'],
            [
                'name'     => 'Admin GoGreen',
                'password' => Hash::make(env('SEED_ADMIN_PASSWORD', 'admin12345')),
                'role'     => 'admin',
            ]
        );

        // ===== PEMBELI =====
        User::updateOrCreate(
            ['email' => 'pembeli@gogreen.test'],
            [
                'name'     => 'Pembeli GoGreen',
                'password' => Hash::make('pembeli12345'),
                'role'     => 'buyer',
            ]
        );
    }
}