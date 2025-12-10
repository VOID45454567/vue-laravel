<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CreateADSResource extends JsonResource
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
                'title' => $this->title,
                'text' => $this->text,
                'from_date' => $this->from_date->format('Y.m.d'),
                'until_date' => $this->until_date->format('Y.m.d'),
                'tags' => $this->tags->map(function ($tag) {
                    return [
                        'name' => $tag['name']
                    ];
                }),
                'user' => [
                    'id' => $this->user->id,
                    'name' => $this->user->getFullName()
                ],
                'contractor_id' => null
            ]
        ];
    }

    public function withResponse(Request $request, \Illuminate\Http\JsonResponse $response)
    {
        $response->setStatusCode(201);
    }
}
