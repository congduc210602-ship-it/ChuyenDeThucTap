<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductSize;
use App\Models\Order; // Thêm Model Order
use App\Models\OrderDetail; // Thêm Model OrderDetail
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; // Thêm DB Facade
use Carbon\Carbon; // Thêm Carbon để xử lý thời gian

use App\Models\WorkSchedule;
use App\Models\Attendance;
use App\Models\User;

class AdminController extends Controller
{
    // 1. Trang Dashboard (Tổng quan kinh doanh)
    public function index()
    {
        // --- 1. CÁC THẺ THỐNG KÊ CƠ BẢN ---

        // Tổng doanh thu hôm nay
        $revenueToday = Order::whereDate('created_at', Carbon::today())
            ->where('status', 'completed')
            ->sum('total_amount');

        // Tổng số đơn hôm nay
        $ordersToday = Order::whereDate('created_at', Carbon::today())
            ->where('status', 'completed')
            ->count();

        // Tổng số món ăn
        $totalProducts = Product::count();

        // Doanh thu tháng này
        $revenueMonth = Order::whereMonth('created_at', Carbon::now()->month)
            ->where('status', 'completed')
            ->sum('total_amount');


        // --- 2. BIỂU ĐỒ DOANH THU 7 NGÀY GẦN NHẤT ---
        $chartData = [];
        $chartLabels = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $revenue = Order::whereDate('created_at', $date)
                ->where('status', 'completed')
                ->sum('total_amount');

            $chartLabels[] = $date->format('d/m'); // Nhãn ngày (VD: 02/12)
            $chartData[] = $revenue; // Số tiền
        }


        // --- 3. BIỂU ĐỒ TOP 5 MÓN BÁN CHẠY ---
        $topProducts = OrderDetail::select('products.name', DB::raw('SUM(order_details.quantity) as total_qty'))
            ->join('products', 'products.id', '=', 'order_details.product_id')
            ->join('orders', 'orders.id', '=', 'order_details.order_id')
            ->where('orders.status', 'completed') // Chỉ tính đơn đã hoàn thành
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $topProductNames = $topProducts->pluck('name')->toArray();
        $topProductQty = $topProducts->pluck('total_qty')->toArray();


        return view('admin.dashboard', compact(
            'revenueToday',
            'ordersToday',
            'totalProducts',
            'revenueMonth',
            'chartLabels',
            'chartData',
            'topProductNames',
            'topProductQty'
        ));
    }

    // 2. Trang Danh sách sản phẩm
    public function products()
    {
        // Lấy danh sách món mới nhất lên đầu, nạp sẵn category và sizes để đỡ tốn query
        $products = Product::with(['category', 'sizes'])->orderBy('id', 'desc')->get();
        return view('admin.products', compact('products'));
    }

    // 3. Lưu sản phẩm mới
    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // Tối đa 5MB
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $data = $request->all();

        // Xử lý Upload ảnh
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        Product::create($data);
        return redirect()->back()->with('success', 'Thêm món thành công!');
    }

    // 4. Cập nhật sản phẩm
    public function updateProduct(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $product = Product::find($request->id);

        if ($product) {
            $data = [
                'name' => $request->name,
                'price' => $request->price,
                'category_id' => $request->category_id,
            ];

            // Nếu có chọn ảnh mới thì xóa ảnh cũ và lưu ảnh mới
            if ($request->hasFile('image')) {
                if ($product->image && Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }

                $path = $request->file('image')->store('products', 'public');
                $data['image'] = $path;
            }

            $product->update($data);
            return redirect()->back()->with('success', 'Cập nhật món thành công!');
        }

        return redirect()->back()->with('error', 'Không tìm thấy món ăn!');
    }

    // 5. Xóa sản phẩm
    public function deleteProduct($id)
    {
        $product = Product::find($id);
        if ($product) {
            // Xóa ảnh
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            // Xóa record (Các size con sẽ tự mất do đã cài onDelete cascade trong migration)
            $product->delete();
            return redirect()->back()->with('success', 'Đã xóa món!');
        }
        return redirect()->back()->with('error', 'Lỗi khi xóa!');
    }

    // --- PHẦN QUẢN LÝ SIZE (THEO GIAO DIỆN TRANG RIÊNG) ---

    // 6. Hiển thị trang Cấu hình Size (GET)
    public function editProductSizes($id)
    {
        // Lấy thông tin món kèm theo các size đã có
        $product = Product::with('sizes')->findOrFail($id);

        // Trả về View riêng biệt (resources/views/admin/product_sizes.blade.php)
        return view('admin.product_sizes', compact('product'));
    }

    // 7. Lưu thay đổi Size (POST)
    public function updateProductSizes(Request $request, $id)
    {
        // Xóa toàn bộ size cũ của món này để cập nhật mới lại từ đầu
        ProductSize::where('product_id', $id)->delete();

        // Lưu danh sách size mới gửi lên từ form
        if ($request->has('sizes')) {

            foreach ($request->sizes as $size) {

                // Chỉ lưu nếu có điền đủ Tên và Giá

                if (!empty($size['name']) && !empty($size['price'])) {

                    ProductSize::create([

                        'product_id' => $id,

                        'name' => $size['name'],   // VD: S, M, L

                        'price' => $size['price']  // VD: 35000

                    ]);
                }
            }
        }

        // Quay lại trang danh sách sản phẩm và báo thành công
        return redirect()->route('admin.products')->with('success', 'Đã cập nhật cấu hình Size thành công!');
    }

    // 8. Trang Quản lý Lịch làm việc
    public function schedule(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        $startOfMonth = Carbon::create($year, $month, 1)->startOfDay();
        $endOfMonth   = Carbon::create($year, $month, 1)->endOfMonth()->endOfDay();

        // Lấy dữ liệu lịch
        $schedules = WorkSchedule::with(['user', 'shift'])
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->orderBy('date')
            ->get();

        // Group data để dễ hiển thị trên View
        $calendarData = $schedules->groupBy('date')->map(function ($items) {
            return $items->map(function ($item) {
                return [
                    'shift_name' => $item->shift->name,
                    'staff_name' => $item->user->name,
                ];
            });
        });

        return view('admin.attendance.schedule', compact('calendarData', 'month', 'year'));
    }

    // 9. Trang Báo cáo Chấm công
    public function attendanceReport(Request $request)
    {
        $start = $request->input('start', date('Y-m-01'));
        $end = $request->input('end', date('Y-m-t'));
        $userId = $request->input('user_id');

        // Query chấm công
        $query = Attendance::with('user')
            ->whereNotNull('check_out')
            ->whereDate('check_in', '>=', $start)
            ->whereDate('check_out', '<=', $end)
            ->orderBy('check_in', 'desc');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $records = $query->get();

        // Tính tổng
        $summary = [
            'total_hours' => round($records->sum('hours_worked'), 2),
            'total_salary' => $records->sum('salary'),
            'staff_count' => $records->unique('user_id')->count()
        ];

        // Lấy list nhân viên cho filter
        $users = User::where('role', '!=', 'admin')->get();

        return view('admin.attendance.report', compact('records', 'summary', 'users', 'start', 'end', 'userId'));
    }
}
