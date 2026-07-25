<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
public function run() {
    Product::insert([
        ['name' => 'Kopi Susu', 'price' => 10000, 'stock' => 50],
        ['name' => 'Americano', 'price' => 12000, 'stock' => 40],
        ['name' => 'Cappuccino', 'price' => 15000, 'stock' => 30],
        ['name' => 'Latte', 'price' => 16000, 'stock' => 20],
        ['name' => 'Matcha Latte', 'price' => 18000, 'stock' => 25]
        ]);
    }
}

