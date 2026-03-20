<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductSize extends Model
{
    protected $fillable = [
        'product_id', 
        'name', 
        'price'
    ];

    // Quan hệ ngược lại với Product (nếu cần dùng sau này)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
