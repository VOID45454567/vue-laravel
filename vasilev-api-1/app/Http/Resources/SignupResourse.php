<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SignupResourse extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => [
                'id' => $this->id,
                'full_name' => $this->getFullName()
            ]
        ];
    }

    public function withResponse(Request $request, \Illuminate\Http\JsonResponse $response)
    {
        $response->setStatusCode(201);
    }
}
