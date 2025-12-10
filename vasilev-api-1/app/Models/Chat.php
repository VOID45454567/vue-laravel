<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $primary_key = 'id';

    protected $table = 'chats';

    public $timestamps = true;

    protected $fillable = [
        'text',
        'user_id',
        'response_id',
    ];

    protected $casts = [
        'text' => 'string',
        'user_id' => 'int',
        'response_id' => 'int',
    ];

    public function response()
    {
        return $this->belongsTo(UserResponse::class, 'response_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
