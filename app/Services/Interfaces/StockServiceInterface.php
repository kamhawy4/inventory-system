<?php

namespace App\Services\Interfaces;

interface StockServiceInterface
{
    public function getWarehouseInventory(int $warehouseId);
    public function addOrUpdateStock(int $warehouseId, int $itemId, int $quantity);
}
