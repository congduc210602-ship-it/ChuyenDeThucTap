<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class AdminCategoryController extends Controller
{
    // 1. Danh sách danh mục
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories', compact('categories'));
    }

    // 2. Thêm mới
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        Category::create($data);
        return back()->with('success', 'Thêm danh mục thành công!');
    }

    // 3. Cập nhật
    public function update(Request $request)
    {
        $category = Category::findOrFail($request->id);
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Xóa ảnh cũ nếu có
            if ($category->image) Storage::disk('public')->delete($category->image);
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);
        return back()->with('success', 'Cập nhật thành công!');
    }

    // 4. Xóa
    public function delete($id)
    {
        $category = Category::findOrFail($id);
        if ($category->image) Storage::disk('public')->delete($category->image);
        $category->delete();
        
        return back()->with('success', 'Đã xóa danh mục!');
    }
}