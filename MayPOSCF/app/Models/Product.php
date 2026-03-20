<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Khai báo các cột được phép gán dữ liệu hàng loạt (Mass Assignment)
    protected $fillable = [
        'name',
        'price',
        'image',
        'category_id', // Sau này nếu có thêm danh mục thì thêm vào đây
        // 'description',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function sizes()
    {
        return $this->hasMany(ProductSize::class);
    }

    public function coupons()
    {
        return $this->belongsToMany(Coupon::class, 'coupon_product');
    }
}
