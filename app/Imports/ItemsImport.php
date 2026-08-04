<?php

namespace App\Imports;

use App\Models\Item;
use App\Models\Product;
use App\Models\Location;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;

class ItemsImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        $productName = $row['nama_produk'] ?? $row['nama_barang'] ?? $row['nama'] ?? $row['name'] ?? null;
        $locationName = $row['lokasi_gudang'] ?? $row['lokasi'] ?? $row['location'] ?? null;
        
        if (empty($productName) || empty($locationName)) {
            return null; // Skip if mandatory fields missing
        }

        $sku = $row['id_produk_sku'] ?? $row['sku'] ?? $row['id_produk'] ?? null;
        if (empty($sku)) {
            $sku = 'PRD-' . strtoupper(substr(md5($productName . time() . rand()), 0, 6));
        }

        // Find or create product
        $product = Product::firstOrCreate(
            ['sku' => $sku],
            ['name' => $productName]
        );

        // Find or create location
        $location = Location::firstOrCreate(
            ['name' => $locationName]
        );

        $quantity = isset($row['jumlah']) ? (int)$row['jumlah'] : (isset($row['kuantitas']) ? (int)$row['kuantitas'] : 1);
        if ($quantity < 1) $quantity = 1;

        $notes = $row['catatan'] ?? $row['notes'] ?? null;

        // Calculate entry number
        $existingCount = Item::where('location_id', $location->id)
            ->where('product_id', $product->id)
            ->count();
            
        $entryNumber = $existingCount + 1;
        $barcodeValue = 'BAR-' . strtoupper(substr(uniqid(), -6)) . rand(10, 99);

        return new Item([
            'product_id' => $product->id,
            'location_id' => $location->id,
            'quantity' => $quantity,
            'entry_number' => $entryNumber,
            'barcode_value' => $barcodeValue,
            'notes' => $notes,
        ]);
    }
}
