<?php

namespace App\Http\Repositories;

use App\Models\Image;

class ImagesRepository
{
    public function store(array $imageData)
    {
        return Image::create($imageData);
    }
}