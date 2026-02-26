<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Merchant extends Authenticatable
{
    protected $fillable = [
        'name', 'email', 'password', 'company_name', 'address', 'phone', 'description'
    ];

    protected $hidden = ['password'];

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
