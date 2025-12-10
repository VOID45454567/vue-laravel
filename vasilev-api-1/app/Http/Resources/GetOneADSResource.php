<?php

namespace App\Http\Resources;

use App\Models\UserResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetOneADSResource extends JsonResource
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
                "id" => $this->id,
                "title" => $this->title,
                "text" => $this->text,
                "from_date" => $this->from_date->format('Y-m-d'),
                "until_date" => $this->until_date->format('Y-m-d'),
                "tags" => $this->tags->map(function ($tag) {
                    return [
                        'name' => $tag->name
                    ];
                }),
                "images" => $this->images->map(function ($image) {
                    return [
                        'link' => $image->path
                    ];
                }),
                "user" => [
                    "id" => $this->user->id,
                    "name" => $this->user->getFullName()
                ],
                "contractor" => $this->contractor ? [
                    "id" => $this->contractor->id,
                    "name" => $this->contractor->getFullName()
                ] : null,
                "responces" => $this->when(true, function () {
                    if (!$this->relationLoaded('responces')) {
                        $this->load('responces.user');
                    }

                    return $this->responces->map(function ($response) {
                        return [
                            'id' => $response->id,
                            'user' => [
                                'id' => $response->user->id,
                                'name' => $response->user->getFullName(),
                            ],
                            'price' => $response->price
                        ];
                    });
                })
            ]
        ];
    }
}
