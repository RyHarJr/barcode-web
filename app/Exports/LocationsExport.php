<?php

namespace App\Exports;

use App\Models\Location;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LocationsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Location::withCount('items')->orderBy('name', 'asc')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nama Lokasi',
            'Jumlah Barang (Tipe)',
            'Tanggal Dibuat',
        ];
    }

    /**
     * @param mixed $location
     * @return array
     */
    public function map($location): array
    {
        return [
            $location->id,
            $location->name,
            $location->items_count,
            $location->created_at->format('Y-m-d H:i:s'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Styling header row to be bold and autofilter
        $sheet->setAutoFilter($sheet->calculateWorksheetDimension());
        
        return [
            1    => ['font' => ['bold' => true]],
        ];
    }
}
