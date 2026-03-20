<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $invoice_code
 * @property float $total_amount
 * @property string $status
 * @property string $payment_method
 * @property int|null $user_id
 * @property int|null $customer_id
 * @property int|null $table_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * * // Định nghĩa quan hệ để IDE hiểu
 * @property-read \App\Models\Table|null $table
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\OrderDetail[] $details
 */
class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_code', 
        'total_amount',
        'discount_amount',
        'coupon_code',
        'status', 
        'payment_method', 
        'user_id', 
        'customer_id', 
        'table_id',
        'customer_id'
    ];

    // Quan hệ: 1 Đơn hàng có nhiều Chi tiết
    public function details()
    {
        return $this->hasMany(OrderDetail::class, 'order_id');
    }

    // Quan hệ: 1 Đơn hàng thuộc về 1 Bàn
    public function table()
    {
        return $this->belongsTo(Table::class, 'table_id');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // --- 2. THÊM HÀM NÀY ĐỂ FIX LỖI 500 ---
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}