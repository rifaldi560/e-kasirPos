<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create cashier user
        User::create([
            'name' => 'Cashier User',
            'email' => 'kasir@example.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);

        // Create categories
        $categories = [
            ['name' => 'Food'],
            ['name' => 'Beverage'],
            ['name' => 'Snacks'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create products
        $products = [
            ['name' => 'Nasi Goreng', 'sku' => 'NG001', 'purchase_price' => 10000, 'selling_price' => 15000, 'category_id' => 1, 'stock' => 50],
            ['name' => 'Ayam Bakar', 'sku' => 'AB001', 'purchase_price' => 15000, 'selling_price' => 20000, 'category_id' => 1, 'stock' => 30],
            ['name' => 'Es Teh', 'sku' => 'ET001', 'purchase_price' => 2000, 'selling_price' => 5000, 'category_id' => 2, 'stock' => 100],
            ['name' => 'Kopi Hitam', 'sku' => 'KH001', 'purchase_price' => 3000, 'selling_price' => 7000, 'category_id' => 2, 'stock' => 80],
            ['name' => 'Keripik Kentang', 'sku' => 'KK001', 'purchase_price' => 5000, 'selling_price' => 10000, 'category_id' => 3, 'stock' => 60],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
