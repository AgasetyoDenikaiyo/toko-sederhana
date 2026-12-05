<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin untuk Login
        User::create([
            'name' => 'Agasetyo Denikaiyo',
            'email' => 'admin@toko.com',
            'password' => Hash::make('password123'),
        ]);

        // 2. Data Kategori
        $cat1 = Category::create(['name' => 'Elektronik', 'description' => 'Perangkat elektronik dan aksesoris']);
        $cat2 = Category::create(['name' => 'Pakaian', 'description' => 'Fashion pria dan wanita']);
        $cat3 = Category::create(['name' => 'Makanan & Minuman', 'description' => 'Produk konsumsi kemasan']);

        // 3. Data Produk
        $prod1 = Product::create(['category_id' => $cat1->id, 'name' => 'Mouse Wireless Logitech', 'price' => 185000, 'stock' => 25]);
        $prod2 = Product::create(['category_id' => $cat1->id, 'name' => 'Keyboard Mechanical', 'price' => 450000, 'stock' => 15]);
        $prod3 = Product::create(['category_id' => $cat2->id, 'name' => 'Kaos Polos Cotton Combed', 'price' => 75000, 'stock' => 50]);
        $prod4 = Product::create(['category_id' => $cat3->id, 'name' => 'Kopi Arabika 250gr', 'price' => 65000, 'stock' => 30]);

        // 4. Data Pelanggan
        $cust1 = Customer::create(['name' => 'Budi Santoso', 'email' => 'budi@gmail.com', 'phone' => '081234567890', 'address' => 'Jl. Merdeka No. 10, Bandung']);
        $cust2 = Customer::create(['name' => 'Siti Aminah', 'email' => 'siti@gmail.com', 'phone' => '089876543210', 'address' => 'Jl. Sudirman No. 45, Jakarta']);

        // 5. Data Pesanan
        Order::create([
            'customer_id' => $cust1->id,
            'product_id' => $prod1->id,
            'quantity' => 2,
            'total_price' => $prod1->price * 2,
            'order_date' => now()->format('Y-m-d'),
            'status' => 'Selesai',
        ]);

        Order::create([
            'customer_id' => $cust2->id,
            'product_id' => $prod2->id,
            'quantity' => 1,
            'total_price' => $prod2->price * 1,
            'order_date' => now()->format('Y-m-d'),
            'status' => 'Diproses',
        ]);
    }
}