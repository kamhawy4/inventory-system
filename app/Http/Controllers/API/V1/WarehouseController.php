<?php

// app/Http/Controllers/API/V1/WarehouseController.php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Interfaces\WarehouseServiceInterface;

class WarehouseController extends Controller
{
    public function __construct(
        protected WarehouseServiceInterface $warehouseService
    ) {}

    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => $this->warehouseService->list()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'location' => ['required', 'string'],
        ]);

        $warehouse = $this->warehouseService->store($validated);

        return response()->json([
            'status' => true,
            'message' => 'Warehouse created successfully',
            'data' => $warehouse
        ], 201);
    }
}
