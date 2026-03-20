<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Hàm tiện ích để lấy JWT Guard và báo cho VS Code biết kiểu dữ liệu
     * Giúp tránh lỗi gạch chân đỏ: Undefined method ... intelephense(P1013)
     * * @return \PHPOpenSourceSaver\JWTAuth\JWTGuard
     */
    private function guard()
    {
        return Auth::guard('api');
    }

    // 1. Đăng nhập
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        // Sử dụng hàm $this->guard() thay vì auth('api')
        if (! $token = $this->guard()->attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Email hoặc mật khẩu không đúng!'
            ], 401);
        }

        return $this->respondWithToken($token);
    }

    // 2. Lấy thông tin User
    public function me()
    {
        return response()->json($this->guard()->user());
    }

    // 3. Đăng xuất
    public function logout()
    {
        $this->guard()->logout();

        return response()->json([
            'success' => true,
            'message' => 'Đăng xuất thành công'
        ]);
    }

    // 4. Refresh Token
    public function refresh()
    {
        return $this->respondWithToken($this->guard()->refresh());
    }

    // Hàm trả về cấu trúc JSON chuẩn
    protected function respondWithToken($token)
    {
        return response()->json([
            'success' => true,
            'access_token' => $token,
            'token_type' => 'bearer',
            // Dòng này sẽ hết báo đỏ nhờ type hinting ở hàm guard()
            'expires_in' => $this->guard()->factory()->getTTL() * 60,
            'user' => $this->guard()->user()
        ]);
    }
}