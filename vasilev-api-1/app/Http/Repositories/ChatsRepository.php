<?php

namespace App\Http\Repositories;

use App\Models\Chat;
use App\Models\UserResponse;

class ChatsRepository
{
    public function index()
    {
        return Chat::all();
    }

    public function store(array $data)
    {
        return Chat::create([
            'text' => $data['text'],
            'user_id' => $data['userId'],
            'response_id' => $data['responseId']
        ]);
    }

    public function messages($responseId)
    {
        $response = UserResponse::whereId($responseId)->with('chatMessages.user')->get();
        return $response;
    }
}