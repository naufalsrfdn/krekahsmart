<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kelompok;
use App\Models\Warga;

class KelompokSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kelompokPengajian = Kelompok::firstOrCreate(
            ['nama_kelompok' => 'Kelompok Pengajian'],
            ['jenis_kelompok' => 'Agama', 'deskripsi' => 'Kelompok kajian agama Islam']
        );

        $karangTaruna = Kelompok::firstOrCreate(
            ['nama_kelompok' => 'Karang Taruna Krekah Jaya'],
            ['jenis_kelompok' => 'Sosial', 'deskripsi' => 'Organisasi pemuda-pemudi dusun']
        );

        $kelompokPKK = Kelompok::firstOrCreate(
            ['nama_kelompok' => 'Kelompok PKK Dusun Krekah'],
            ['jenis_kelompok' => 'Pemberdayaan Wanita', 'deskripsi' => 'Program Kesejahteraan Keluarga']
        );

        // Tambahkan anggota ke kelompok (contoh)
        $warga1 = Warga::where('nik', '3402060812000001')->first(); // Ujang Sujana
        $warga2 = Warga::where('nik', '3402060812000002')->first(); // Ani Lestari
        $warga3 = Warga::where('nik', '3402060812000003')->first(); // Siti Nurjanah

        if ($kelompokPengajian && $warga2) {
            $kelompokPengajian->anggota()->syncWithoutDetaching([
                $warga2->id => ['jabatan' => 'Sekretaris', 'tanggal_bergabung' => '2023-01-01']
            ]);
        }
        if ($kelompokPengajian && $warga3) {
             $kelompokPengajian->anggota()->syncWithoutDetaching([
                $warga3->id => ['jabatan' => 'Anggota', 'tanggal_bergabung' => '2023-03-10']
            ]);
        }

        if ($karangTaruna && $warga1) {
            $karangTaruna->anggota()->syncWithoutDetaching([
                $warga1->id => ['jabatan' => 'Ketua', 'tanggal_bergabung' => '2022-06-01']
            ]);
        }
    }
}