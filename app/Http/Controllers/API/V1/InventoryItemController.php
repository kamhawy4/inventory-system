<?php

// app/Http/Controllers/API/V1/InventoryItemController.php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Interfaces\InventoryItemServiceInterface;
use App\Http\Resources\InventoryItemResource;

class InventoryItemController extends Controller
{
    public function __construct(
        protected InventoryItemServiceInterface $itemService
    ) {}

    public function index(Request $request)
    {
        $items = $this->itemService->list($request->all());
        return InventoryItemResource::collection($items);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'sku' => ['required', 'string', 'unique:inventory_items,sku'],
            'price' => ['required', 'numeric'],
        ]);

        $item = $this->itemService->store($validated);
        return new InventoryItemResource($item);
    }
}
