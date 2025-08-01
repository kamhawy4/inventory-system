<?php

// tests/Feature/LowStockEventTest.php

namespace Tests\Feature;

use App\Events\LowStockDetected;
use App\Models\{User, Warehouse, InventoryItem, Stock};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class LowStockEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_low_stock_event_is_triggered()
    {
        Event::fake();

        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        $item = InventoryItem::factory()->create();
        $from = Warehouse::factory()->create();
        $to = Warehouse::factory()->create();

        Stock::create([
            'inventory_item_id' => $item->id,
            'warehouse_id' => $from->id,
            'quantity' => 9,
        ]);

        $this->postJson('/api/v1/stock-transfers', [
            'from_warehouse_id' => $from->id,
            'to_warehouse_id' => $to->id,
            'inventory_item_id' => $item->id,
            'quantity' => 5,
        ]);

        Event::assertDispatched(LowStockDetected::class);
    }
}
