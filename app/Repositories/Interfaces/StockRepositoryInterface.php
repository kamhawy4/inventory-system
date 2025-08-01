<?php

namespace App\Repositories\Interfaces;

interface StockRepositoryInterface
{
    public function getByWarehouse(int $warehouseId);
    public function getItemStock(int $warehouseId, int $itemId);
    public function updateOrCreate(array $attributes, array $values);
}
