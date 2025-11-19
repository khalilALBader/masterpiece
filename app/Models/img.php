<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class img extends Model
{
    protected $fillable = [
        'seller_id',
        'product_id',
        'img_url',
    ];

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
