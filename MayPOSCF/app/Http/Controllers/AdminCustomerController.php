<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class AdminCustomerController extends Controller
{
    // 1. Danh sách khách hàng
    public function index()
    {
        $customers = Customer::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.customers.index', compact('customers'));
    }

    // 2. Thêm khách hàng mới
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|unique:customers,phone|max:15',
        ], [
            'phone.unique' => 'Số điện thoại này đã được đăng ký!',
        ]);

        Customer::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'points' => 0 // Mặc định 0 điểm
        ]);

        return redirect()->back()->with('success', 'Thêm khách hàng thành công!');
    }

    // 3. Cập nhật thông tin (Sửa tên, SĐT, Điểm)
    public function update(Request $request)
    {
        $customer = Customer::find($request->id);
        
        if (!$customer) {
            return redirect()->back()->with('error', 'Không tìm thấy khách hàng!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15|unique:customers,phone,' . $customer->id,
            'points' => 'required|integer|min:0'
        ]);

        $customer->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'points' => $request->points
        ]);

        return redirect()->back()->with('success', 'Cập nhật thành công!');
    }

    // 4. Xóa khách hàng
    public function delete($id)
    {
        $customer = Customer::find($id);
        if ($customer) {
            // Có thể kiểm tra xem khách đã mua hàng chưa, nếu mua rồi thì không cho xóa hoặc chỉ ẩn đi
            $customer->delete();
            return redirect()->back()->with('success', 'Đã xóa khách hàng.');
        }
        return redirect()->back()->with('error', 'Lỗi khi xóa.');
    }
}