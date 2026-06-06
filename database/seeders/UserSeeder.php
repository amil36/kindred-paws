<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@kindredpaws.id'],
            [
                'name'     => 'Admin Kindred Paws',
                'password' => Hash::make('password'),
                'role'     => 'admin',
                'phone'    => '081234567890',
            ]
        );

        // Demo user
        User::firstOrCreate(
            ['email' => 'user@kindredpaws.id'],
            [
                'name'     => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role'     => 'user',
                'phone'    => '082345678901',
                'address'  => 'Jl. Merpati No. 12, Semarang',
            ]
        );
    }
}
