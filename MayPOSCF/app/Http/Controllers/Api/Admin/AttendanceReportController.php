<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WorkSchedule;
use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;

class AttendanceReportController extends Controller
{
    const HOURLY_RATE = 25000;

    /**
     * 1. LẤY LỊCH LÀM VIỆC (Calendar View)
     */
    public function getMonthlySchedule(Request $request)
    {
        $month = $request->input('month', date('n'));
        $year  = $request->input('year', date('Y'));

        $startOfMonth = Carbon::create($year, $month, 1)->startOfDay();
        $endOfMonth   = Carbon::create($year, $month, 1)->endOfMonth()->endOfDay();

        $schedules = WorkSchedule::with(['user', 'shift'])
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->where('status', 'approved') // Chỉ lấy ca đã duyệt
            ->orderBy('date')
            ->get();

        $calendarData = $schedules->groupBy(function ($item) {
            return $item->date->format('Y-m-d');
        })->map(function ($items) {
            return $items->map(function ($item) {
                return [
                    'id'         => $item->id,
                    'shift_name' => $item->shift->name,
                    'time_range' => substr($item->shift->start_time, 0, 5) . ' - ' . substr($item->shift->end_time, 0, 5),
                    'staff_name' => $item->user->name,
                    'staff_id'   => $item->user->id,
                ];
            });
        });

        return view('admin.attendance.schedule', compact('calendarData', 'month', 'year'));
    }

    /**
     * 2. BÁO CÁO CHẤM CÔNG & TÍNH LƯƠNG
     */
    public function getAttendanceReport(Request $request)
    {
        $start  = $request->input('start', date('Y-m-01'));
        $end    = $request->input('end', date('Y-m-d'));
        $userId = $request->input('user_id');

        $query = Attendance::with('user:id,name')
            ->whereNotNull('check_out')
            ->whereDate('check_in', '>=', $start)
            ->whereDate('check_out', '<=', $end)
            ->orderBy('check_in', 'desc');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $records = $query->get();

        $totalHours  = $records->sum('hours_worked');
        $totalSalary = $records->sum('salary');
        $staffCount  = $userId ? 1 : $records->unique('user_id')->count();

        $summary = [
            'total_hours'  => round($totalHours, 2),
            'total_salary' => $totalSalary,
            'staff_count'  => $staffCount
        ];

        $users = User::where('role', '!=', 'admin')->get();

        return view('admin.attendance.report', compact('records', 'summary', 'users', 'start', 'end', 'userId'));
    }

    /**
     * 3. TRANG DUYỆT CA (Pending View)
     */
    public function showPendingRequests()
    {
        $pendingShifts = WorkSchedule::with(['user', 'shift'])
            ->where('status', 'pending')
            ->orderBy('date', 'asc')
            ->get();

        return view('admin.attendance.pending', compact('pendingShifts'));
    }

    /**
     * 4. HÀNH ĐỘNG: DUYỆT CA
     */
    public function approveRequest($id)
    {
        $schedule = WorkSchedule::find($id); // Dùng find để tránh lỗi 404 nếu lỡ tay bấm 2 lần

        if (!$schedule) {
            return back()->with('error', 'Dữ liệu không tồn tại hoặc đã bị xóa.');
        }

        // Kiểm tra trùng ca (Logic cũ của bạn - Giữ nguyên nếu muốn 1 ca chỉ 1 người)
        $exists = WorkSchedule::where('shift_id', $schedule->shift_id)
            ->where('date', $schedule->date)
            ->where('status', 'approved')
            ->exists();

        if ($exists) {
            return back()->with('error', 'Ca này đã có người khác được duyệt rồi!');
        }

        $schedule->update(['status' => 'approved']);
        return back()->with('success', 'Đã duyệt ca làm việc thành công!');
    }

    /**
     * 5. HÀNH ĐỘNG: TỪ CHỐI CA (ĐÃ SỬA LOGIC)
     * Logic mới: Xóa hẳn bản ghi khỏi database để giải phóng slot
     */
    public function rejectRequest($id)
    {
        $schedule = WorkSchedule::find($id);

        if ($schedule) {
            // 🔥 THAY ĐỔI QUAN TRỌNG Ở ĐÂY:
            // Thay vì update status='rejected', ta dùng delete()
            $schedule->delete();

            return back()->with('success', 'Đã từ chối và hủy slot đăng ký thành công.');
        }

        return back()->with('error', 'Không tìm thấy dữ liệu.');
    }

    // API lấy user
    public function getUsers()
    {
        $users = User::select('id', 'name', 'email')->where('role', '!=', 'admin')->get();
        return response()->json($users);
    }
}