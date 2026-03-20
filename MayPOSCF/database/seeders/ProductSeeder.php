<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Thêm dữ liệu thật vào đây
        \App\Models\Product::create(['name' => 'Cà phê đen', 'price' => 20000, 'image' => 'https://t.ly/cf_den']);
        \App\Models\Product::create(['name' => 'Cà phê sữa', 'price' => 25000, 'image' => 'https://t.ly/cf_sua']);
        \App\Models\Product::create(['name' => 'Bạc xỉu', 'price' => 28000, 'image' => 'https://t.ly/bac_xiu']);
        \App\Models\Product::create(['name' => 'Trà đào cam sả', 'price' => 35000, 'image' => 'https://t.ly/tra_dao']);
        \App\Models\Product::create(['name' => 'Hồng trà tắc', 'price' => 30000, 'image' => 'https://t.ly/hong_tra']);
    }
}
