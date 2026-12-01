<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'username',
        'full_name',
        'password',
        'avatar',
        'created_at',
    ];

    public $timestamps = false;

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
        'created_at' => 'datetime',
    ];

    public function sales()
    {
        return $this->hasMany(Sale::class, 'sold_by');
    }
}
