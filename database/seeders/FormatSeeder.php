<?php

namespace Database\Seeders;

use App\Models\Format;
use Illuminate\Database\Seeder;

class FormatSeeder extends Seeder
{
    public function run(): void
    {
        Format::create([
            'name' => 'Церемония с мастером',
            'price' => 2500.00,
        ]);

        Format::create([
            'name' => 'Самостоятельная церемония',
            'price' => 1500.00,
        ]);
    }
}