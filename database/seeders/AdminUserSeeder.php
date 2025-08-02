<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User; // Import model User
use Illuminate\Support\Facades\Hash; // Import Hash facade

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['no_kk' => '3402060812030001'], // No. KK admin (harus unik)
            [
                'name' => 'Admin KrekahSmart',
                'password' => Hash::make('3402060812030001'), // Password untuk admin
                'role' => 'admin',
            ]
        );

        // Admin Kedua (BARU)
        User::firstOrCreate(
            ['no_kk' => '1234567890123456'], // No. KK Admin 2 (PASTIKAN UNIK!)
            [
                'name' => 'Admin KrekahSmart Kedua',
                'password' => Hash::make('password'), // Password berbeda untuk admin kedua
                'role' => 'admin',
            ]
        );
    }
}