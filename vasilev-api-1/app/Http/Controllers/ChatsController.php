<?php

namespace App\Http\Controllers;

use App\Http\Repositories\ChatsRepository;
use App\Http\Requests\StoreChatRequest;
use App\Http\Resources\GetAllMessagesForChatResource;
use App\Http\Resources\NewMessageForChatResource;

class ChatsController extends Controller
{
    public function __construct(private readonly ChatsRepository $chats)
    {
    }

    public function index()
    {
        return $this->chats->index()->toJson();
    }

    // public function show($id)
    // {
    //     return $this->chats->show(intval($id))->toJson();
    // }

    public function store(StoreChatRequest $req)
    {
        $validated = $req->validated();
        $user = auth('sanctum')->user();
        $newMessage = $this->chats->store([...$validated, 'userId' => $user->id]);
        return new NewMessageForChatResource($newMessage);
    }

    public function getMyChats()
    {
        $user = auth('sanctum')->user();
    }

    public function getMessages($responseId)
    {
        $messages = $this->chats->messages($responseId);
        return GetAllMessagesForChatResource::collection($messages);
    }
}
