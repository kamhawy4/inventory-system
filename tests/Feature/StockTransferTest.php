<?php

// tests/Feature/StockTransferTest.php

namespace Tests\Feature;

use App\Models\{User, Warehouse, InventoryItem, Stock};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockTransferTest extends TestCase
{
    use RefreshDatabase;

    public function test_transfer_fails_with_insufficient_stock(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        $item = InventoryItem::factory()->create();
        $from = Warehouse::factory()->create();
        $to = Warehouse::factory()->create();

        Stock::create([
            'inventory_item_id' => $item->id,
            'warehouse_id' => $from->id,
            'quantity' => 3,
        ]);

        $response = $this->postJson('/api/v1/stock-transfers', [
            'from_warehouse_id' => $from->id,
            'to_warehouse_id' => $to->id,
            'inventory_item_id' => $item->id,
            'quantity' => 10,
        ]);

        $response->assertStatus(400);
        $response->assertJson([
            'status' => false,
            'message' => 'Insufficient stock in source warehouse.',
        ]);
    }

    public function test_successful_stock_transfer(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        $item = InventoryItem::factory()->create();
        $from = Warehouse::factory()->create();
        $to = Warehouse::factory()->create();

        Stock::create([
            'inventory_item_id' => $item->id,
            'warehouse_id' => $from->id,
            'quantity' => 20,
        ]);

        $response = $this->postJson('/api/v1/stock-transfers', [
            'from_warehouse_id' => $from->id,
            'to_warehouse_id' => $to->id,
            'inventory_item_id' => $item->id,
            'quantity' => 5,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => true,
            'message' => 'Stock transferred successfully.'
        ]);
    }

}
