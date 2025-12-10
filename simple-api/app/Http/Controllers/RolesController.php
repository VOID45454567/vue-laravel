<?php

namespace App\Http\Controllers;

use App\Http\Repositories\RoleRepository;
use App\Http\Requests\CreateRoleRequest;
use App\Http\Resources\CreateRoleResource;

class RolesController extends Controller
{
    public function __construct(
        private readonly RoleRepository $roles
    ) {
    }

    public function store(CreateRoleRequest $req)
    {
        $validated = $req->validated();

        $role = $this->roles->store($validated['name']);

        return new CreateRoleResource($role);
    }
}
