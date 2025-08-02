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

class WargaPerRtExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithEvents // <-- Implementasi interface
{
    protected $rt;

    public function __construct(string $rt)
    {
        $this->rt = $rt;
    }

    public function collection()
    {
        return Warga::whereHas('keluarga', function ($query) {
            $query->where('rt', $this->rt);
        })->with('keluarga')->orderBy('keluarga_id')->get();
    }

    public function headings(): array
    {
        // Sama dengan WargaExport
        return (new WargaExport)->headings();
    }

    public function map($warga): array
    {
        // Sama dengan WargaExport
        return (new WargaExport)->map($warga);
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