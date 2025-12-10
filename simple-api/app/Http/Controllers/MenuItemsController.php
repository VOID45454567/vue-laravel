<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateMenuItemRequest;
use App\Models\MenuItem;

class MenuItemsController extends Controller
{
    public function store(CreateMenuItemRequest $req)
    {
        $newItem = MenuItem::create($req->validated());

        return response()->json([
            'id' => $newItem->id,
            'name' => $newItem->name,
            'price' => $newItem->price
        ], 201);
    }
}
