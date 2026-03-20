<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // 🔥 THÊM DÒNG NÀY: Xóa bảng cũ nếu lỡ có rồi (để tránh lỗi)
        Schema::dropIfExists('customers');

        // Sau đó mới tạo lại
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('phone')->unique(); // Số điện thoại là định danh
            $table->string('name');
            $table->integer('points')->default(0); // Điểm tích lũy
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
