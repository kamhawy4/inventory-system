<?php

namespace App\Services\Concrete;

use App\Repositories\Interfaces\StockRepositoryInterface;
use App\Services\Interfaces\StockServiceInterface;
use Illuminate\Support\Facades\Cache;

class StockService implements StockServiceInterface
{
    public function __construct(
        protected StockRepositoryInterface $stockRepo
    ) {}

    public function getWarehouseInventory(int $warehouseId)
    {
        $key = "warehouse_{$warehouseId}_inventory";

        return Cache::remember($key, now()->addMinutes(5), function () use ($warehouseId) {
            return $this->stockRepo->getByWarehouse($warehouseId);
        });
    }

    public function addOrUpdateStock(int $warehouseId, int $itemId, int $quantity)
    {
        $stock =  $this->stockRepo->updateOrCreate(
            ['warehouse_id' => $warehouseId, 'inventory_item_id' => $itemId],
            ['quantity' => $quantity]
        );

        $this->clearWarehouseInventoryCache($warehouseId);

        return $stock;
    }

    public function clearWarehouseInventoryCache(int $warehouseId): void
    {
        $key = "warehouse_{$warehouseId}_inventory";
        Cache::forget($key);
    }

}
