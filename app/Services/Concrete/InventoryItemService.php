<?php

namespace App\Services\Concrete;

use App\Repositories\Interfaces\InventoryItemRepositoryInterface;
use App\Services\Interfaces\InventoryItemServiceInterface;

class InventoryItemService implements InventoryItemServiceInterface
{
    public function __construct(
        protected InventoryItemRepositoryInterface $itemRepository
    ) {}

    public function list(array $filters = [])
    {
        return $this->itemRepository->paginate($filters);
    }

    public function store(array $data)
    {
        return $this->itemRepository->create($data);
    }
}
