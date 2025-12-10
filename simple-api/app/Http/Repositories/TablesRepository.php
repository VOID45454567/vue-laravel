<?php

namespace App\Http\Repositories;

use App\Models\Table;

class TablesRepository
{
    public function store(string $name)
    {
        return Table::create([
            'name' => $name
        ]);
    }
}