<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class WorkShift extends Model
{
    protected $primaryKey = 'id';
    protected $table = 'work_shifts';
    public $timestamps = true;


    protected $fillable = [
        'start',
        'end',
        'active',
    ];

    protected $casts = [
        'start' => 'datetime',
        'end' => 'datetime',
        'active' => 'boolean',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'work_shift_users', 'work_shift_id', 'user_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
