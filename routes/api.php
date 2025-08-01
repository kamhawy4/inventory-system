<?php

use App\Http\Controllers\API\V1\AuthController;
use App\Http\Controllers\API\V1\InventoryItemController;
use App\Http\Controllers\API\V1\StockController;
use App\Http\Controllers\API\V1\StockTransferController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\V1\WarehouseController;

Route::prefix('v1')->group(function () {

    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/stock-transfers', [StockTransferController::class, 'transfer']);
        Route::post('/inventory-items', [InventoryItemController::class, 'store']);
        Route::post('/warehouses', [WarehouseController::class, 'store']);
        Route::post('/warehouses/{warehouse}/inventory', [StockController::class, 'store']);
    });

    Route::get('/warehouses', [WarehouseController::class, 'index']);
    Route::get('/inventory-items', [InventoryItemController::class, 'index']);
    Route::get('/warehouses/{warehouse}/inventory', [StockController::class, 'index']);
});
