<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NewMessageForChatResource extends JsonResource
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
                'text' => $this->text,
                'user' => [
                    'id' => $this->user->id,
                    'name' => $this->user->getFullName()
                ],
                'created_at' => $this->created_at->format('H:i-s'),
                'is_outgoing' => $this->user->id === auth()->id()

            ]
        ];
    }

    public function withResponse(Request $request, \Illuminate\Http\JsonResponse $response)
    {
        $response->setStatusCode(201)
            ->setData($this->toArray($request));
    }
}
