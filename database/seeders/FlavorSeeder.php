<?php

namespace Database\Seeders;

use App\Models\Flavor;
use Illuminate\Database\Seeder;

class FlavorSeeder extends Seeder
{
    public function run(): void
    {
        $flavors = [
            'Травяной', 'Цветочный', 'Медовый', 'Фруктовый', 
            'Древесный', 'Ореховый', 'Жареный', 'Сухофрукты', 'Пряный'
        ];

        foreach ($flavors as $flavor) {
            Flavor::create(['name' => $flavor]);
        }
    }
}