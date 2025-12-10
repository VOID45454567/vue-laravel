<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetAllADSResource extends JsonResource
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
            'title' => $this->title,
            'text' => $this->text,
            'from_date' => $this->from_date->format('Y-m-d'),
            'until_date' => $this->until_date->format('Y-m-d'),
            'tags' => $this->tags->map(function ($tag) {
                return [
                    'name' => $tag['name']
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
            "responces" => $this->responces->map(function ($responce) {
                return [
                    'id' => $responce->id
                ];
            })
        ];
    }

    public function withResponse(Request $request, \Illuminate\Http\JsonResponse $response)
    {
        $response->setData([
            'items' => [
                $this->toArray($request)
            ]

        ]);
    }
}
