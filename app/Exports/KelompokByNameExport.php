<?php

namespace App\Exports;

use App\Models\Kelompok;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Carbon\Carbon;

class KelompokByNameExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithEvents
{
    protected $namaKelompok;
    protected $kelompok;

    public function __construct(string $namaKelompok)
    {
        $this->namaKelompok = $namaKelompok;
        $this->kelompok = Kelompok::where('nama_kelompok', $namaKelompok)
                                  ->with('anggota.keluarga')
                                  ->firstOrFail();
    }

    public function collection()
    {
        return collect([]);
    }

    public function headings(): array
    {
        return [];
    }

    public function map($row): array
    {
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $row = 1;

                // Informasi Kelompok
                $sheet->setCellValue("A$row", 'Nama Kelompok: ' . $this->kelompok->nama_kelompok);
                $sheet->mergeCells("A{$row}:D{$row}");
                $sheet->getStyle("A{$row}")->getFont()->setBold(true)->setSize(14);
                $row++;

                $sheet->setCellValue("A{$row}", 'Jenis Kelompok: ' . ($this->kelompok->jenis_kelompok ?? '-'));
                $sheet->mergeCells("A{$row}:D{$row}");
                $row++;

                $sheet->setCellValue("A{$row}", 'Deskripsi: ' . ($this->kelompok->deskripsi ?? '-'));
                $sheet->mergeCells("A{$row}:D{$row}");
                $row++;

                $sheet->setCellValue("A{$row}", 'Dibuat Pada: ' . ($this->kelompok->created_at ? Carbon::parse($this->kelompok->created_at)->format('d F Y H:i') : '-'));
                $sheet->mergeCells("A{$row}:D{$row}");
                $row++;

                $sheet->setCellValue("A{$row}", 'Terakhir Diperbarui: ' . ($this->kelompok->updated_at ? Carbon::parse($this->kelompok->updated_at)->format('d F Y H:i') : '-'));
                $sheet->mergeCells("A{$row}:D{$row}");
                $row += 2;

                // Judul Tabel Anggota
                $sheet->setCellValue("A{$row}", 'Anggota Kelompok');
                $sheet->mergeCells("A{$row}:P{$row}");
                $sheet->getStyle("A{$row}")->getFont()->setBold(true)->setSize(12);
                $row++;

                // Header
                $headers = [
                    'RT Keluarga',
                    'No. KK Keluarga',
                    'NIK',
                    'Nama',
                    'Jabatan',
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
                    'Tanggal Bergabung',
                ];
                $sheet->fromArray($headers, null, "A{$row}");
                $sheet->getStyle("A{$row}:P{$row}")->getFont()->setBold(true);
                $row++;

                // Data Anggota
                if ($this->kelompok->anggota->isEmpty()) {
                    $sheet->setCellValue("A{$row}", 'Tidak ada anggota dalam kelompok ini.');
                    $sheet->mergeCells("A{$row}:P{$row}");
                } else {
                    foreach ($this->kelompok->anggota as $anggota) {
                        $keluarga = $anggota->keluarga;

                        $sheet->fromArray([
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
                            $anggota->pendidikan,
                            $anggota->agama,
                            $anggota->status_perkawinan,
                            $warga->status_hubungan_keluarga ?? '',
                            $anggota->pekerjaan ?? '-',
                            $anggota->pivot->tanggal_bergabung ? Carbon::parse($anggota->pivot->tanggal_bergabung)->format('d-m-Y') : '-',
                        ], null, "A{$row}");
                        $row++;
                    }
                }

                // Auto Size Kolom
                $highestCol = $sheet->getHighestColumn();
                foreach (range('A', $highestCol) as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }
            }
        ];
    }
}
