<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;
use Carbon\Carbon;

class CouponController extends Controller
{
    public function checkCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'cart_items' => 'required|array' // Gửi danh sách ID sản phẩm trong giỏ lên
        ]);

        $code = strtoupper($request->code);
        $coupon = Coupon::where('code', $code)->first();

        // 1. Kiểm tra tồn tại
        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Mã giảm giá không tồn tại!'], 404);
        }

        // 2. Kiểm tra hạn sử dụng
        if (Carbon::now()->gt($coupon->expires_at)) {
            return response()->json(['success' => false, 'message' => 'Mã giảm giá đã hết hạn!'], 400);
        }

        // 3. Kiểm tra số lượng
        if ($coupon->quantity <= 0) {
            return response()->json(['success' => false, 'message' => 'Mã giảm giá đã hết lượt sử dụng!'], 400);
        }

        // 4. Kiểm tra sản phẩm áp dụng
        // Lấy danh sách ID sản phẩm được phép giảm
        $allowedProductIds = $coupon->products->pluck('id')->toArray();
        
        // Nếu mã không gắn với sản phẩm nào -> Áp dụng cho TOÀN BỘ (Tuỳ logic bạn)
        // Ở đây mình làm logic: Nếu danh sách rỗng => Áp dụng tất cả. 
        // Nếu có danh sách => Chỉ giảm cho món nằm trong danh sách.
        
        $discountAmount = 0;
        $cartItems = $request->cart_items; // Mảng từ App gửi lên: [{product_id, price, quantity, ...}]

        foreach ($cartItems as $item) {
            // Nếu list allowed rỗng (áp dụng all) HOẶC sản phẩm nằm trong list cho phép
            if (empty($allowedProductIds) || in_array($item['id'], $allowedProductIds)) {
                $itemTotal = $item['price'] * $item['quantity'];
                $discountAmount += ($itemTotal * $coupon->percent) / 100;
            }
        }

        if ($discountAmount == 0) {
            return response()->json(['success' => false, 'message' => 'Mã này không áp dụng cho các món trong giỏ!'], 400);
        }

        return response()->json([
            'success' => true,
            'message' => "Áp dụng mã thành công! Giảm {$coupon->percent}%",
            'discount_amount' => $discountAmount,
            'coupon_code' => $code,
            'percent' => $coupon->percent
        ]);
    }
}