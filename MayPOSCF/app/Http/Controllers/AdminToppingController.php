<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Topping;

class AdminToppingController extends Controller
{
    // 1. Danh sách Topping
    public function index()
    {
        $toppings = Topping::all();
        return view('admin.toppings', compact('toppings'));
    }

    // 2. Thêm mới
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048' // Validate ảnh
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('toppings', 'public');
        }

        \App\Models\Topping::create($data);
        return back()->with('success', 'Thêm topping thành công!');
    }

    // 3.hàm update
    public function update(Request $request)
    {
        $topping = \App\Models\Topping::findOrFail($request->id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            // Xóa ảnh cũ
            if ($topping->image) \Illuminate\Support\Facades\Storage::disk('public')->delete($topping->image);
            $data['image'] = $request->file('image')->store('toppings', 'public');
        }

        $topping->update($data);
        return back()->with('success', 'Cập nhật thành công!');
    }

    // 4. Xóa
    public function delete($id)
    {
        Topping::destroy($id);
        return back()->with('success', 'Đã xóa topping!');
    }
}
