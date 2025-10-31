<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuItem;
use App\Models\Category;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $drink = Category::where('name', 'Drink')->first();
        $fast = Category::where('name', 'Fast Food')->first();
        $dough = Category::where('name', 'Hamyr önümleri')->first();
        $soup = Category::where('name', 'Suwuk naharlar')->first();
        $sweet = Category::where('name', 'Süýjilikler')->first();

        $items = [
            // Drink
            ['category_id' => $drink->id, 'name' => 'Çay', 'image' => 'images/t lawas.jpg', 'price' => 10],
            ['category_id' => $drink->id, 'name' => 'Kofia', 'image' => 'images/t lawas.jpg', 'price' => 15],
            ['category_id' => $drink->id, 'name' => 'Milkshake', 'image' => 'images/t lawas.jpg', 'price' => 20],
            ['category_id' => $drink->id, 'name' => 'KokaKola', 'image' => 'images/t lawas.jpg', 'price' => 8],
            ['category_id' => $drink->id, 'name' => 'Powrize', 'image' => 'images/t lawas.jpg', 'price' => 10],
            ['category_id' => $drink->id, 'name' => 'Sprait', 'image' => 'images/t lawas.jpg', 'price' => 15],
            ['category_id' => $drink->id, 'name' => 'Mahita', 'image' => 'images/t lawas.jpg', 'price' => 20],
            ['category_id' => $drink->id, 'name' => 'Bool', 'image' => 'images/t lawas.jpg', 'price' => 8],
            ['category_id' => $drink->id, 'name' => 'Fanta', 'image' => 'images/t lawas.jpg', 'price' => 10],
            ['category_id' => $drink->id, 'name' => '7Gun', 'image' => 'images/t lawas.jpg', 'price' => 15],
            ['category_id' => $drink->id, 'name' => 'Saba', 'image' => 'images/t lawas.jpg', 'price' => 20],
            ['category_id' => $drink->id, 'name' => 'Arcalyk', 'image' => 'images/t lawas.jpg', 'price' => 8],

            // Fast Food
            ['category_id' => $fast->id, 'name' => 'Burger', 'image' =>'images/t lawas.jpg', 'price' => 25],
            ['category_id' => $fast->id, 'name' => 'Towuk Lawas', 'image' =>'images/t lawas.jpg', 'price' => 22],
            ['category_id' => $fast->id, 'name' => 'Lawas', 'image' => 'images/t lawas.jpg', 'price' => 25],
            ['category_id' => $fast->id, 'name' => 'Kartof fri', 'image' => 'images/t lawas.jpg', 'price' => 15],

            // Hamyr önümleri
            ['category_id' => $dough->id, 'name' => 'Pizza', 'image' => 'images/t lawas.jpg', 'price' => 35],
            ['category_id' => $dough->id, 'name' => 'Somsa', 'image' => 'images/t lawas.jpg', 'price' => 15],
            ['category_id' => $dough->id, 'name' => 'Börek', 'image' => 'images/t lawas.jpg', 'price' => 10],
            ['category_id' => $dough->id, 'name' => 'Manty', 'image' => 'images/t lawas.jpg', 'price' => 35],
            ['category_id' => $dough->id, 'name' => 'Otlysomsa', 'image' => 'images/t lawas.jpg', 'price' => 15],
            ['category_id' => $dough->id, 'name' => 'Etlicorek', 'image' => 'images/t lawas.jpg', 'price' => 10],
            
            // Suwuk naharlar
            ['category_id' => $soup->id, 'name' => 'Sunk asylan corba', 'image' =>'images/t lawas.jpg', 'price' => 18],
            ['category_id' => $soup->id, 'name' => 'Mercimek çorbası', 'image' =>'images/t lawas.jpg', 'price' => 16],
            ['category_id' => $soup->id, 'name' => 'Garohly corba', 'image' =>'images/t lawas.jpg', 'price' => 18],
            ['category_id' => $soup->id, 'name' => 'Kesme Çorba', 'image' =>'images/t lawas.jpg', 'price' => 16],
            ['category_id' => $soup->id, 'name' => 'Pin pa corba', 'image' =>'images/t lawas.jpg', 'price' => 18],
            ['category_id' => $soup->id, 'name' => 'Borş', 'image' =>'images/t lawas.jpg', 'price' => 16],
            ['category_id' => $soup->id, 'name' => 'Unaş', 'image' =>'images/t lawas.jpg', 'price' => 18],
            ['category_id' => $soup->id, 'name' => 'Tiftel corba', 'image' =>'images/t lawas.jpg', 'price' => 16],

            // Süýjilikler
            ['category_id' => $sweet->id, 'name' => 'Tort', 'image' => 'images/t lawas.jpg', 'price' => 30],
            ['category_id' => $sweet->id, 'name' => 'Waffle', 'image' => 'images/t lawas.jpg', 'price' => 25],
            ['category_id' => $sweet->id, 'name' => 'Köke', 'image' => 'images/t lawas.jpg', 'price' => 15],
        ];

        foreach ($items as $item) {
            MenuItem::create($item);
        }
    }
}

