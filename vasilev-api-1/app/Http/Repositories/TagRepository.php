<?php

namespace App\Http\Repositories;

use App\Models\Tag;

class TagRepository
{
    public function index()
    {
        return Tag::all();
    }

    public function show(int $id)
    {
        return Tag::find($id)->get();
    }

    public function store(array $data): Tag
    {
        return Tag::create(['name' => $data['name']]);
    }

    public function update(int $id, array $data)
    {
        $updated = Tag::find($id);

        $updated->update($data);

        return $updated;
    }

    public function delete($id)
    {
        $existingTag = Tag::find($id);

        $existingTag->delete();
    }
}