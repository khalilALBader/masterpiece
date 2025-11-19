<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Seller extends Authenticatable
{
    use HasFactory, Notifiable;
    
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'is_approved'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function stores()
    {
        return $this->hasMany(Store::class);
    }

    public function products()
{
    return $this->hasMany(Product::class);
}

// app/Models/Product.php
public function store()
{
    return $this->belongsTo(Store::class);
}

public function category()
{
    return $this->belongsTo(category::class);
}
public function imgs()
{
    return $this->hasMany(Img::class);
}


}