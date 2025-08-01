<?php

// app/Repositories/Eloquent/StockRepository.php

namespace App\Repositories\Eloquent;

use App\Models\Stock;
use App\Repositories\Interfaces\StockRepositoryInterface;

class StockRepository implements StockRepositoryInterface
{
    public function getByWarehouse(int $warehouseId)
    {
        return Stock::with('inventoryItem')
            ->where('warehouse_id', $warehouseId)
            ->get();
    }

    public function getItemStock(int $warehouseId, int $itemId)
    {
        return Stock::where('warehouse_id', $warehouseId)
            ->where('inventory_item_id', $itemId)
            ->first();
    }

    public function updateOrCreate(array $attributes, array $values)
    {
        return Stock::updateOrCreate($attributes, $values);
    }
}
