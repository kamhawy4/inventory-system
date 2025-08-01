<?php

namespace App\Repositories\Eloquent;

use App\Models\StockTransfer;
use App\Repositories\Interfaces\StockTransferRepositoryInterface;

class StockTransferRepository implements StockTransferRepositoryInterface
{
    public function create(array $data)
    {
        return StockTransfer::create($data);
    }
}
