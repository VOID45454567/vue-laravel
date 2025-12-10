<?php

namespace App\Http\Repositories;

use App\Models\Advertising;
use Illuminate\Support\Facades\Storage;

class AdvertisingsRepository
{
    public function index()
    {
        return Advertising::all();
    }

    public function show(int $id)
    {
        return Advertising::with(['responces', 'images'])->where('id', $id)->first();
    }

    public function store(array $data)
    {
        $newAds = Advertising::create([
            'title' => $data['title'],
            'text' => $data['text'],
            'from_date' => $data['fromDate'],
            'until_date' => $data['untilDate'],
            'user_id' => (int) $data['userId'],
        ]);

        $newAds->tags()->attach($data['tags']);
        return $newAds;
    }

    public function getByUserId($id)
    {
        return Advertising::whereUserId($id)->with('responces')->get();
    }

    public function update(int $id, array $data)
    {
        $ads = Advertising::find($id);

        $ads->update($data);

        if (isset($data['tags'])) {
            $ads->tags()->sync($data['tags']);
        }
        return $ads->with('contractor')->get();
    }

    public function delete(int $id)
    {

        $deleting = Advertising::with('images')->find($id);


        foreach ($deleting->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $deleting->delete();
    }
}