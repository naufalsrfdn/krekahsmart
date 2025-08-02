<?php

namespace App\Exports;

use App\Models\Keluarga;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize; // Untuk auto-size kolom
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Carbon\Carbon; // Untuk format tanggal

class KeluargaByNoKKExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithEvents
{
    protected $no_kk;
    protected $keluarga;

    public function __construct(string $no_kk)
    {
        $this->no_kk = $no_kk;
        $this->keluarga = Keluarga::where('no_kk', $no_kk)->with('warga')->firstOrFail();
    }

    public function collection()
    {
        // Karena kita sudah memuat keluarga dan warganya di constructor,
        // kita akan mengolah datanya di method registerEvents
        // Method collection harus mengembalikan Collection, tapi karena kita akan
        // membangun baris demi baris di events, kita bisa mengembalikan collection kosong
        // atau satu baris data utama
        return collect([$this->keluarga]);
    }

    public function headings(): array
    {
        // Headings akan didefinisikan di events karena struktur fleksibel
        return [];
    }

    public function map($row): array
    {
        // Data akan di-map di events
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $startRow = 1;

                // Format No. KK (Baris Paling Atas)
                $sheet->setCellValue('A' . $startRow, 'No. Kartu Keluarga (KK): ' . $this->keluarga->no_kk);
                $sheet->mergeCells('A' . $startRow . ':D' . $startRow); // Merge cells untuk judul
                $sheet->getStyle('A' . $startRow)->getFont()->setBold(true)->setSize(14);
                $startRow++;

                // Nama Kepala Keluarga, Alamat, RT (di bawah No. KK)
                $sheet->setCellValue('A' . $startRow, 'Nama Kepala Keluarga: ' . $this->keluarga->nama_kepala_keluarga);
                $sheet->mergeCells('A' . $startRow . ':D' . $startRow);
                $startRow++;
                $sheet->setCellValue('A' . $startRow, 'Alamat: ' . $this->keluarga->alamat);
                $sheet->mergeCells('A' . $startRow . ':D' . $startRow);
                $startRow++;
                $sheet->setCellValue('A' . $startRow, 'RT: ' . $this->keluarga->rt);
                $sheet->mergeCells('A' . $startRow . ':D' . $startRow);
                $startRow++;
                $sheet->setCellValue('A' . $startRow, 'No. Telepon (WA): ' . ($this->keluarga->no_telepon_wa ?? '-'));
                $sheet->mergeCells('A' . $startRow . ':D' . $startRow);
                $startRow++;

                $startRow++; // Baris kosong sebagai pemisah

                // Anggota Keluarga (Header Tabel)
                $sheet->setCellValue('A' . $startRow, 'Anggota Keluarga');
                $sheet->mergeCells('A' . $startRow . ':L' . $startRow); // Merge untuk judul anggota
                $sheet->getStyle('A' . $startRow)->getFont()->setBold(true)->setSize(12);
                $startRow++;

                $memberHeadings = [
                    'NIK',
                    'Nama',
                    'Tempat Lahir',
                    'Tanggal Lahir',
                    'Jenis Kelamin',
                    'Nama Ayah',
                    'Nama Ibu',
                    'Pendidikan',
                    'Agama',
                    'Status Perkawinan',
                    'Status Hubungan Keluarga',
                    'Pekerjaan'
                ];
                $sheet->fromArray($memberHeadings, null, 'A' . $startRow);
                $sheet->getStyle('A' . $startRow . ':L' . $startRow)->getFont()->setBold(true);
                $startRow++;

                // Anggota Keluarga (Data Tabel)
                if ($this->keluarga->warga->isEmpty()) {
                    $sheet->setCellValue('A' . $startRow, 'Tidak ada anggota keluarga.');
                    $sheet->mergeCells('A' . $startRow . ':L' . $startRow);
                } else {
                    foreach ($this->keluarga->warga as $warga) {
                        $rowData = [
                            $warga->nik,
                            $warga->nama,
                            $warga->tempat_lahir,
                            $warga->tanggal_lahir ? Carbon::parse($warga->tanggal_lahir)->format('d-m-Y') : '',
                            $warga->jenis_kelamin,
                            $warga->nama_ayah ?? '-', // Tambah Nama Ayah
                            $warga->nama_ibu ?? '-',  // Tambah Nama Ibu
                            $warga->pendidikan,       // Tambah Pendidikan
                            $warga->agama,            // Tambah Agama
                            $warga->status_perkawinan, // Tambah Status Perkawinan
                            $warga->status_hubungan_keluarga ?? '',
                            $warga->pekerjaan ?? '-'
                        ];
                        $sheet->fromArray($rowData, null, 'A' . $startRow);
                        $startRow++;
                    }
                }
                // Auto size columns after all data is written
                for ($col = 'A'; $col <= $sheet->getHighestColumn(); $col++) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }
            },
        ];
    }
}