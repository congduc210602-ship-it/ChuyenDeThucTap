<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code')->unique(); // Mã hóa đơn
            $table->decimal('total_amount', 12, 2);   // Tổng tiền
            $table->string('status')->default('pending'); // Trạng thái: pending, completed, cancelled
            $table->string('payment_method')->default('cash');
            
            // Liên kết với nhân viên (Để nullable tránh lỗi nếu xóa nhân viên)
            $table->unsignedBigInteger('user_id')->nullable(); 
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};