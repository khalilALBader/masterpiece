<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    /** @use HasFactory<\Database\Factories\SubscriptionFactory> */
    use HasFactory;
    protected $fillable = ['seller_id', 'subscription_type_id', 'start_date', 'end_date', 'status'];

    public function seller() {
        return $this->belongsTo(Seller::class);
    }
    
    public function subscriptionType() {
        return $this->belongsTo(SubscriptionType::class);
    }
    
}
