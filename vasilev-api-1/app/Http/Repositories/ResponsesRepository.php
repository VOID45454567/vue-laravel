<?php

namespace App\Http\Repositories;

use App\Models\Advertising;
use App\Models\UserResponse;


class ResponsesRepository
{

    public function show(int $id)
    {
        return UserResponse::whereId($id)->with(['user', 'advertising'])->get();
    }

    public function store(array $data): UserResponse
    {
        return UserResponse::create([
            'advertising_id' => $data['advertisingId'],
            'price' => $data['price'],
            'user_id' => $data['userId'],
            'marked' => true,
        ]);
    }

    public function getMyResponces($userId)
    {
        $advertising = Advertising::whereUserId($userId)
            ->with(['responces', 'responces.user'])->get();
        $responces = UserResponse::whereUserId($userId)->with('advertising')->get();
        if ($advertising->count() !== 0 && $responces->count() !== 0) {
            return [
                $advertising,
                $responces
            ];
        }
        if ($advertising->count() === 0) {
            return $responces;
        }
        return $advertising;
    }

    public function getAdsResponces($id)
    {
        $responces = UserResponse::whereAdvertisingId($id)->get();
        return $responces;
    }


}