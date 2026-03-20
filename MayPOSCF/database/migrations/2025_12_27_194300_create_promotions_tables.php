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
        // 1. Bảng lưu chương trình khuyến mãi
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // VD: "Khai trương", "Tết 2025"
            $table->integer('percent'); // VD: 20
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->boolean('is_active')->default(true); // Tắt/Mở thủ công
            $table->timestamps();
        });

        // 2. Bảng trung gian: 1 Chương trình giảm cho nhiều món
        Schema::create('promotion_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promotion_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('promotion_product');
        Schema::dropIfExists('promotions');
    }
};
