<?php


namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'item_id' => $this->inventory_item_id,
            'item_name' => $this->inventoryItem->name,
            'quantity' => $this->quantity,
        ];
    }
}
