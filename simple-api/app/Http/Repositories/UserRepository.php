<?php

namespace App\Http\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserRepository
{
    public function index(): Collection
    {
        return User::all();
    }
    public function store(array $data): User
    {
        $newUser = User::create($data);
        return $newUser->refresh();
    }

    public function update(int $id, array $data): User
    {
        $user = User::find($id);
        $user->update($data);
        return $user;
    }

    public function getByLogin(string $login)
    {
        return User::where('login', $login)->first();
    }
}
