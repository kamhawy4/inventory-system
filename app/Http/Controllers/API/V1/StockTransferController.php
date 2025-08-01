<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Interfaces\StockTransferServiceInterface;

class StockTransferController extends Controller
{
    public function __construct(
        protected StockTransferServiceInterface $transferService
    ) {}

    public function transfer(Request $request)
    {
        $validated = $request->validate([
            'from_warehouse_id' => ['required', 'exists:warehouses,id'],
            'to_warehouse_id' => ['required', 'exists:warehouses,id', 'different:from_warehouse_id'],
            'inventory_item_id' => ['required', 'exists:inventory_items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $this->transferService->transfer(
                $validated['from_warehouse_id'],
                $validated['to_warehouse_id'],
                $validated['inventory_item_id'],
                $validated['quantity'],
            );

            return response()->json([
                'status' => true,
                'message' => 'Stock transferred successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
