<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;
use App\Models\Product;

class AdminCouponController extends Controller
{
    // 1. Danh sách mã
    public function index()
    {
        // Lấy danh sách mã kèm theo thông tin các món được áp dụng
        $coupons = Coupon::with('products')->orderBy('id', 'desc')->get();

        // Lấy tất cả sản phẩm để hiển thị trong form chọn món
        $products = Product::all();

        return view('admin.coupons', compact('coupons', 'products'));
    }

    // 2. Thêm mới
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:coupons,code|max:20',
            'percent' => 'required|integer|min:1|max:100',
            'quantity' => 'required|integer|min:1',
            'expires_at' => 'required|date|after:today',
            'product_ids' => 'nullable|array', // Danh sách món áp dụng (mảng ID)
        ]);

        $data = $request->except('product_ids');
        $data['code'] = strtoupper($request->code); // Luôn viết hoa mã

        $coupon = Coupon::create($data);

        // Lưu quan hệ n-n (Mã này áp dụng cho những món nào)
        if ($request->has('product_ids')) {
            $coupon->products()->attach($request->product_ids);
        }

        return back()->with('success', 'Đã tạo mã giảm giá thành công!');
    }

    // 3. Cập nhật
    public function update(Request $request)
    {
        $coupon = Coupon::findOrFail($request->id);

        $request->validate([
            'code' => 'required|string|max:20|unique:coupons,code,' . $coupon->id,
            'percent' => 'required|integer|min:1|max:100',
            'quantity' => 'required|integer|min:0',
            'expires_at' => 'required|date',
            'product_ids' => 'nullable|array',
        ]);

        $data = $request->except('product_ids');
        $data['code'] = strtoupper($request->code);

        $coupon->update($data);

        // Sync lại danh sách món (Xóa cũ, thêm mới)
        if ($request->has('product_ids')) {
            $coupon->products()->sync($request->product_ids);
        } else {
            // Nếu không chọn món nào (tức là bỏ chọn hết hoặc áp dụng tất cả tùy logic)
            // Ở đây logic là: Không chọn = Không áp dụng món cụ thể (có thể hiểu là All hoặc None tùy bạn xử lý ở API)
            // Theo logic API cũ: Rỗng = Áp dụng tất cả.
            $coupon->products()->detach();
        }

        return back()->with('success', 'Cập nhật mã thành công!');
    }

    // 4. Xóa
    public function delete($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->products()->detach(); // Xóa quan hệ bảng trung gian trước
        $coupon->delete();

        return back()->with('success', 'Đã xóa mã giảm giá!');
    }
}
