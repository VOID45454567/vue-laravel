<?php

namespace App\Http\Controllers;

use App\Http\Repositories\UserRepository;
use App\Http\Requests\SingupRequest;
use App\Http\Resources\GetAllUsersResource;

class UserController extends Controller
{
    public function __construct(
        private readonly UserRepository $users
    ) {
    }

    public function index()
    {
        return GetAllUsersResource::collection($this->users->index());
    }

}
