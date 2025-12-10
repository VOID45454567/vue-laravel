<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $table = 'tags';

    protected $primaryKey = 'id';
    public $timestamps = true;
    protected $fillable = [
        'name'
    ];

    protected $casts = [
        'name' => 'string'
    ];

    public function Advertisings()
    {
        return $this->belongsToMany(Advertising::class, 'advertising_tags', 'tag_id', 'advertising_id');
    }
}
