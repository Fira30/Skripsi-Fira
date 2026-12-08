<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    public function murid()
    {
        return $this->hasOne(Murid::class);
    }

    public function guru()
    {
        return $this->hasOne(Guru::class);
    }
}
