<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

class Admin extends Authenticatable
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'name',
        'email',
        'password',
        'phone',
    ];

    protected $hidden = [
        'password',
        'phone',
    ];

    protected static function booted()
    {
        static::creating(function ($admin) {
            if (!$admin->id) {
                $admin->id = (string) Str::uuid();
            }
        });
    }
}
