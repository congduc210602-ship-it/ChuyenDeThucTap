<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    // 1. Hiển thị form đăng nhập
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    // 2. Xử lý đăng nhập
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // --- SỬA LẠI ĐOẠN NÀY ---
            // Chỉ cho phép ROLE là 'admin' truy cập
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            // Nếu đăng nhập đúng mật khẩu nhưng là 'staff' -> ĐÁ VĂNG RA NGAY
            Auth::logout();
            return back()->withErrors(['email' => 'Tài khoản nhân viên không được truy cập trang Admin.']);
        }

        return back()->withErrors([
            'email' => 'Email hoặc mật khẩu không đúng.',
        ]);
    }

    // 3. Xử lý đăng xuất
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
