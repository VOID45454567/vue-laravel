<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetPendingOrdersResource extends JsonResource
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
            'shift_workers' => $this->workShift->users->map(function ($user) {
                return $user->name;
            }),
            'create_at' => $this->created_at->format('Y-m-d H:i'),
            'status' => $this->status,
            'price' => $this->calculatePrice()
        ];
    }

    public function withResponse(Request $request, \Illuminate\Http\JsonResponse $response)
    {
        $response->setData($this->toArray($request))
            ->setStatusCode(200);
    }
}
