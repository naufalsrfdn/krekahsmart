<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Keluarga;
use App\Models\Warga;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str; // Untuk UUID
use Carbon\Carbon; // Pastikan Carbon diimpor

class KeluargaWargaDummySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID'); // Menggunakan Faker untuk data Indonesia
        $totalWargaToCreate = 400;
        $numRTs = 8;
        $wargaCreatedCount = 0;

        // Data dummy untuk pilihan
        $jenisKelaminOptions = ['Laki-laki', 'Perempuan'];
        $agamaOptions = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
        $pendidikanOptions = ['Tidak Sekolah', 'SD', 'SMP/Sederajat', 'SMA/Sederajat', 'Diploma', 'S1/Sarjana', 'S2/Magister', 'S3/Doktor'];
        $statusPerkawinanOptions = ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'];
        $pekerjaanOptions = ['PNS', 'Swasta', 'Wiraswasta', 'Petani', 'Buruh', 'Pelajar/Mahasiswa', 'Ibu Rumah Tangga', 'Tidak Bekerja'];
        $statusHubunganKeluargaOptions = ['Kepala Keluarga', 'Istri', 'Anak']; // <-- Hanya opsi ini

        // Loop untuk setiap RT
        for ($rtNum = 1; $rtNum <= $numRTs; $rtNum++) {
            $rt = str_pad($rtNum, 3, '0', STR_PAD_LEFT); // Format RT menjadi 001, 002, dst.
            // HAPUS INI: $rw = '001'; // Asumsi RW tetap 001

            // Perkiraan jumlah keluarga per RT untuk mencapai 400 warga
            $estimatedFamiliesPerRT = ceil($totalWargaToCreate / $numRTs / 2.5);

            for ($i = 0; $i < $estimatedFamiliesPerRT; $i++) {
                if ($wargaCreatedCount >= $totalWargaToCreate) {
                    break;
                }

                // Buat data Keluarga
                $no_kk = $faker->unique()->numerify('################'); // 16 digit No. KK
                $nama_kepala_keluarga = $faker->name($faker->randomElement(['male', 'female']));
                $alamat = 'Jl. ' . $faker->streetName() . ' No. ' . $faker->buildingNumber();
                $no_telepon_wa = '08' . $faker->numerify('##########');

                $keluarga = Keluarga::create([
                    'no_kk' => $no_kk,
                    'nama_kepala_keluarga' => $nama_kepala_keluarga,
                    'alamat' => $alamat,
                    'rt' => $rt,
                    'no_telepon_wa' => $no_telepon_wa,
                ]);

                // Buat akun User untuk Keluarga ini
                User::create([
                    'name' => $nama_kepala_keluarga,
                    'no_kk' => $no_kk,
                    'password' => Hash::make($no_kk),
                    'role' => 'user',
                ]);

                // Buat Kepala Keluarga sebagai Warga pertama
                $warga = Warga::create([
                    'keluarga_id' => $keluarga->id,
                    'nik' => $faker->unique()->numerify('################'),
                    'nama' => $nama_kepala_keluarga,
                    'tempat_lahir' => $faker->city(),
                    'tanggal_lahir' => $faker->dateTimeBetween('-60 years', '-3 years')->format('Y-m-d'),
                    'jenis_kelamin' => $faker->randomElement($jenisKelaminOptions),
                    'nama_ayah' => $faker->name('male'),
                    'nama_ibu' => $faker->name('female'),
                    'pendidikan' => $faker->randomElement($pendidikanOptions),
                    'agama' => $faker->randomElement($agamaOptions),
                    'status_perkawinan' => 'Kawin',
                    'pekerjaan' => $faker->randomElement($pekerjaanOptions),
                    'status_hubungan_keluarga' => 'Kepala Keluarga', // <-- Set untuk Kepala Keluarga
                ]);
                $wargaCreatedCount++;

                // Buat anggota keluarga lainnya (random 0-3 anggota tambahan)
                $numAdditionalMembers = $faker->numberBetween(0, 3);
                for ($j = 0; $j < $numAdditionalMembers; $j++) {
                    if ($wargaCreatedCount >= $totalWargaToCreate) {
                        break 2;
                    }

                    // Pilih status hubungan hanya dari 'Istri' atau 'Anak' untuk anggota tambahan
                    $statusHubungan = $faker->randomElement(['Istri', 'Anak']);

                    // Penyesuaian gender dan tanggal lahir berdasarkan status hubungan
                    $gender = ($statusHubungan == 'Istri') ? 'Perempuan' : $faker->randomElement($jenisKelaminOptions);
                    $birthDate = ($statusHubungan == 'Anak') ? $faker->dateTimeBetween('-18 years', 'now')->format('Y-m-d') : $faker->dateTimeBetween('-50 years', '-20 years')->format('Y-m-d');
                    $statusKawin = ($statusHubungan == 'Anak' && Carbon::parse($birthDate)->age < 18) ? 'Belum Kawin' : ($statusHubungan == 'Istri' ? 'Kawin' : $faker->randomElement($statusPerkawinanOptions));

                    Warga::create([
                        'keluarga_id' => $keluarga->id,
                        'nik' => $faker->unique()->numerify('################'),
                        'nama' => $faker->name($gender == 'Laki-laki' ? 'male' : 'female'),
                        'tempat_lahir' => $faker->city(),
                        'tanggal_lahir' => $birthDate,
                        'jenis_kelamin' => $gender,
                        'nama_ayah' => ($statusHubungan == 'Anak') ? $nama_kepala_keluarga : $faker->name('male'),
                        'nama_ibu' => ($statusHubungan == 'Anak') ? $faker->name('female') : $faker->name('female'),
                        'pendidikan' => $faker->randomElement($pendidikanOptions),
                        'agama' => $faker->randomElement($agamaOptions),
                        'status_perkawinan' => $statusKawin,
                        'pekerjaan' => $faker->randomElement($pekerjaanOptions),
                        'status_hubungan_keluarga' => $statusHubungan, // <-- Set untuk anggota lain
                    ]);
                    $wargaCreatedCount++;
                }
            }
        }

        $this->command->info("Total {$wargaCreatedCount} warga dan keluarga terkait berhasil dibuat.");
    }
}