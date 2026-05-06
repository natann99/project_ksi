<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail; // ← pastikan ini ada
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail // ← tambahkan ini
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // ← ini yang handle hash otomatis
        ];
    }
}