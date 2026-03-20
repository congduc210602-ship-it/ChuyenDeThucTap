<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code', 'percent', 'quantity', 'expires_at'];

    protected $casts = [
        'expires_at' => 'date',
    ];

    // Quan hệ: Mã giảm giá áp dụng cho những sản phẩm nào
    public function products()
    {
        return $this->belongsToMany(Product::class, 'coupon_product');
    }
}
