<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name', 
        'description', 
        'price', 
        'category_id', 
        'seller_id', 
        'store_id', 
        'image_url',
        'sku' // إضافة sku إذا كنت تستخدمها
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Accessor للحصول على مسار الصورة الكامل
    public function getImagePathAttribute()
    {
        if ($this->image_url) {
            // إذا كان المسار يبدأ بـ http أو https (رابط خارجي)
            if (str_starts_with($this->image_url, 'http')) {
                return $this->image_url;
            }
            // إذا كان مسار محلي
            return asset('storage/' . $this->image_url);
        }
        return asset('images/product-placeholder.jpg');
    }

    // Accessor بديل للـ image (للتوافق مع الـ view)
    public function getImageAttribute()
    {
        return $this->image_path; // استخدام الـ accessor أعلاه
    }

    // دالة للتحقق من وجود الصورة
    public function hasImage()
    {
        return !empty($this->image_url);
    }
}