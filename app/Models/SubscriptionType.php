<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionType extends Model
{
    /** @use HasFactory<\Database\Factories\SubscriptionTypeFactory> */
    use HasFactory;
    protected $fillable = ['name', 'price', 'duration_days'];

    public function subscriptions() {
        return $this->hasMany(Subscription::class);
    }

    
}
