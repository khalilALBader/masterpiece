<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    /** @use HasFactory<\Database\Factories\StoreFactory> */
    use HasFactory;
    
    protected $fillable = [
        'seller_id', 
        'name', 
        'description', 
        'logo_url',
        'phone',
        'email',
        'facebook',
        'instagram',
        'whatsapp',
        'about_banner_img',
        'about_content',
        'mission_statement',
        'is_approved', // Added approval status
    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }
    
    public function products() 
    {
        return $this->hasMany(Product::class);
    }
    
    public function orders() 
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Scope to get only approved stores
     */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', 1);
    }

    /**
     * Scope to get only pending stores
     */
    public function scopePending($query)
    {
        return $query->where('is_approved', 0);
    }
}