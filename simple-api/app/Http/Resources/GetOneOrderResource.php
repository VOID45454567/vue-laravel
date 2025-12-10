<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetOneOrderResource extends JsonResource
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
            'table' => $this->table->name,
            'shift_workers' => $this->user->name,
            'create_at' => $this->created_at->format('Y-m-d H:i'),
            'status' => $this->status,
            'positions' => $this->orderItems->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->menuitem->name,
                    'count' => $item->count,
                    'price' => $item->calculateTotalPrice()
                ];
            }),
            'amount_of_all' => $this->calculatePrice()
        ];
    }
}
