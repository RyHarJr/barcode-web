<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryControllersTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_page_loads_with_stats()
    {
        $response = $this->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Terminal Operasional Gudang');
    }

    public function test_locations_crud_lifecycle()
    {
        // Index
        $response = $this->get(route('locations.index'));
        $response->assertStatus(200);

        // Store
        $post = $this->post(route('locations.store'), [
            'name' => 'Rak Utama 101',
        ]);
        $post->assertRedirect(route('locations.index'));
        $this->assertDatabaseHas('locations', ['name' => 'Rak Utama 101']);

        $location = Location::where('name', 'Rak Utama 101')->first();

        // Update
        $put = $this->put(route('locations.update', $location), [
            'name' => 'Rak Utama 102',
        ]);
        $put->assertRedirect(route('locations.index'));
        $this->assertDatabaseHas('locations', ['name' => 'Rak Utama 102']);

        // Destroy
        $del = $this->delete(route('locations.destroy', $location));
        $del->assertRedirect(route('locations.index'));
        $this->assertDatabaseMissing('locations', ['id' => $location->id]);
    }

    public function test_items_crud_and_barcode_print()
    {
        $location = Location::create(['name' => 'Gudang Pusat']);

        $post = $this->post(route('items.store'), [
            'product_name' => 'Keyboard Mechanical',
            'location_id' => $location->id,
        ]);

        $post->assertRedirect(route('items.index'));
        $item = Item::where('product_name', 'Keyboard Mechanical')->first();
        $this->assertNotNull($item);

        // Print page
        $printRes = $this->get(route('items.barcode-print', $item));
        $printRes->assertStatus(200);
        $printRes->assertSee('Keyboard Mechanical');

        // Delete item
        $delRes = $this->delete(route('items.destroy', $item));
        $delRes->assertRedirect(route('items.index'));
        $this->assertDatabaseMissing('items', ['id' => $item->id]);
    }
}
