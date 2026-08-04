<?php

namespace App\Exports;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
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
        $query = Product::query()->orderBy('created_at', 'desc');

        if ($this->request->filled('search')) {
            $search = $this->request->search;
            $query->where(function ($q) use ($search) {
                $q->where('sku', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID Database',
            'SKU / ID Produk',
            'Nama Barang',
            'Total Stok Inventori',
            'Tanggal Ditambahkan',
            'Terakhir Diperbarui',
        ];
    }

    /**
     * @param mixed $product
     * @return array
     */
    public function map($product): array
    {
        return [
            $product->id,
            $product->sku,
            $product->name,
            $product->items()->sum('quantity'),
            $product->created_at->format('Y-m-d H:i:s'),
            $product->updated_at->format('Y-m-d H:i:s'),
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
