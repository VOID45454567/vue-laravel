<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetAllMessagesForChatResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // dd($this->resource);
        return [
            'messages' => $this->chatMessages->map(function ($message) {
                return [
                    'id' => $message->id,
                    'text' => $message->text,
                    'user' => [
                        'name' => $message->user->getFullName(),
                        'id' => $message->user->id
                    ],
                    'created_at' => $message->created_at->format('H:i:s'),
                    'is_outgoing' => $message->user_id === auth()->id()
                ];
            }),
            'response' => [
                'id' => $this->id,
                'price' => $this->price,
                'user' => [
                    'id' => $this->user->id,
                    'name' => $this->user->getFullName()
                ],
                'advertising' => [
                    'id' => $this->advertising->id ?? null,
                    'title' => $this->advertising->title ?? null,
                    'contractor_id' => $this->advertising->contractor_id
                ]
            ]
        ];
    }

    public function withResponse($request, $response)
    {
        $response->setStatusCode(200);
    }
}