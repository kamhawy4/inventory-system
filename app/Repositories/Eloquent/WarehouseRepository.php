<?php

// app/Repositories/Eloquent/WarehouseRepository.php

namespace App\Repositories\Eloquent;

use App\Models\Warehouse;
use App\Repositories\Interfaces\WarehouseRepositoryInterface;

class WarehouseRepository implements WarehouseRepositoryInterface
{
    public function getAll()
    {
        return Warehouse::all();
    }

    public function findById(int $id)
    {
        return Warehouse::findOrFail($id);
    }

    public function create(array $data)
    {
        return Warehouse::create($data);
    }
}
