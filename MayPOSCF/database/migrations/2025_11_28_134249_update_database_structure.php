<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Cập nhật bảng USERS (Thêm phân quyền)
        Schema::table('users', function (Blueprint $table) {
            // Thêm role nếu chưa có
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('staff'); // 'admin' hoặc 'staff'
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });

        // 2. Tạo bảng CUSTOMERS (Khách hàng)
        if (!Schema::hasTable('customers')) {
            Schema::create('customers', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('phone')->unique(); // Số điện thoại là duy nhất
                $table->integer('points')->default(0); // Điểm tích lũy
                $table->timestamps();
            });
        }

        // 3. Cập nhật bảng ORDERS (Thêm liên kết khách hàng)
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'customer_id')) {
                $table->unsignedBigInteger('customer_id')->nullable()->after('user_id');
                // Khóa ngoại (Optional: để nullable vì có thể khách vãng lai không cần lưu)
                // $table->foreign('customer_id')->references('id')->on('customers'); 
            }
        });
    }

    public function down(): void
    {
        // Xóa các cột/bảng nếu revert
        Schema::dropIfExists('customers');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active']);
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('customer_id');
        });
    }
};