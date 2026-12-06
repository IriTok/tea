<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            FormatSeeder::class,
            CategorySeeder::class,
            FlavorSeeder::class,
            ProductSeeder::class,
            ProductFlavorSeeder::class,
        ]);
    }
}