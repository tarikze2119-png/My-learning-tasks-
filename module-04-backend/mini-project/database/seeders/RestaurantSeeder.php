<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Restaurant;
use Illuminate\Database\Seeder;

class RestaurantSeeder extends Seeder
{
    public function run(): void
    {
        $restaurants = [
            ['name' => 'Yod Abyssinia', 'slug' => 'yod-abyssinia', 'area' => 'Bole', 'phone' => '0911223344'],
            ['name' => 'Kategna Restaurant', 'slug' => 'kategna', 'area' => 'Kazanchis', 'phone' => '0911334455'],
            ['name' => 'Sishu Burger', 'slug' => 'sishu', 'area' => 'Bole', 'phone' => '0911445566'],
            ['name' => '2000 Habesha Cultural', 'slug' => '2000-habesha', 'area' => 'Bole', 'phone' => '0911556677'],
            ['name' => 'Ristorante Castelli', 'slug' => 'castelli', 'area' => 'Piassa', 'phone' => '0911667788'],
            ['name' => 'Lucy Lounge & Restaurant', 'slug' => 'lucy-lounge', 'area' => 'Arat Kilo', 'phone' => '0911778899'],
            ['name' => 'Bait Al Mandi', 'slug' => 'bait-al-mandi', 'area' => 'Bole', 'phone' => '0911889900'],
            ['name' => 'Romina Restaurant', 'slug' => 'romina', 'area' => 'Arat Kilo', 'phone' => '0911990011'],
            ['name' => 'Addis Red Mebad', 'slug' => 'addis-red-mebad', 'area' => 'Piassa', 'phone' => '0922112233'],
            ['name' => 'Gusto Ristorante', 'slug' => 'gusto', 'area' => 'Kazanchis', 'phone' => '0922334455'],
            ['name' => 'Dashen Traditional', 'slug' => 'dashen', 'area' => 'Kazanchis', 'phone' => '0922445566'],
            ['name' => 'Green Land Lounge', 'slug' => 'green-land', 'area' => 'CMC', 'phone' => '0922556677'],
        ];

        foreach ($restaurants as $item) {
            Restaurant::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
