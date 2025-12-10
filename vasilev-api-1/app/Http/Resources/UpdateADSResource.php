<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UpdateADSResource extends JsonResource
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
            'id' => $this->resource,
            'title' => $this->title,
            'text' => $this->text,
            'from_date' => $this->from_date->format('YYYY-MM-DD'),
            'until_date' => $this->until_date->format('YYYY-MM-DD'),
            'tags' => $this->tags->map(function ($tag) {
                return [
                    'name' => $tag['name']
                ];
            }),
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->getFullName()
            ],
            'contractor' => [
                'id' => $this->contractor->id,
                'name' => $this->contractor->getFullName()
            ]
        ];
    }

    public function withResponse(Request $request, \Illuminate\Http\JsonResponse $response)
    {
        $response
            ->setStatusCode(200)
            ->setData($this->toArray($request));

    }
}
