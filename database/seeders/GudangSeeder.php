<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GudangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gudangs = [
            [
                'name' => 'Gudang Pusat Jakarta',
                'address' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                'phone' => '021-12345678',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Gudang Surabaya',
                'address' => 'Jl. Basuki Rahmat No. 45, Surabaya',
                'phone' => '031-87654321',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Gudang Bandung',
                'address' => 'Jl. Asia Afrika No. 78, Bandung',
                'phone' => '022-11223344',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Gudang Medan',
                'address' => 'Jl. Gatot Subroto No. 90, Medan',
                'phone' => '061-55667788',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Gudang Semarang',
                'address' => 'Jl. Pemuda No. 56, Semarang',
                'phone' => '024-99887766',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('gudang')->insert($gudangs);
    }
}
