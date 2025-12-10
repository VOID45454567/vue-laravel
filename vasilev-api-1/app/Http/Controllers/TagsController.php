<?php

namespace App\Http\Controllers;

use App\Http\Repositories\TagRepository;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\TagUpdateRequest;
use App\Http\Resources\DeleteTagResource;
use App\Http\Resources\GetAllTagResource;
use App\Http\Resources\UpdateTagResource;
use App\Http\Resources\CreateTagResource;
class TagsController extends Controller
{

    public function __construct(private readonly TagRepository $tags)
    {
    }
    public function index()
    {
        $tags = $this->tags->index();
        return GetAllTagResource::collection($tags);
    }

    public function store(StoreTagRequest $req)
    {

        $validated = $req->validated();

        $response = $this->tags->store($validated);

        return new CreateTagResource($response);
    }


    public function update($id, TagUpdateRequest $req)
    {
        $validated = $req->validated();
        return new UpdateTagResource($this->tags->update(intval($id), $validated));
    }

    public function delete($id)
    {
        return new DeleteTagResource($this->tags->delete(intval($id)));
    }
}
