<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdvertisingTag extends Model
{
    protected $table = 'advertising_tags';

    public $timestamps = false;

    protected $fillable = [
        'advertising_id',
        'tag_id',
    ];

    protected $casts = [
        'advertising_id' => 'int',
        'tag_id' => 'int'
    ];

    public function avertising()
    {
        return $this->belongsTo(Advertising::class, 'advertising_id');
    }

    public function tag()
    {
        return $this->belongsTo(Tag::class, 'tag_id');
    }
}
