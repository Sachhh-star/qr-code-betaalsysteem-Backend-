<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'table_number' => $this->restaurantTable->number,
            'status' => $this->status,
            'total_price' => $this->total_price,
            'created_at' => $this->created_at,
            'items' => $this->orderItems->map(fn ($item) => [
                'name' => $item->dish->name,
                'quantity' => $item->quantity,
                'note' => $item->note,
                'allergens' => $item->dish->allergens->pluck('name'),
            ]),
        ];
    }
}
