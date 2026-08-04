<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Str;

class ProductsImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Try to get sku from 'id_produk_sku', 'sku', or 'id_produk' column
        $sku = $row['id_produk_sku'] ?? $row['sku'] ?? $row['id_produk'] ?? null;
        
        // Try to get name from 'nama_produk', 'nama_barang', 'nama', or 'name'
        $name = $row['nama_produk'] ?? $row['nama_barang'] ?? $row['nama'] ?? $row['name'] ?? null;

        if (empty($name)) {
            return null; // Skip if no name
        }

        if (empty($sku)) {
            // Generate SKU if empty
            $sku = 'PRD-' . strtoupper(substr(md5($name . time()), 0, 6));
        }

        // Use updateOrCreate to upsert the product
        return Product::updateOrCreate(
            ['sku' => $sku],
            ['name' => $name]
        );
    }

    public function rules(): array
    {
        return [
            // rules could go here if needed, but since we map dynamically we can handle validation in code or make them generic
        ];
    }
}
