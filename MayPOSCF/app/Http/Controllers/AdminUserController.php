<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    // 1. Danh sách User
    public function index()
    {
        // Lấy tất cả user, sắp xếp mới nhất lên đầu
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.users', compact('users'));
    }

    // 2. Thêm nhân viên mới
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email', // Email không được trùng
            'password' => 'required|min:6',
            'role' => 'required|in:admin,staff',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Mã hóa mật khẩu
            'role' => $request->role,
            'is_active' => true,
        ]);

        return back()->with('success', 'Đã tạo tài khoản thành công!');
    }

    // 3. Cập nhật thông tin
    public function update(Request $request)
    {
        $user = User::findOrFail($request->id);

        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|in:admin,staff',
        ]);

        // Cập nhật thông tin cơ bản
        $user->name = $request->name;
        $user->role = $request->role;

        // Nếu có nhập mật khẩu mới thì mới đổi, không thì giữ nguyên
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Cập nhật thông tin thành công!');
    }

    // 4. Xóa tài khoản
    public function delete($id)
    {
        // Không cho phép tự xóa chính mình
        if (Auth::id() == $id) {
            return back()->withErrors(['error' => 'Bạn không thể xóa chính mình!']);
        }

        User::destroy($id);
        return back()->with('success', 'Đã xóa nhân viên!');
    }
}