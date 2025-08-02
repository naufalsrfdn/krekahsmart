<?php

namespace App\Exports;

use App\Models\Warga;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize; // <-- Tambahkan ini
use Maatwebsite\Excel\Concerns\WithEvents;    // <-- Tambahkan ini
use Maatwebsite\Excel\Events\AfterSheet;      // <-- Tambahkan ini
use Carbon\Carbon;                            // <-- Pastikan ini ada jika menggunakan format tanggal

class WargaExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithEvents // <-- Implementasi interface
{
    public function collection()
    {
        return Warga::with('keluarga')->orderBy('keluarga_id')->get();
    }

    public function headings(): array
    {
        return [
            'RT Keluarga',
            'No. KK Keluarga',
            'Nama Kepala Keluarga',
            'NIK',
            'Nama Warga',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Nama Ayah',
            'Nama Ibu',
            'Pendidikan',
            'Agama',
            'Status Perkawinan',
            'Status Hubungan Keluarga',
            'Pekerjaan',
        ];
    }

    public function map($warga): array
    {
        return [
            $warga->keluarga->rt ?? '',
            $warga->keluarga->no_kk ?? '',
            $warga->keluarga->nama_kepala_keluarga ?? '',
            $warga->nik,
            $warga->nama,
            $warga->tempat_lahir,
            $warga->tanggal_lahir ? Carbon::parse($warga->tanggal_lahir)->format('d-m-Y') : '', // Gunakan Carbon::parse
            $warga->jenis_kelamin,
            $warga->nama_ayah ?? '',
            $warga->nama_ibu ?? '',
            $warga->pendidikan,
            $warga->agama,
            $warga->status_perkawinan,
            $warga->status_hubungan_keluarga ?? '',
            $warga->pekerjaan ?? '',
        ];
    }

    /**
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Set all columns to auto size
                for ($col = 'A'; $col <= $event->sheet->getHighestColumn(); $col++) {
                    $event->sheet->getColumnDimension($col)->setAutoSize(true);
                }
            },
        ];
    }
}