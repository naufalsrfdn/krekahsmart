<?php

namespace App\Exports;

use App\Models\Keluarga;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize; // Untuk auto size kolom

class KeluargaExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function collection()
    {
        // UBAH 'anggota' menjadi 'warga'
        return Keluarga::with(['user', 'warga'])->get();
    }

    public function headings(): array
    {
        return [
            'No. KK',
            'Nama Kepala Keluarga',
            'Alamat',
            'RT',
            'No. Telepon WA',
            'Nama User Pemilik',
            'No. KK User Pemilik',
            'Jumlah Anggota Keluarga',
            'Created At',
            'Updated At',
        ];
    }

    public function map($keluarga): array
    {
        return [
            $keluarga->no_kk,
            $keluarga->nama_kepala_keluarga,
            $keluarga->alamat,
            $keluarga->rt,
            $keluarga->no_telepon_wa,
            $keluarga->user->name ?? '',
            $keluarga->user->no_kk ?? '',
            // UBAH 'anggota' menjadi 'warga'
            $keluarga->warga->count(), // Jumlah anggota keluarga
            $keluarga->created_at->format('Y-m-d H:i:s'),
            $keluarga->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}