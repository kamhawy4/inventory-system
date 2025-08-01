<?php

namespace App\Providers;

use App\Repositories\Eloquent\InventoryItemRepository;
use App\Repositories\Eloquent\StockRepository;
use App\Repositories\Eloquent\StockTransferRepository;
use App\Repositories\Eloquent\WarehouseRepository;
use App\Repositories\Interfaces\InventoryItemRepositoryInterface;
use App\Repositories\Interfaces\StockRepositoryInterface;
use App\Repositories\Interfaces\StockTransferRepositoryInterface;
use App\Repositories\Interfaces\WarehouseRepositoryInterface;
use App\Services\Concrete\InventoryItemService;
use App\Services\Concrete\StockService;
use App\Services\Concrete\StockTransferService;
use App\Services\Concrete\WarehouseService;
use App\Services\Interfaces\InventoryItemServiceInterface;
use App\Services\Interfaces\StockServiceInterface;
use App\Services\Interfaces\StockTransferServiceInterface;
use App\Services\Interfaces\WarehouseServiceInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(WarehouseRepositoryInterface::class, WarehouseRepository::class);
        $this->app->bind(WarehouseServiceInterface::class, WarehouseService::class);
        $this->app->bind(InventoryItemRepositoryInterface::class, InventoryItemRepository::class);
        $this->app->bind(InventoryItemServiceInterface::class, InventoryItemService::class);
        $this->app->bind(StockRepositoryInterface::class, StockRepository::class);
        $this->app->bind(StockServiceInterface::class, StockService::class);
        $this->app->bind(StockTransferRepositoryInterface::class, StockTransferRepository::class);
        $this->app->bind(StockTransferServiceInterface::class, StockTransferService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
