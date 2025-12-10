<?php

namespace App\Http\Repositories;
use App\Models\User;
use Hash;

class UserRepository
{
    public function index()
    {
        return User::all();
    }

    public function show(int $id)
    {
        return User::firstWhere('id', $id);
    }


    public function store(array $req)
    {
        return User::create([
            'first_name' => $req['firstName'],
            'last_name' => $req['lastName'],
            'email' => $req['email'],
            'mid_name' => $req['midName'],
            'password' => Hash::make($req['password']),
            'role' => 'USER'
        ]);
    }

    public function update(int $id, array $data)
    {
        return User::find($id)
            ->update($data);
    }

    public function delete(int $id)
    {
        return User::find($id)
            ->delete();
    }

    public function findByEmail(string $email)
    {
        return User::firstWhere('email', $email);
    }
}