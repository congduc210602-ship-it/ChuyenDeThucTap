<?php

namespace App\Http\Controllers; // Namespace nằm ngay thư mục gốc Controllers

use Illuminate\Http\Request;
use App\Models\Promotion;
use App\Models\Product;
use Carbon\Carbon;

class AdminPromotionController extends Controller
{
    // 1. Hiển thị danh sách
    public function index()
    {
        // Lấy danh sách khuyến mãi kèm sản phẩm
        $promotions = Promotion::with('products')->orderBy('id', 'desc')->get();
        
        // Lấy danh sách món để hiển thị trong Modal checkbox
        $products = Product::all();

        // Trả về View
        return view('admin.promotions', compact('promotions', 'products'));
    }

    // 2. Tạo mới
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'percent' => 'required|integer|min:1|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'product_ids' => 'nullable|array',
        ], [
            'end_date.after' => 'Ngày kết thúc phải sau ngày bắt đầu.'
        ]);

        // Tạo Promotion
        $promotion = Promotion::create([
            'name' => $request->name,
            'percent' => $request->percent,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_active' => true 
        ]);

        // Lưu danh sách món (nếu có chọn)
        if ($request->has('product_ids')) {
            $promotion->products()->attach($request->product_ids);
        }

        return back()->with('success', 'Đã tạo chương trình khuyến mãi!');
    }

    // 3. Cập nhật
    public function update(Request $request)
    {
        $promotion = Promotion::findOrFail($request->id);

        $request->validate([
            'name' => 'required|string|max:255',
            'percent' => 'required|integer|min:1|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'product_ids' => 'nullable|array',
        ]);

        $promotion->update([
            'name' => $request->name,
            'percent' => $request->percent,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        // Sync sản phẩm (Xóa cũ thêm mới)
        if ($request->has('product_ids')) {
            $promotion->products()->sync($request->product_ids);
        } else {
            // Nếu bỏ chọn hết -> Xóa liên kết
            $promotion->products()->detach();
        }

        return back()->with('success', 'Cập nhật thành công!');
    }

    // 4. Xóa
    public function delete($id)
    {
        $promotion = Promotion::findOrFail($id);
        $promotion->products()->detach(); // Xóa liên kết trước
        $promotion->delete();

        return back()->with('success', 'Đã xóa chương trình khuyến mãi!');
    }
}