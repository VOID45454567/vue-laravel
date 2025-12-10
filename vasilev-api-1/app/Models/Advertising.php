<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Advertising extends Model
{

    protected $primaryKey = 'id';

    protected $table = 'advertisings';

    public $timestamps = true;
    protected $fillable = [
        'title',
        'text',
        'from_date',
        'until_date',
        'user_id',
        'contractor_id'
    ];

    protected $casts = [
        'id' => 'int',
        'title' => 'string',
        'text' => 'string',
        'from_date' => 'datetime',
        'until_date' => 'datetime',
        'user_id' => 'integer',
        'contractor_id' => 'int'
    ];

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'advertising_tags', 'advertising_id', 'tag_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function contractor()
    {
        return $this->belongsTo(User::class, 'contractor_id');
    }
    public function responces()
    {
        return $this->hasMany(UserResponse::class, 'advertising_id');
    }

    public function images()
    {
        return $this->hasMany(Image::class, 'advertising_id');
    }
}
