<?php

namespace App\Http\Controllers;

use App\Http\Repositories\AdvertisingsRepository;
use App\Http\Requests\StoreAdvertisingRequest;
use App\Http\Requests\UpdateAdvertisingRequest;
use App\Http\Resources\CreateADSResource;
use App\Http\Resources\DeleteADSResource;
use App\Http\Resources\GetAllADSResource;
use App\Http\Resources\GetOneADSResource;
use App\Http\Resources\UpdateADSResource;

class AdvertisignsController extends Controller
{
    public function __construct(
        private readonly AdvertisingsRepository $ads
    ) {
    }
    public function index()
    {
        return GetAllADSResource::collection($this->ads->index());
    }
    public function show($id)
    {
        $ads = $this->ads->show(intval($id));
        if ($ads->images) {
            $ads->images->map(function ($image) {
                $image->path = asset('storage/' . $image->path);
                return $image;
            });
        }
        return new GetOneADSResource($ads);
    }

    public function store(StoreAdvertisingRequest $req)
    {
        $validated = $req->validated();
        $newAds = $this->ads->store($validated);
        return new CreateADSResource($newAds);
    }


    public function update(string $id, UpdateAdvertisingRequest $req)
    {
        $validated = $req->validated();
        return $this->ads->update($id, $validated)->toJson();

    }
    public function delete(string $id)
    {
        return new DeleteADSResource($this->ads->delete($id));
    }

    public function getUserAds()
    {
        $user = auth('sanctum')->user();
        $userAds = $this->ads->getByUserId($user->id);

        return GetAllADSResource::collection($userAds);
    }
}
