<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminToppingController;
use App\Http\Controllers\AdminTableController;
use App\Http\Controllers\AdminCouponController;
use App\Http\Controllers\AdminCustomerController;
use App\Http\Controllers\AdminPromotionController;
use App\Http\Controllers\Api\Admin\AttendanceReportController; // Import Controller này
use Carbon\Carbon;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Chuyển hướng trang chủ về trang login admin
Route::get('/', function () {
    return redirect()->route('admin.login');
});

// 2. Route Authentication
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Trang Bếp (Kitchen)
Route::get('/kitchen', function () {

    $orders = \App\Models\Order::whereDate('created_at', \Carbon\Carbon::today())
        ->whereIn('status', ['pending', 'serving'])
        ->with(['details', 'table'])
        ->orderBy('created_at', 'asc')
        ->get();

    $activeTables = \App\Models\Table::where('status', '!=', 'available')->get();
    return view('kitchen', compact('orders', 'activeTables'));
})->name('kitchen');

// API lấy danh sách bàn đang có khách cho màn hình bếp
Route::get('/api/kitchen/active-tables', function () {
    // Logic: Lấy các bàn có trạng thái KHÁC 'available' (tức là serving, occupied...)
    $tables = \App\Models\Table::where('status', '!=', 'available')->get();
    return response()->json($tables);
});

// 3. Nhóm Route Quản lý (Bảo vệ bằng middleware 'auth')
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard & Sản phẩm
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Quản lý Sản phẩm
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::post('/products/store', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::post('/products/update', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::get('/products/delete/{id}', [AdminController::class, 'deleteProduct'])->name('products.delete');

    // Quản lý Size
    Route::get('/products/{id}/sizes', [AdminController::class, 'editProductSizes'])->name('products.sizes');
    Route::post('/products/{id}/sizes', [AdminController::class, 'updateProductSizes'])->name('products.sizes.update');

    // Quản lý Topping
    Route::get('/toppings', [AdminToppingController::class, 'index'])->name('toppings');
    Route::post('/toppings/store', [AdminToppingController::class, 'store'])->name('toppings.store');
    Route::post('/toppings/update', [AdminToppingController::class, 'update'])->name('toppings.update');
    Route::get('/toppings/delete/{id}', [AdminToppingController::class, 'delete'])->name('toppings.delete');

    // Quản lý Danh mục
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories');
    Route::post('/categories/store', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::post('/categories/update', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::get('/categories/delete/{id}', [AdminCategoryController::class, 'delete'])->name('categories.delete');

    // Quản lý Đơn hàng
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // Quản lý Bàn
    Route::get('/tables', [AdminTableController::class, 'index'])->name('tables');
    Route::post('/tables/store', [AdminTableController::class, 'store'])->name('tables.store');
    Route::post('/tables/update', [AdminTableController::class, 'update'])->name('tables.update');
    Route::get('/tables/delete/{id}', [AdminTableController::class, 'delete'])->name('tables.delete');

    // Quản lý Nhân viên
    Route::get('/users', [AdminUserController::class, 'index'])->name('users');
    Route::post('/users/store', [AdminUserController::class, 'store'])->name('users.store');
    Route::post('/users/update', [AdminUserController::class, 'update'])->name('users.update');
    Route::get('/users/delete/{id}', [AdminUserController::class, 'delete'])->name('users.delete');

    // Quản lý Mã giảm giá (Coupons)
    Route::get('/coupons', [AdminCouponController::class, 'index'])->name('coupons');
    Route::post('/coupons/store', [AdminCouponController::class, 'store'])->name('coupons.store');
    Route::post('/coupons/update', [AdminCouponController::class, 'update'])->name('coupons.update');
    Route::get('/coupons/delete/{id}', [AdminCouponController::class, 'delete'])->name('coupons.delete');

    // --- QUẢN LÝ KHUYẾN MÃI (Promotion) ---
    Route::get('/promotions', [AdminPromotionController::class, 'index'])->name('promotions');
    Route::post('/promotions/store', [AdminPromotionController::class, 'store'])->name('promotions.store');
    Route::post('/promotions/update', [AdminPromotionController::class, 'update'])->name('promotions.update');
    Route::get('/promotions/delete/{id}', [AdminPromotionController::class, 'delete'])->name('promotions.delete');

    // --- QUẢN LÝ KHÁCH HÀNG THÂN THIẾT ---
    Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers');
    Route::post('/customers/store', [AdminCustomerController::class, 'store'])->name('customers.store');
    Route::post('/customers/update', [AdminCustomerController::class, 'update'])->name('customers.update');
    Route::get('/customers/delete/{id}', [AdminCustomerController::class, 'delete'])->name('customers.delete');

    // --- QUẢN LÝ CHẤM CÔNG & CA LÀM (Attendance) ---
    // Sử dụng AttendanceReportController để quản lý các view này
    Route::controller(AttendanceReportController::class)->group(function () {
        // Lịch làm việc (Calendar)
        Route::get('/attendance/schedule', 'getMonthlySchedule')->name('attendance.schedule');

        // Báo cáo lương
        Route::get('/attendance/report', 'getAttendanceReport')->name('attendance.report');

        // Duyệt ca (Pending)
        Route::get('/attendance/pending', 'showPendingRequests')->name('attendance.pending');
        Route::post('/attendance/approve/{id}', 'approveRequest')->name('attendance.approve');
        Route::post('/attendance/reject/{id}', 'rejectRequest')->name('attendance.reject');
    });
});
