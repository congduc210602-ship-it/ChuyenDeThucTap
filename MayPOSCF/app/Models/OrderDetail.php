<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
        'product_name',
        'product_image',
        'size',
        'toppings',
        'status',
        'options'
    ];

    protected $casts = [
        'options' => 'array', // Tự động chuyển JSON sang Mảng khi lấy ra
    ];

    // Quan hệ: Chi tiết này thuộc về đơn hàng nào
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Quan hệ: Chi tiết này là của sản phẩm nào (để lấy ảnh, tên gốc nếu cần)
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
