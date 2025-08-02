<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Keluarga;
use App\Models\User; // Pastikan User model diimpor

class KeluargaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan ada user untuk dihubungkan
        $userAdmin = User::where('role', 'admin')->first();
        $userBiasa = User::firstOrCreate(
            ['no_kk' => '1111111111111111'],
            ['name' => 'User Biasa 1', 'password' => \Hash::make('password'), 'role' => 'user']
        );

        Keluarga::firstOrCreate(
            ['no_kk' => '3402060812030001'], // No. KK Keluarga contoh
            [
                'nama_kepala_keluarga' => 'Bapak Ujang',
                'alamat' => 'Jl. Krekah No. 1',
                'rt' => '001',
                'no_telepon_wa' => '081234567890',
                'user_id' => $userBiasa->id, // Hubungkan dengan user biasa
            ]
        );

        Keluarga::firstOrCreate(
            ['no_kk' => '3402060812030002'],
            [
                'nama_kepala_keluarga' => 'Ibu Siti',
                'alamat' => 'Jl. Krekah No. 2',
                'rt' => '001',
                'no_telepon_wa' => '081234567891',
                'user_id' => null, // Keluarga tanpa pemilik user (untuk contoh)
            ]
        );
        Keluarga::firstOrCreate(
            ['no_kk' => '3402060812030003'],
            [
                'nama_kepala_keluarga' => 'Bapak Budi',
                'alamat' => 'Jl. Krekah No. 3',
                'rt' => '002',
                'no_telepon_wa' => '081234567892',
                'user_id' => null,
            ]
        );
         Keluarga::firstOrCreate(
            ['no_kk' => '3402060812030004'],
            [
                'nama_kepala_keluarga' => 'Ibu Ayu',
                'alamat' => 'Jl. Krekah No. 4',
                'rt' => '002',
                'no_telepon_wa' => '081234567893',
                'user_id' => null,
            ]
        );
         Keluarga::firstOrCreate(
            ['no_kk' => '3402060812030005'],
            [
                'nama_kepala_keluarga' => 'Bapak Joko',
                'alamat' => 'Jl. Krekah No. 5',
                'rt' => '003',
                'no_telepon_wa' => '081234567894',
                'user_id' => null,
            ]
        );
    }
}