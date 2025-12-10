<?php

namespace App\Http\Controllers;

use App\Http\Repositories\UserRepository;
use \Illuminate\Http\Request;

class UsersController extends Controller
{
    public function __construct(
        private readonly UserRepository $users
    ) {

    }

    public function show($id)
    {
        $user = $this->users->show(intval($id));
        if ($user === null) {
            return response()->json(['message' => 'Пользователь с ID ' . $id . ' не найденн'], 404);
        }

        return $user->toJson();
    }



}
