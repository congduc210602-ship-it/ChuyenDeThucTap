<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    use HasFactory;

    // $fillable chỉ cần chứa các trường bạn muốn gán giá trị hàng loạt (mass assignment)
    protected $fillable = ['name', 'status'];

    // Nếu bạn muốn định nghĩa quan hệ ngược lại (1 Bàn có nhiều Đơn hàng)
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
