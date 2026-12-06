<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductFlavorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('product_flavors')->truncate();

        $data = [
            ['product_id' => 1, 'flavor_id' => 1, 'intensity' => 80],
            ['product_id' => 1, 'flavor_id' => 2, 'intensity' => 40],
            ['product_id' => 1, 'flavor_id' => 3, 'intensity' => 30],
            ['product_id' => 1, 'flavor_id' => 4, 'intensity' => 25],
            ['product_id' => 1, 'flavor_id' => 5, 'intensity' => 15],

            ['product_id' => 2, 'flavor_id' => 2, 'intensity' => 80],
            ['product_id' => 2, 'flavor_id' => 1, 'intensity' => 60],
            ['product_id' => 2, 'flavor_id' => 3, 'intensity' => 45],
            ['product_id' => 2, 'flavor_id' => 4, 'intensity' => 20],
            ['product_id' => 2, 'flavor_id' => 5, 'intensity' => 15],

            ['product_id' => 3, 'flavor_id' => 6, 'intensity' => 85],
            ['product_id' => 3, 'flavor_id' => 1, 'intensity' => 60],
            ['product_id' => 3, 'flavor_id' => 7, 'intensity' => 60],
            ['product_id' => 3, 'flavor_id' => 2, 'intensity' => 30],
            ['product_id' => 3, 'flavor_id' => 3, 'intensity' => 20],

            ['product_id' => 4, 'flavor_id' => 3, 'intensity' => 85],
            ['product_id' => 4, 'flavor_id' => 8, 'intensity' => 70],
            ['product_id' => 4, 'flavor_id' => 4, 'intensity' => 45],
            ['product_id' => 4, 'flavor_id' => 6, 'intensity' => 40],
            ['product_id' => 4, 'flavor_id' => 2, 'intensity' => 20],

            ['product_id' => 5, 'flavor_id' => 7, 'intensity' => 90],
            ['product_id' => 5, 'flavor_id' => 5, 'intensity' => 75],
            ['product_id' => 5, 'flavor_id' => 4, 'intensity' => 60],
            ['product_id' => 5, 'flavor_id' => 8, 'intensity' => 50],
            ['product_id' => 5, 'flavor_id' => 9, 'intensity' => 40],
        ];

        DB::table('product_flavors')->insert($data);
    }
}