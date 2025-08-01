<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $fillable = ['inventory_item_id', 'warehouse_id', 'quantity'];

    public function inventoryItem()
    {
        return $this->belongsTo(InventoryItem::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
}
