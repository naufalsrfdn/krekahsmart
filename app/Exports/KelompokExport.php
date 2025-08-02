<?php

namespace App\Exports;

use App\Models\Kelompok;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Carbon\Carbon;

class KelompokExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $rows = [];

    public function collection()
    {
        $kelompoks = Kelompok::with('anggota.keluarga')->get();

        foreach ($kelompoks as $kelompok) {
            if ($kelompok->anggota->isEmpty()) {
                $this->rows[] = [
                    $kelompok->nama_kelompok,
                    $kelompok->jenis_kelompok,
                    '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-',
                ];
            } else {
                foreach ($kelompok->anggota as $anggota) {
                    $keluarga = $anggota->keluarga;

                    $this->rows[] = [
                        $kelompok->nama_kelompok,
                        $kelompok->jenis_kelompok,
                        $keluarga->rt ?? '-',
                        $keluarga->no_kk ?? '-',
                        $anggota->nik,
                        $anggota->nama,
                        $anggota->pivot->jabatan ?? '-',
                        $anggota->tempat_lahir,
                        $anggota->tanggal_lahir ? Carbon::parse($anggota->tanggal_lahir)->format('d-m-Y') : '-',
                        $anggota->jenis_kelamin,
                        $anggota->nama_ayah ?? '-',
                        $anggota->nama_ibu ?? '-',
                        $anggota->pendidikan ?? '-',
                        $anggota->agama ?? '-',
                        $anggota->status_perkawinan ?? '-',
                        $warga->status_hubungan_keluarga ?? '',
                        $anggota->pekerjaan ?? '-',
                        $anggota->pivot->tanggal_bergabung ? Carbon::parse($anggota->pivot->tanggal_bergabung)->format('d-m-Y') : '-',
                    ];
                }
            }
        }

        return collect($this->rows);
    }

    public function headings(): array
    {
        return [
            'Nama Kelompok',
            'Jenis Kelompok',
            'RT Keluarga',
            'No. KK Keluarga Warga',
            'NIK Warga',
            'Nama Warga',
            'Jabatan di Kelompok',
            'Tempat Lahir Warga',
            'Tanggal Lahir Warga',
            'Jenis Kelamin Warga',
            'Nama Ayah Warga',
            'Nama Ibu Warga',
            'Pendidikan Warga',
            'Agama Warga',
            'Status Perkawinan Warga',
            'Status Hubungan Keluarga',
            'Pekerjaan Warga',
            'Tanggal Bergabung',
        ];
    }

    public function map($row): array
    {
        return $row;
    }
}
