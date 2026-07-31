<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmartDeduplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_location_and_item_smart_deduplication_counter()
    {
        // 1. Create Location
        $location = Location::create(['name' => 'Gudang A - Rak 1']);
        $this->assertDatabaseHas('locations', ['name' => 'Gudang A - Rak 1']);

        // 2. First time inputting Item by Product Name
        $response1 = $this->post(route('items.store'), [
            'product_name' => 'Monitor Dell 24 Inch',
            'location_id' => $location->id,
        ]);

        $response1->assertRedirect(route('items.index'));
        $response1->assertSessionHas('success');

        $item1 = Item::where('product_name', 'Monitor Dell 24 Inch')->first();
        $this->assertNotNull($item1);
        $this->assertEquals(1, $item1->entry_number);

        // 3. Second time inputting the same Item at the same location (creates a separate row!)
        $response2 = $this->post(route('items.store'), [
            'product_name' => 'Monitor Dell 24 Inch',
            'location_id' => $location->id,
        ]);

        $response2->assertRedirect(route('items.index'));
        $response2->assertSessionHas('success_dedup');

        $count2 = Item::where('product_name', 'Monitor Dell 24 Inch')->count();
        $this->assertEquals(2, $count2);
        $item2 = Item::where('product_name', 'Monitor Dell 24 Inch')->orderBy('id', 'desc')->first();
        $this->assertEquals(2, $item2->entry_number);
        $this->assertStringContainsString('KE-2', session('success_dedup'));

        // 4. Third time inputting the same Item
        $response3 = $this->post(route('items.store'), [
            'product_name' => 'Monitor Dell 24 Inch',
            'location_id' => $location->id,
        ]);

        $count3 = Item::where('product_name', 'Monitor Dell 24 Inch')->count();
        $this->assertEquals(3, $count3);
        $item3 = Item::where('product_name', 'Monitor Dell 24 Inch')->orderBy('id', 'desc')->first();
        $this->assertEquals(3, $item3->entry_number);
        $this->assertStringContainsString('KE-3', session('success_dedup'));
    }

    public function test_can_specify_custom_quantity_and_date_filtering()
    {
        $location = Location::create(['name' => 'Gudang B - Rak 2']);

        $response = $this->post(route('items.store'), [
            'product_name' => 'Keyboard Mechanical',
            'location_id' => $location->id,
            'quantity' => 15,
        ]);

        $response->assertRedirect(route('items.index'));
        $this->assertDatabaseHas('items', [
            'product_name' => 'Keyboard Mechanical',
            'quantity' => 15,
        ]);

        // Verify date filter in index
        $today = now()->format('Y-m-d');
        $indexResponse = $this->get(route('items.index', ['date' => $today]));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Keyboard Mechanical');
    }
}
