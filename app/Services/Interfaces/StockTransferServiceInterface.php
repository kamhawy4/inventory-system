<?php

namespace App\Services\Interfaces;

interface StockTransferServiceInterface
{
    public function transfer(int $fromWarehouseId, int $toWarehouseId, int $itemId, int $quantity);
}
