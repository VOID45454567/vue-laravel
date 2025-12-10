<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetAllShiftOrdersResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        dd($this->resource);
        return [
            'id' => $this->id,
            'start' => $this->start->format('Y-m-d H:i'),
            'end' => $this->end->format('Y-m-d H:i'),
            'active' => $this->active,
            'orders' => $this->orders->map(function ($order) {
                return [
                    'id' => $order->id,
                    'table' => $order->table->name,
                    'shift_workers' => $order->workShift->users->map(function ($user) {
                        return $user->name;
                    }),
                    'create_at' => $order->created_at->format('Y-m-d H:i'),
                    'status' => $order->status,
                    'price' => $order->calculatePrice()
                ];
            }),
            'amount_of_all' => $this->orders->sum(function ($order) {
                return $order->calculatePrice();
            })

        ];
    }
}
