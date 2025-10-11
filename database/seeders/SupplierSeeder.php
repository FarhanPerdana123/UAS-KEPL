<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Supplier::create([
            'name' => 'PT Supplier ABC',
            'productAvailable' => 'Elektronik, Gadget, Laptop',
            'telephoneNumber' => '021-1234567'
        ]);

        Supplier::create([
            'name' => 'CV Supplier XYZ',
            'productAvailable' => 'Smartphone, Tablet, Aksesoris',
            'telephoneNumber' => '021-9876543'
        ]);

        Supplier::create([
            'name' => 'Toko Elektronik Jaya',
            'productAvailable' => 'TV, Audio, Gaming',
            'telephoneNumber' => '021-5555123'
        ]);
    }
}
