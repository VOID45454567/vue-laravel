<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $table = 'images';
    protected $primaryKey = 'id';

    public $timestamps = false;
    protected $fillable = [
        'name',
        'description',
        'path',
        'advertising_id'
    ];

    protected $casts = [
        'name' => 'string',
        'description' => 'string',
        'path' => 'string',
        'advertising_id' => 'int'
    ];

    public function advertising()
    {
        return $this->belongsTo(Advertising::class, 'advertising_id');
    }
}
