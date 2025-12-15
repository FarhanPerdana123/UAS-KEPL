<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some product IDs to assign categories to
        $productIds = DB::table('products')->pluck('id')->toArray();
        
        if (empty($productIds)) {
            echo "No products found. Please run ProductSeeder first.\n";
            return;
        }

        $categories = [
            [
                'name' => 'Elektronik',
                'description' => 'Produk elektronik dan gadget',
                'product_id' => $productIds[0] ?? 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Makanan & Minuman',
                'description' => 'Produk makanan dan minuman',
                'product_id' => $productIds[1] ?? 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Pakaian',
                'description' => 'Produk fashion dan pakaian',
                'product_id' => $productIds[2] ?? 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Peralatan Rumah Tangga',
                'description' => 'Produk untuk keperluan rumah tangga',
                'product_id' => $productIds[0] ?? 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Kesehatan & Kecantikan',
                'description' => 'Produk kesehatan dan kecantikan',
                'product_id' => $productIds[1] ?? 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('category')->insert($categories);
    }
}
