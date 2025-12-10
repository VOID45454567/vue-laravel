<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserResponse extends Model
{
    protected $table = 'responses';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'price',
        'user_id',
        'advertising_id',
        'marked'
    ];

    protected $casts = [
        'id' => 'int',
        'price' => 'decimal:2',
        'user_id' => 'int',
        'advertising_id' => 'int',
        'marked' => 'boolean'
    ];


    public function advertising()
    {
        return $this->belongsTo(Advertising::class, 'advertising_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function chatMessages()
    {
        return $this->hasMany(Chat::class, 'response_id');
    }
}
