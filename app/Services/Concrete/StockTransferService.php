<?php

namespace App\Services\Concrete;

use App\Services\Interfaces\StockTransferServiceInterface;
use App\Repositories\Interfaces\StockRepositoryInterface;
use App\Repositories\Interfaces\StockTransferRepositoryInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Events\LowStockDetected;

class StockTransferService implements StockTransferServiceInterface
{
    public function __construct(
        protected StockRepositoryInterface $stockRepo,
        protected StockTransferRepositoryInterface $transferRepo
    ) {}

    public function transfer(int $fromWarehouseId, int $toWarehouseId, int $itemId, int $quantity)
    {
        return DB::transaction(function () use ($fromWarehouseId, $toWarehouseId, $itemId, $quantity) {
            $fromStock = $this->stockRepo->getItemStock($fromWarehouseId, $itemId);

            if (!$fromStock || $fromStock->quantity < $quantity) {
                throw new \Exception("Insufficient stock in source warehouse.");
            }

            // خصم الكمية من المصدر
            $fromStock->decrement('quantity', $quantity);

            // إضافة للمستقبل
            $toStock = $this->stockRepo->getItemStock($toWarehouseId, $itemId);

            if ($toStock) {
                $toStock->increment('quantity', $quantity);
            } else {
                $this->stockRepo->updateOrCreate([
                    'warehouse_id' => $toWarehouseId,
                    'inventory_item_id' => $itemId
                ], ['quantity' => $quantity]);
            }

            $this->clearWarehouseInventoryCache($fromWarehouseId);
            $this->clearWarehouseInventoryCache($toWarehouseId);

            // تخزين العملية
            $this->transferRepo->create([
                'from_warehouse_id' => $fromWarehouseId,
                'to_warehouse_id' => $toWarehouseId,
                'inventory_item_id' => $itemId,
                'quantity' => $quantity,
            ]);

            // إطلاق حدث لو الكمية أقل من حد معين
            if ($fromStock->quantity < 10) {
                event(new LowStockDetected($fromWarehouseId, $itemId, $fromStock->quantity));
            }

            return true;
        });
    }


    public function clearWarehouseInventoryCache(int $warehouseId): void
    {
        $key = "warehouse_{$warehouseId}_inventory";
        Cache::forget($key);
    }
}
