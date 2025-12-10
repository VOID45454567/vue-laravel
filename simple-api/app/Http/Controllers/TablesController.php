<?php

namespace App\Http\Controllers;

use App\Http\Repositories\TablesRepository;
use App\Http\Requests\CreateTableRequest;
use Request;

class TablesController extends Controller
{
    public function __construct(
        private readonly TablesRepository $tables
    ) {
    }

    public function store(CreateTableRequest $req)
    {
        $validated = $req->validated();

        $table = $this->tables->store($validated['name']);

        return response()->json(
            [
                'data' => [
                    'id' => $table->id,
                    'name' => $table->name
                ]
            ],
            201
        );
    }
}
