<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Drink'],
            ['name' => 'Fast Food'],
            ['name' => 'Hamyr önümleri'],
            ['name' => 'Suwuk naharlar'],
            ['name' => 'Süýjilikler'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
