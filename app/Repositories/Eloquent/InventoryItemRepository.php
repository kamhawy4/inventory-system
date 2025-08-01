<?php

// app/Repositories/Eloquent/InventoryItemRepository.php

namespace App\Repositories\Eloquent;

use App\Models\InventoryItem;
use App\Repositories\Interfaces\InventoryItemRepositoryInterface;

class InventoryItemRepository implements InventoryItemRepositoryInterface
{
    public function paginate(array $filters = [])
    {
        $query = InventoryItem::query();

        if (!empty($filters['name'])) {
            $query->where('name', 'LIKE', '%' . $filters['name'] . '%');
        }

        if (!empty($filters['price_min'])) {
            $query->where('price', '>=', $filters['price_min']);
        }

        if (!empty($filters['price_max'])) {
            $query->where('price', '<=', $filters['price_max']);
        }

        return $query->paginate(10);
    }

    public function create(array $data)
    {
        return InventoryItem::create($data);
    }
}
