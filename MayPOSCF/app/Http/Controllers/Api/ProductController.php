<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Promotion;
use Carbon\Carbon;


class ProductController extends Controller
{
    public function index()
    {
        // 1. Lấy tất cả sản phẩm kèm Size
        $products = Product::with('sizes')->get();

        // 2. Lấy các chương trình khuyến mãi ĐANG HOẠT ĐỘNG
        $now = Carbon::now();
        $activePromotions = Promotion::where('is_active', true)
            ->where('start_date', '<=', $now)
            ->where('end_date', '>=', $now)
            ->with('products:id') // Chỉ lấy ID để check cho nhẹ
            ->get();

        // 3. Xử lý tính toán giá cho từng sản phẩm
        $products->transform(function ($product) use ($activePromotions) {

            // --- Thiết lập giá trị mặc định ---
            $product->is_on_sale = false;
            $product->sale_price = $product->price;
            $product->sale_percent = 0;
            $product->promotion_name = null;

            // --- Duyệt qua các khuyến mãi đang chạy ---
            foreach ($activePromotions as $promo) {
                // Kiểm tra xem món này có được giảm không
                if ($promo->products->contains('id', $product->id)) {

                    // Nếu CÓ: Tính toán giá mới
                    $discountAmount = $product->price * ($promo->percent / 100);

                    $product->is_on_sale = true;
                    $product->sale_price = round($product->price - $discountAmount);
                    $product->sale_percent = $promo->percent;
                    $product->promotion_name = $promo->name;

                    break; // Ưu tiên khuyến mãi đầu tiên tìm thấy
                }
            }

            return $product;
        });

        // --- SỬA LẠI DÒNG NÀY ---
        // Phải trả về biến $products đã được tính toán ở trên
        return response()->json($products);
    }
}

// class ProductController extends Controller
// {
//     public function index()
//     {
//         // Trả về tất cả sản phẩm
//         // return response()->json(Product::all());
//         return response()->json(\App\Models\Product::with('sizes')->get());
//     }
// }