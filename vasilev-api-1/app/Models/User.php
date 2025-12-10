<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'mid_name',
        'email',
        'password',
        'role',
    ];

    protected $primary_key = 'id';
    protected $table = 'users';
    public $timestamps = true;


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];


    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'first_name' => 'string',
            'last_name' => 'string',
            'mid_name' => 'string',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => 'string'
        ];
    }


    public function advertising()
    {
        return $this->hasMany(Advertising::class, 'user_id');
    }

    public function contractor()
    {
        return $this->hasMany(Advertising::class, 'contractor_id');
    }

    public function isAdmin()
    {
        return $this->role === 'ADMIN';
    }

    public function chat()
    {
        return $this->hasMany(Chat::class, 'user_id');
    }

    public function response()
    {
        return $this->hasMany(UserResponse::class, 'user_id');
    }

    public function getFullName()
    {
        return trim(implode(' ', array_filter([
            $this->first_name,
            $this->last_name,
            $this->mid_name
        ])));
    }

    public function hasRole(string $role)
    {
        return $this->role === $role;
    }

    // public function token()
    // {
    //     return $this->BelongsTo(PersonalAccessToken::class, '');
    // }
}
