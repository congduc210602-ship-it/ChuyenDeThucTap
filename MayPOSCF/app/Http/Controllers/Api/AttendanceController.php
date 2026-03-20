<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shift;
use App\Models\WorkSchedule;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    const HOURLY_RATE = 25000;
    const MAX_HOURS_PER_SHIFT = 15; // Giới hạn 1 ca tối đa 15 tiếng (để tránh lỗi quên checkout)

    /**
     * 1. LẤY DANH SÁCH CA
     */
    public function getShifts(Request $request)
    {
        $shifts = Shift::all();
        return response()->json($shifts);
    }

    /**
     * 2. NHÂN VIÊN ĐĂNG KÝ CA
     */
    public function registerShift(Request $request)
    {
        // ... (Giữ nguyên code cũ của bạn)
        $request->validate([
            'shift_id' => 'required|exists:shifts,id',
            'date'     => 'required|date|after_or_equal:today',
        ]);

        $userId = Auth::id();
        $myRegistration = WorkSchedule::where('user_id', $userId)
            ->where('shift_id', $request->shift_id)
            ->where('date', $request->date)
            ->first();

        if ($myRegistration) {
            $myRegistration->delete();
            return response()->json(['success' => true, 'message' => 'Đã hủy đăng ký ca này.']);
        }

        try {
            WorkSchedule::create([
                'user_id'  => $userId,
                'shift_id' => $request->shift_id,
                'date'     => $request->date,
                'status'   => 'pending',
            ]);
            return response()->json(['success' => true, 'message' => 'Đăng ký thành công, chờ duyệt.']);
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                return response()->json(['success' => false, 'message' => 'Lỗi: Bạn đã đăng ký ca này rồi!'], 400);
            }
            return response()->json(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()], 500);
        }
    }

    /**
     * 3. LẤY LỊCH SỬ ĐĂNG KÝ
     */
    public function getMySchedules(Request $request)
    {
        // ... (Giữ nguyên code cũ của bạn)
        $userId = Auth::id();
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();

        $schedules = WorkSchedule::with(['shift', 'user'])
            ->whereDate('date', '>=', $startOfMonth)
            ->orderBy('date', 'asc')
            ->get()
            ->map(function ($item) use ($userId) {
                return [
                    'id' => $item->id,
                    'shift_id' => $item->shift_id,
                    'shift_name' => $item->shift->name ?? '',
                    'start_time' => $item->shift->start_time ?? '',
                    'end_time' => $item->shift->end_time ?? '',
                    'status' => $item->status,
                    'date' => Carbon::parse($item->date)->format('Y-m-d'),
                    'user_id' => $item->user_id,
                    'user_name' => $item->user->name ?? 'Nhân viên',
                    'is_mine' => $item->user_id == $userId,
                ];
            });

        return response()->json($schedules);
    }

    /**
     * 4. CHECK-IN (ĐÃ SỬA LOGIC TỰ ĐỘNG CHỐT CA CŨ)
     */
    public function checkIn(Request $request)
    {
        $userId = $request->user_id;

        // Tìm ca chưa check-out gần nhất
        $ongoing = Attendance::where('user_id', $userId)->whereNull('check_out')->latest()->first();

        if ($ongoing) {
            $checkInTime = Carbon::parse($ongoing->check_in);
            $now = Carbon::now();

            // TRƯỜNG HỢP 1: Ca cũ cùng ngày với hôm nay -> Chặn lại (bắt check-out)
            if ($checkInTime->isSameDay($now)) {
                return response()->json(['success' => false, 'message' => 'Bạn đang trong ca làm việc, vui lòng Check-out trước!'], 400);
            }

            // TRƯỜNG HỢP 2: Ca cũ KHÁC ngày (Quên check-out hôm qua/hôm kia) -> Tự động chốt
            // Logic: Tự động cho check-out vào cuối ngày hôm đó (23:59:59)
            $autoOutTime = $checkInTime->copy()->endOfDay();

            // Tính toán lương cho ca bị quên
            $minutesWorked = $checkInTime->diffInMinutes($autoOutTime);
            $hoursWorked = round($minutesWorked / 60, 2);

            // Nếu > MAX_HOURS (ví dụ 15h) thì cắt xuống còn 8h (quy định phạt quên checkout)
            if ($hoursWorked > self::MAX_HOURS_PER_SHIFT) {
                $hoursWorked = 8; // Mặc định tính 8 tiếng nếu quên
            }

            $salary = $hoursWorked * self::HOURLY_RATE;

            // Cập nhật ca cũ
            $ongoing->update([
                'check_out'    => $autoOutTime,
                'hours_worked' => $hoursWorked,
                'salary'       => $salary,
                'note'         => 'Hệ thống tự động Check-out (Quên bấm)' // Ghi chú lại
            ]);
        }

        // Tạo lượt Check-in mới cho hiện tại
        Attendance::create([
            'user_id'  => $userId,
            'check_in' => Carbon::now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Check-in thành công!']);
    }

    /**
     * 5. CHECK-OUT (XỬ LÝ QUÊN CHECKOUT QUA ĐÊM)
     */
    public function checkOut(Request $request)
    {
        $userId = Auth::id();

        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập lại.'], 401);
        }

        // Tìm ca đang mở
        $attendance = Attendance::where('user_id', $userId)->whereNull('check_out')->latest()->first();

        if (!$attendance) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy lượt check-in!'], 404);
        }

        $checkInTime = Carbon::parse($attendance->check_in);
        $now = Carbon::now();

        // Tính tổng số giờ thực tế trôi qua (Ví dụ tối qua đến sáng nay là 14-15 tiếng)
        $realHours = $checkInTime->diffInHours($now);
        $minutesWorked = $checkInTime->diffInMinutes($now);
        $hoursWorked = round($minutesWorked / 60, 2);

        $note = null;
        $checkOutTime = $now;

        // 🔥 LOGIC XỬ LÝ QUÊN CHECKOUT (QUÁ 15 TIẾNG)
        if ($realHours >= self::MAX_HOURS_PER_SHIFT) {
            // Nếu quá 15 tiếng -> Coi như quên
            
            // Cách xử lý: Cắt xuống còn mức MAX (15h) hoặc mức chuẩn (8h) tùy bạn
            // Ở đây mình để 15h theo hằng số bạn khai báo
            $hoursWorked = self::MAX_HOURS_PER_SHIFT; 
            
            // Set giờ ra ảo để khớp với số giờ công (Check-in + 15 tiếng)
            $checkOutTime = $checkInTime->copy()->addHours($hoursWorked);
            
            $note = 'Hệ thống tự chốt (Do nhân viên quên Checkout quá 15h)';
        }

        $salary = $hoursWorked * self::HOURLY_RATE;

        $attendance->update([
            'check_out'    => $checkOutTime,
            'hours_worked' => $hoursWorked,
            'salary'       => $salary,
            'note'         => $note
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Check-out thành công!',
            'details' => [
                'hours'  => $hoursWorked,
                'salary' => number_format($salary) . ' VNĐ',
                'note'   => $note ? ' (Đã điều chỉnh do quên checkout)' : ''
            ]
        ]);
    }
}
