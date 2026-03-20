<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'check_in', 
        'check_out', 
        'hours_worked', 
        'salary'
    ];

    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
    ];

    // --- THÊM ĐOẠN NÀY ---
    public function user()
    {
        return $this->belongsTo(User::class); // Liên kết với bảng users
    }
}