<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        // admin user
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Hash::make('11111111')]
        );

        $c1 = Category::firstOrCreate(['name' => 'General']);
        $c2 = Category::firstOrCreate(['name' => 'Electronics']);

        Product::firstOrCreate(
            ['sku' => 'SKU-1001'],
            ['category_id' => $c1->id, 'name' => 'Notebook', 'price' => 50, 'reorder_level' => 10, 'current_stock' => 100, 'is_active' => true]
        );

        Product::firstOrCreate(
            ['sku' => 'SKU-2001'],
            ['category_id' => $c2->id, 'name' => 'USB Cable', 'price' => 120, 'reorder_level' => 20, 'current_stock' => 80, 'is_active' => true]
        );
    }
}
