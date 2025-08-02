<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Warga;
use App\Models\Keluarga;

class WargaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $keluarga1 = Keluarga::where('no_kk', '3402060812030001')->first();
        $keluarga2 = Keluarga::where('no_kk', '3402060812030002')->first();
        $keluarga3 = Keluarga::where('no_kk', '3402060812030003')->first();

        if ($keluarga1) {
            Warga::firstOrCreate(
                ['nik' => '3402060812000001'],
                [
                    'nama' => 'Ujang Sujana',
                    'tempat_lahir' => 'Bantul',
                    'tanggal_lahir' => '1980-01-15',
                    'jenis_kelamin' => 'Laki-laki',
                    'nama_ayah' => 'Bapak Tua',
                    'nama_ibu' => 'Ibu Tua',
                    'pendidikan' => 'S1/Sarjana',
                    'agama' => 'Islam',
                    'status_perkawinan' => 'Kawin',
                    'pekerjaan' => 'Wiraswasta',
                    'keluarga_id' => $keluarga1->id,
                ]
            );
            Warga::firstOrCreate(
                ['nik' => '3402060812000002'],
                [
                    'nama' => 'Ani Lestari',
                    'tempat_lahir' => 'Bantul',
                    'tanggal_lahir' => '1982-05-20',
                    'jenis_kelamin' => 'Perempuan',
                    'nama_ayah' => 'Bapak Tua',
                    'nama_ibu' => 'Ibu Tua',
                    'pendidikan' => 'SMA/Sederajat',
                    'agama' => 'Islam',
                    'status_perkawinan' => 'Kawin',
                    'pekerjaan' => 'Ibu Rumah Tangga',
                    'keluarga_id' => $keluarga1->id,
                ]
            );
        }

        if ($keluarga2) {
            Warga::firstOrCreate(
                ['nik' => '3402060812000003'],
                [
                    'nama' => 'Siti Nurjanah',
                    'tempat_lahir' => 'Sleman',
                    'tanggal_lahir' => '1975-11-10',
                    'jenis_kelamin' => 'Perempuan',
                    'nama_ayah' => 'Bapak Jono',
                    'nama_ibu' => 'Ibu Jani',
                    'pendidikan' => 'SD',
                    'agama' => 'Islam',
                    'status_perkawinan' => 'Cerai Hidup',
                    'pekerjaan' => 'Pedagang',
                    'keluarga_id' => $keluarga2->id,
                ]
            );
        }

        if ($keluarga3) {
             Warga::firstOrCreate(
                ['nik' => '3402060812000004'],
                [
                    'nama' => 'Budi Santoso',
                    'tempat_lahir' => 'Bantul',
                    'tanggal_lahir' => '1990-03-01',
                    'jenis_kelamin' => 'Laki-laki',
                    'nama_ayah' => 'Bapak Darmo',
                    'nama_ibu' => 'Ibu Darmi',
                    'pendidikan' => 'S1/Sarjana',
                    'agama' => 'Kristen',
                    'status_perkawinan' => 'Belum Kawin',
                    'pekerjaan' => 'Karyawan Swasta',
                    'keluarga_id' => $keluarga3->id,
                ]
            );
        }
    }
}