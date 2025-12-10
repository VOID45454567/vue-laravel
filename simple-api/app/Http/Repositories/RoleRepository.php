<?php

namespace App\Http\Repositories;

use App\Models\Role;

class RoleRepository
{
    public function store($name)
    {
        return Role::create([
            'name' => $name,
        ]);
    }
}
