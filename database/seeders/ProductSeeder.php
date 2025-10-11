<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Laptop Gaming ASUS ROG',
            'buyprice' => 8000000,
            'sellprice' => 10000000,
            'stock' => 15,
            'supplier_id' => 1 // PT Supplier ABC
        ]);

        Product::create([
            'name' => 'iPhone 15 Pro',
            'buyprice' => 15000000,
            'sellprice' => 18000000,
            'stock' => 10,
            'supplier_id' => 2 // CV Supplier XYZ
        ]);

        Product::create([
            'name' => 'Samsung Galaxy S24',
            'buyprice' => 12000000,
            'sellprice' => 15000000,
            'stock' => 8,
            'supplier_id' => 2 // CV Supplier XYZ
        ]);

        Product::create([
            'name' => 'PlayStation 5',
            'buyprice' => 7000000,
            'sellprice' => 8500000,
            'stock' => 5,
            'supplier_id' => 3 // Toko Elektronik Jaya
        ]);
    }
}
