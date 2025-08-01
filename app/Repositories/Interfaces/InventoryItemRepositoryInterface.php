<?php

namespace App\Repositories\Interfaces;

interface InventoryItemRepositoryInterface
{
    public function paginate(array $filters = []);
    public function create(array $data);
}
