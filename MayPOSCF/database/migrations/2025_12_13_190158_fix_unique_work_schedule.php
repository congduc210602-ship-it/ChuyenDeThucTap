<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('work_schedules', function (Blueprint $table) {
            // 1. Xóa khóa ngoại trước (để giải phóng index)
            // Laravel thường đặt tên là work_schedules_shift_id_foreign
            $table->dropForeign(['shift_id']); 

            // 2. Bây giờ mới xóa được cái unique index cũ
            $table->dropUnique('work_schedules_shift_id_date_unique');

            // 3. Tạo lại khóa ngoại (Foreign Key)
            $table->foreign('shift_id')
                  ->references('id')
                  ->on('shifts')
                  ->onDelete('cascade'); // Hoặc restrict tùy logic cũ của bạn

            // 4. Tạo Unique Index MỚI (Cho phép 1 ca có nhiều người, nhưng 1 người không được trùng ca)
            $table->unique(['user_id', 'shift_id', 'date'], 'work_schedules_user_shift_date_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('work_schedules', function (Blueprint $table) {
            // Rollback: Xóa cái mới
            $table->dropUnique('work_schedules_user_shift_date_unique');

            // Xóa FK để khôi phục lại cái cũ
            $table->dropForeign(['shift_id']);

            // Khôi phục cái cũ (1 ca chỉ 1 người)
            $table->unique(['shift_id', 'date'], 'work_schedules_shift_id_date_unique');

            // Khôi phục FK
            $table->foreign('shift_id')
                  ->references('id')
                  ->on('shifts')
                  ->onDelete('cascade');
        });
    }
};