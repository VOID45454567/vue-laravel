<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $table = 'menu_items';
    protected $primaryKey = 'id';

    public $timestamps = true;
    protected $fillable = [
        'name',
        'price'
    ];

    protected $casts = [
        'name' => 'string',
        'price' => 'decimal:2'
    ];
}
