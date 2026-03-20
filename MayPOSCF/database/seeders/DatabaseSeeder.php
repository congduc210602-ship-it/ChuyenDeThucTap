<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Category;
use App\Models\Topping;
use App\Models\ProductSize;
use App\Models\Shift;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // // 1. Tạo Admin (Chủ quán)
        // User::create([
        //     'name' => 'Trần Công Đức',
        //     'email' => 'admin@pos.com',
        //     'password' => Hash::make('123456'), // Mật khẩu
        //     'role' => 'admin',
        // ]);

        // // 2. Tạo Nhân viên
        // User::create([
        //     'name' => 'Nhân viên A',
        //     'email' => 'staff@pos.com',
        //     'password' => Hash::make('123456'),
        //     'role' => 'staff',
        // ]);

        // // 3. Tạo vài món mẫu (Đỡ phải nhập tay lại)
        // Product::create(['name' => 'Cà phê Đen', 'price' => 20000, 'image' => 'products/cafe-den.png']);
        // Product::create(['name' => 'Cà phê Sữa', 'price' => 25000, 'image' => 'products/cafe-sua.png']);
        // Product::create(['name' => 'Bạc Xỉu', 'price' => 28000, 'image' => 'products/bac-xiu.png']);

        // // 4. Tạo Khách hàng mẫu
        // Customer::create(['name' => 'Khách Quen 1', 'phone' => '0901234567', 'points' => 100]);
        // Customer::create(['name' => 'Khách Vip', 'phone' => '0999999999', 'points' => 5000]);

        // $cat1 = Category::create(['name' => 'Cà phê']);
        // $cat2 = Category::create(['name' => 'Trà trái cây']);
        // $cat3 = Category::create(['name' => 'Bánh ngọt']);

        // // 2. Cập nhật món ăn vào danh mục (Ví dụ)
        // Product::where('name', 'like', '%Cà phê%')->update(['category_id' => $cat1->id]);
        // Product::where('name', 'like', '%Bạc xỉu%')->update(['category_id' => $cat1->id]);
        // // Các món chưa có category sẽ hiện ở mục "Khác"

        // // 1. Tạo Topping
        // Topping::create(['name' => 'Trân châu đen', 'price' => 5000]);
        // Topping::create(['name' => 'Thạch vải', 'price' => 7000]);
        // Topping::create(['name' => 'Kem phô mai', 'price' => 10000]);

        // // 2. Tạo Size cho các món (Ví dụ món có ID 1, 2, 3)
        // $products = \App\Models\Product::all();
        // foreach ($products as $p) {
        //     // Size S (Giá gốc)
        //     ProductSize::create(['product_id' => $p->id, 'name' => 'S', 'price' => $p->price]);
        //     // Size M (+5k)
        //     ProductSize::create(['product_id' => $p->id, 'name' => 'M', 'price' => $p->price + 5000]);
        //     // Size L (+10k)
        //     ProductSize::create(['product_id' => $p->id, 'name' => 'L', 'price' => $p->price + 10000]);
        // }

        // Tạo 3 ca làm việc mẫu
    Shift::create(['name' => 'Ca Sáng', 'start_time' => '07:00', 'end_time' => '12:00']);
    Shift::create(['name' => 'Ca Chiều', 'start_time' => '12:00', 'end_time' => '17:00']);
    Shift::create(['name' => 'Ca Tối', 'start_time' => '17:00', 'end_time' => '22:00']);
    }
}
