<?php

namespace App\Http\Controllers;

use App\Http\Repositories\UserRepository;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\SingupRequest;
use App\Http\Resources\SingupResource;
use Hash;
use App\Http\Resources\ErrorResource;
use App\Http\Resources\LoginResource;
use Illuminate\Http\Request;
class AuthController extends Controller
{
    public function __construct(
        private readonly UserRepository $users,
    ) {
    }
    public function singup(SingupRequest $req)
    {
        $validated = $req->validated();

        $file = $req->file('avatar');

        if ($file) {
            $imagePath = $file->store(
                'uploads/avatars',
                'public'
            );

            $validated['avatar'] = $imagePath;
        }

        $newUser = $this->users->store($validated);

        $token = $newUser->createToken('auth_token')->plainTextToken;

        return new SingupResource($newUser);
    }

    public function login(LoginRequest $req)
    {
        $validated = $req->validated();

        // dd($validated);
        $user = $this->users->getByLogin($validated['login']);

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return new ErrorResource(401, 'Неверные учетные данные');
        }

        $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return new LoginResource($token);
    }

    public function logout(Request $req)
    {
        $req->user()->currentAccessToken()->delete();
    }
}
