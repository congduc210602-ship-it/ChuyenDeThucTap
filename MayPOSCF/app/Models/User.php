<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject; // <--- 1. Import JWT

// 2. Thêm "implements JWTSubject"
class User extends Authenticatable implements JWTSubject
{
    const ROLE_ADMIN = 'admin';
    const ROLE_STAFF = 'staff';
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // --- 3. THÊM 2 HÀM CẤU HÌNH JWT ---

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [
            'role' => $this->role, // Lưu quyền vào token để tiện check
            'name' => $this->name, // Nên thêm name vào token để App hiển thị luôn, đỡ phải gọi API lấy info
            'id'   => $this->id
        ];
    }
}
