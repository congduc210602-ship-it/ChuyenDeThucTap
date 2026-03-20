<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Events\OrderUpdated;

// Import Controllers
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\Admin\AttendanceReportController;
use App\Http\Controllers\Api\PaymentController;

// Import Models
use App\Models\Topping;
use App\Models\Table;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- 1. PUBLIC ROUTES (Dữ liệu chung, Realtime, Login) ---

// Đăng nhập
Route::post('/login', [AuthController::class, 'login']);

// Lấy dữ liệu Menu (Public để App dễ gọi)
Route::get('/products', [ProductController::class, 'index']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/toppings', function () {
    return response()->json(Topping::all());
});
Route::get('/tables', function () {
    return response()->json(Table::orderBy('name')->get());
});

// API Sync giỏ hàng sang màn hình khách (Pusher)
Route::post('/update-cart', function (Request $request) {
    $cart = $request->input('cart');
    $discount = $request->input('discount', 0);
    broadcast(new OrderUpdated($cart, $discount));
    return response()->json(['success' => true]);
});

// Cập nhật trạng thái đơn hàng (Bếp -> App)
Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus']);
Route::post('/order-details/{id}/status', [OrderController::class, 'updateItemStatus']);
Route::post('/orders/{id}/clear-table', [OrderController::class, 'clearTable']);

// --- ROUTE VNPAY (QUAN TRỌNG) ---
// 1. Tạo link thanh toán (App gọi) - Tạm để public cho dễ test, hoặc cho vào auth nếu token đã chuẩn
Route::post('/payment/vnpay', [PaymentController::class, 'createPaymentUrl']);

// 2. Nhận kết quả từ VNPay (VNPay gọi về)
Route::get('/payment/vnpay-return', [PaymentController::class, 'vnpayReturn']);

// --- 2. PROTECTED ROUTES (Yêu cầu Token JWT) ---
// 👇👇👇 QUAN TRỌNG: Tất cả route cần biết "Ai đang đăng nhập" phải nằm trong nhóm này 👇👇👇
Route::middleware('auth:api')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Nghiệp vụ Bán hàng
    Route::post('/checkout', [OrderController::class, 'store']);
    Route::post('/payment/request-qr', [OrderController::class, 'requestQr']);

    // Lịch sử đơn hàng
    Route::get('/orders/today', [OrderController::class, 'getTodayOrders']);

    //Mã giảm
    Route::post('/check-coupon', [App\Http\Controllers\Api\CouponController::class, 'checkCoupon']);

    // Khách hàng thân thiết
    Route::post('/customers/search', [App\Http\Controllers\Api\CustomerController::class, 'search']);
    Route::post('/customers', [App\Http\Controllers\Api\CustomerController::class, 'store']);
    Route::post('/customers/search-suggestions', [App\Http\Controllers\Api\CustomerController::class, 'searchSuggestions']);
    // --- 3. ATTENDANCE ROUTES (Đã chuyển vào trong auth:api) ---
    // Vì nằm trong này, Laravel sẽ check Token và Auth::id() sẽ lấy được ID nhân viên
    Route::prefix('attendance')->group(function () {
        // Lấy danh sách ca
        Route::get('/shifts', [AttendanceController::class, 'getShifts']);

        // Đăng ký ca làm (Cần Auth::id() nên bắt buộc phải ở đây)
        Route::post('/register', [AttendanceController::class, 'registerShift']);

        // Lấy lịch sử đăng ký của nhân viên
        Route::get('/my-schedules', [AttendanceController::class, 'getMySchedules']);

        // Chấm công
        Route::post('/check-in', [AttendanceController::class, 'checkIn']);
        Route::post('/check-out', [AttendanceController::class, 'checkOut']);
    });
});


// --- 4. ADMIN ROUTES (Báo cáo & Quản lý - Web Admin) ---
Route::prefix('admin')->group(function () {

    // API Quản lý ca làm việc
    Route::controller(AttendanceController::class)->group(function () {
        Route::get('/shifts/pending', 'getPendingShifts');
        Route::post('/shifts/{id}/approve', 'approveShift');
        Route::post('/shifts/{id}/reject', 'rejectShift');
    });

    // Báo cáo & Lịch làm việc
    Route::controller(AttendanceReportController::class)->group(function () {
        Route::get('/attendance/schedule', 'getMonthlySchedule');
        Route::get('/attendance/report', 'getAttendanceReport');
        Route::get('/users', 'getUsers');
    });
});
