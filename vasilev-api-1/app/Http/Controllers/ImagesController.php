<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddImageRequest;
use App\Http\Resources\StoreImageResource;
use App\Http\Repositories\ImagesRepository;
use Illuminate\Http\Request;

class ImagesController extends Controller
{
    public function __construct(
        private readonly ImagesRepository $images
    ) {

    }

    public function store(AddImageRequest $req)
    {
        $validated = $req->validated();
        $file = $req->file('photo');


        $path = $file->store('images', 'public');

        $dataToSave = [
            'name' => 'ads/image/' . $req['adsId'],
            'description' => 'description',
            'path' => $path,
            'advertising_id' => $req['adsId']
        ];

        $uploadedFile = $this->images->store($dataToSave);

        return new StoreImageResource($uploadedFile);
    }
}
