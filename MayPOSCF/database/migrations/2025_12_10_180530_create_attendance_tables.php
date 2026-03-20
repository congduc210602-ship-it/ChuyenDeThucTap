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
    // 1. Bảng Ca làm việc (Cấu hình)
    Schema::create('shifts', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // VD: Ca Sáng, Ca Chiều
        $table->time('start_time'); // 07:00
        $table->time('end_time');   // 12:00
        $table->timestamps();
    });

    // 2. Bảng Đăng ký lịch làm
    Schema::create('work_schedules', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users'); // Nhân viên
        $table->foreignId('shift_id')->constrained('shifts'); // Ca nào
        $table->date('date'); // Ngày làm việc
        $table->timestamps();

        // Ràng buộc: Một ca trong 1 ngày chỉ có 1 người được đăng ký
        $table->unique(['shift_id', 'date']); 
    });

    // 3. Bảng Chấm công thực tế
    Schema::create('attendances', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users');
        $table->dateTime('check_in')->nullable();
        $table->dateTime('check_out')->nullable();
        $table->double('hours_worked', 8, 2)->default(0); // Số giờ làm
        $table->decimal('salary', 10, 2)->default(0); // Lương nhận được (hours * 25k)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_tables');
    }
};
