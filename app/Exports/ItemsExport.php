<?php

namespace App\Exports;

use App\Models\Item;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ItemsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    /**
    * @return Builder
    */
    public function query()
    {
        $query = Item::query()->with('location')->orderBy('created_at', 'desc');

        if ($this->request->filled('search')) {
            $search = $this->request->search;
            $query->where(function ($q) use ($search) {
                $q->where('product_id', 'like', "%{$search}%")
                  ->orWhere('product_name', 'like', "%{$search}%")
                  ->orWhere('barcode_value', 'like', "%{$search}%");
            });
        }

        if ($this->request->filled('location_id')) {
            $query->where('location_id', $this->request->location_id);
        }

        return $query;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'SKU / Kode',
            'Nama Barang',
            'Lokasi',
            'Jumlah',
            'Entry Ke',
            'Barcode',
            'Tanggal Masuk',
        ];
    }

    /**
     * @param mixed $item
     * @return array
     */
    public function map($item): array
    {
        return [
            $item->id,
            $item->product_id,
            $item->product_name,
            $item->location ? $item->location->name : 'Tanpa Lokasi',
            $item->quantity,
            $item->entry_number,
            $item->barcode_value,
            $item->created_at->format('Y-m-d H:i:s'),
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
