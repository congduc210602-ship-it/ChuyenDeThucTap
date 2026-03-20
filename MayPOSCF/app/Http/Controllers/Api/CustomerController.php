<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    // 1. Tìm khách hàng theo SĐT (để hiển thị tên và điểm khi bán hàng)
    public function search(Request $request)
    {
        $phone = $request->input('phone');
        $customer = Customer::where('phone', $phone)->first();

        if ($customer) {
            return response()->json([
                'success' => true,
                'customer' => $customer
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Khách hàng chưa tồn tại.'
            ]);
        }
    }

    // 2. Tạo khách hàng mới nhanh (ngay tại màn hình POS)
    public function store(Request $request)
    {
        $request->validate([
            // Sửa dòng này: Thêm regex để bắt buộc 10 số
            'phone' => ['required', 'unique:customers,phone', 'regex:/^[0-9]{10}$/'],
            'name' => 'required|string',
        ], [
            // Thêm thông báo lỗi tiếng Việt cho dễ hiểu
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'phone.unique' => 'Số điện thoại này đã tồn tại.',
            'phone.regex' => 'Số điện thoại phải bao gồm đúng 10 chữ số.',
            'name.required' => 'Vui lòng nhập tên khách hàng.'
        ]);

        $customer = Customer::create([
            'phone' => $request->phone,
            'name' => $request->name,
            'points' => 0
        ]);

        return response()->json([
            'success' => true,
            'customer' => $customer,
            'message' => 'Đã thêm khách hàng mới!'
        ]);
    }

    public function searchSuggestions(Request $request)
    {
        $phone = $request->input('phone');
        if (!$phone) return response()->json(['success' => false]);

        // Tìm kiếm các số điện thoại có chứa chuỗi nhập vào, giới hạn 5 kết quả
        $customers = Customer::where('phone', 'LIKE', "%{$phone}%")
            ->limit(5)
            ->get(['id', 'name', 'phone', 'points']); // Chỉ lấy các trường cần thiết

        return response()->json([
            'success' => true,
            'customers' => $customers
        ]);
    }
}
