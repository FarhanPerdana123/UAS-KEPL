<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Transaction::create([
            'product_id' => 1, // Laptop Gaming ASUS ROG
            'transactionDate' => '2025-10-01',
            'price' => 10000000,
            'amount' => 2,
            'sold' => 1
        ]);

        Transaction::create([
            'product_id' => 2, // iPhone 15 Pro
            'transactionDate' => '2025-10-05',
            'price' => 18000000,
            'amount' => 1,
            'sold' => 1
        ]);

        Transaction::create([
            'product_id' => 3, // Samsung Galaxy S24
            'transactionDate' => '2025-10-08',
            'price' => 15000000,
            'amount' => 3,
            'sold' => 2
        ]);

        Transaction::create([
            'product_id' => 4, // PlayStation 5
            'transactionDate' => '2025-10-09',
            'price' => 8500000,
            'amount' => 1,
            'sold' => 0
        ]);
    }
}
