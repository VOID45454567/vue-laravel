<?php

namespace App\Http\Controllers;

use App\Http\Repositories\UserRepository;
use App\Http\Requests\SingupRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\ErrorResource;
use App\Http\Resources\LoginResourse;
use App\Http\Resources\SignupResourse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private readonly UserRepository $users)
    {
    }

    public function signup(SingupRequest $req)
    {
        $validated = $req->validated();

        $existingUser = $this->users->findByEmail($validated['email']);

        if ($existingUser) {
            return new ErrorResource(409, 'Пользователь уже существует');
        }

        $newUser = $this->users->store($validated);


        return new SignupResourse($newUser);
    }

    public function login(LoginRequest $req)
    {
        $validated = $req->validated();

        $user = $this->users->findByEmail($validated['email']);

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return new ErrorResource(401, 'Неверные учетные данные');
        }

        $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return new LoginResourse($token);
    }

    public function logout(Request $req)
    {
        try {
            $req->user()->currentAccessToken()->delete();

            return response()->json([
                'message' => 'Успешный выход'
            ]);
        } catch (\Exception $e) {
            return new ErrorResource(500, 'Ошибка при выходе');
        }
    }
    public function getMe()
    {
        $userId = auth('sanctum')->user()->id;
        $user = $this->users->show($userId);

        return $user->toJson();
    }
}