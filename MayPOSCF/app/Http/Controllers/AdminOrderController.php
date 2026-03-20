<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class AdminOrderController extends Controller
{
    // 1. Danh sách đơn hàng
    public function index()
    {
        // Lấy đơn hàng mới nhất lên đầu, phân trang 10 đơn/trang
        $orders = Order::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    // 2. Chi tiết đơn hàng
    public function show($id)
    {
        // Thêm .product để lấy luôn thông tin sản phẩm đi kèm chi tiết
        $order = Order::with('details.product')->find($id);

        if (!$order) {
            return redirect()->back()->with('error', 'Không tìm thấy đơn hàng!');
        }

        return view('admin.orders.show', compact('order'));
    }

    // 3. Cập nhật trạng thái (VD: Từ Pending -> Completed)
    public function updateStatus(Request $request, $id)
    {
        $order = Order::find($id);
        if ($order) {
            $order->status = $request->status;
            $order->save();
            return redirect()->back()->with('success', 'Đã cập nhật trạng thái đơn hàng!');
        }
        return redirect()->back()->with('error', 'Lỗi!');
    }
}
