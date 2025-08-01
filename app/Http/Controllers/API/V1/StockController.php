<?php

// app/Http/Controllers/API/V1/StockController.php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Interfaces\StockServiceInterface;
use App\Http\Resources\StockResource;

class StockController extends Controller
{
    public function __construct(
        protected StockServiceInterface $stockService
    ) {}

    public function index($warehouseId)
    {
        $stock = $this->stockService->getWarehouseInventory($warehouseId);
        return StockResource::collection($stock);
    }

    public function store(Request $request, $warehouseId)
    {
        $validated = $request->validate([
            'inventory_item_id' => ['required', 'exists:inventory_items,id'],
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $stock = $this->stockService->addOrUpdateStock(
            $warehouseId,
            $validated['inventory_item_id'],
            $validated['quantity']
        );

        return new StockResource($stock);
    }
}
