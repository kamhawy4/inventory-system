<?php

namespace App\Listeners;

use App\Events\LowStockDetected;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotifyAdminOfLowStock  implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(LowStockDetected $event): void
    {
        // ممكن ترسل بريد هنا، بس هنكتفي بكتابة Log
        Log::info('Low stock alert', [
            'warehouse_id' => $event->warehouseId,
            'item_id' => $event->itemId,
            'remaining_quantity' => $event->remainingQty,
        ]);
    }
}
