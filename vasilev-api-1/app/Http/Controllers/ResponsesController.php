<?php

namespace App\Http\Controllers;

use App\Http\Repositories\ResponsesRepository;
use App\Http\Requests\StoreUserResponseRequest;
use App\Http\Resources\CreateUserResponseResource;
use App\Http\Resources\GetMyResponcesResource;

class ResponsesController extends Controller
{
    public function __construct(
        private readonly ResponsesRepository $responses
    ) {
    }

    // public function index()
    // {
    //     return $this->responses->index()->toJson();
    // }

    public function show($id)
    {
        return $this->responses->show(intval($id))->toJson();
    }

    public function store(StoreUserResponseRequest $request)
    {
        $validated = $request->validated();
        $response = $this->responses->store($validated);
        return new CreateUserResponseResource($response);
    }

    public function getMyResponces()
    {
        $user = auth('sanctum')->user();
        $responces = $this->responses->getMyResponces($user->id);
        return GetMyResponcesResource::collection($responces);
    }

    public function getAdsResponces($id)
    {
        return $this->responses->getAdsResponces($id)->toJson();
    }
}
