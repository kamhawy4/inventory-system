<?php

namespace App\Services\Concrete;

use App\Services\Interfaces\WarehouseServiceInterface;
use App\Repositories\Interfaces\WarehouseRepositoryInterface;

class WarehouseService implements WarehouseServiceInterface
{
    public function __construct(
        protected WarehouseRepositoryInterface $warehouseRepository
    ) {}

    public function list()
    {
        return $this->warehouseRepository->getAll();
    }

    public function get(int $id)
    {
        return $this->warehouseRepository->findById($id);
    }

    public function store(array $data)
    {
        return $this->warehouseRepository->create($data);
    }
}
