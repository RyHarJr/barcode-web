<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $loc1 = \App\Models\Location::firstOrCreate(['name' => 'Gudang Utama - Rak A1']);
        $loc2 = \App\Models\Location::firstOrCreate(['name' => 'Gudang Utama - Rak B2']);
        $loc3 = \App\Models\Location::firstOrCreate(['name' => 'Gudang Pusat - Transit Area']);
        $loc4 = \App\Models\Location::firstOrCreate(['name' => 'Gudang Dingin - Rak C3']);
        $loc5 = \App\Models\Location::firstOrCreate(['name' => 'Area Packing & QC']);

        \App\Models\Item::create([
            'product_id' => 'SKU-8012',
            'product_name' => 'Monitor Dell UltraSharp 27"',
            'location_id' => $loc1->id,
            'quantity' => 14,
            'entry_number' => 1,
            'barcode_value' => 'BAR-801201',
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subDays(2),
        ]);

        \App\Models\Item::create([
            'product_id' => 'SKU-8012',
            'product_name' => 'Monitor Dell UltraSharp 27"',
            'location_id' => $loc1->id,
            'quantity' => 10,
            'entry_number' => 2,
            'barcode_value' => 'BAR-801202',
            'created_at' => now()->subHours(5),
            'updated_at' => now()->subHours(5),
        ]);

        \App\Models\Item::create([
            'product_id' => 'SKU-8013',
            'product_name' => 'Keyboard Mechanical Keychron K2',
            'location_id' => $loc2->id,
            'quantity' => 28,
            'entry_number' => 1,
            'barcode_value' => 'BAR-801302',
            'created_at' => now()->subDays(1),
            'updated_at' => now()->subDays(1),
        ]);

        \App\Models\Item::create([
            'product_id' => 'SKU-8014',
            'product_name' => 'Logitech MX Master 3S Mouse',
            'location_id' => $loc2->id,
            'quantity' => 19,
            'entry_number' => 1,
            'barcode_value' => 'BAR-801403',
            'created_at' => now()->subDays(1),
            'updated_at' => now()->subDays(1),
        ]);

        \App\Models\Item::create([
            'product_id' => 'SKU-9001',
            'product_name' => 'Server Rack Unit 42U APC',
            'location_id' => $loc3->id,
            'quantity' => 2,
            'entry_number' => 1,
            'barcode_value' => 'BAR-900104',
            'created_at' => now()->subDays(3),
            'updated_at' => now()->subDays(3),
        ]);

        \App\Models\Item::create([
            'product_id' => 'SKU-9002',
            'product_name' => 'Cisco Catalyst Switch 48-Port',
            'location_id' => $loc3->id,
            'quantity' => 5,
            'entry_number' => 1,
            'barcode_value' => 'BAR-900205',
            'created_at' => now()->subDays(3),
            'updated_at' => now()->subDays(3),
        ]);
    }
}
