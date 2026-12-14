<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Dish;
use App\Models\Restaurant;
use Illuminate\Database\Seeder;

class DishSeeder extends Seeder
{
    public function run(): void
    {
        $restaurants = Restaurant::all()->keyBy('slug');

        $dishes = [
            // Yod Abyssinia (Bole)
            ['slug' => 'yod-abyssinia', 'name' => 'Doro Wat Special', 'price' => 45000, 'is_fasting' => false, 'cost_price' => 22000],
            ['slug' => 'yod-abyssinia', 'name' => 'Special Kitfo', 'price' => 42000, 'is_fasting' => false, 'cost_price' => 21000],
            ['slug' => 'yod-abyssinia', 'name' => 'Beyaynetu Fasting Platter', 'price' => 24000, 'is_fasting' => true, 'cost_price' => 11000],
            ['slug' => 'yod-abyssinia', 'name' => 'Shekla Tibs', 'price' => 38000, 'is_fasting' => false, 'cost_price' => 19000],

            // Kategna (Kazanchis)
            ['slug' => 'kategna', 'name' => 'Shiro Tegabino', 'price' => 18000, 'is_fasting' => true, 'cost_price' => 7500],
            ['slug' => 'kategna', 'name' => 'Bozena Shiro', 'price' => 26000, 'is_fasting' => false, 'cost_price' => 12000],
            ['slug' => 'kategna', 'name' => 'Gomen Besiga', 'price' => 29000, 'is_fasting' => false, 'cost_price' => 14000],
            ['slug' => 'kategna', 'name' => 'Misir Wot', 'price' => 16000, 'is_fasting' => true, 'cost_price' => 6000],

            // Sishu Burger (Bole)
            ['slug' => 'sishu', 'name' => 'Classic Cheeseburger', 'price' => 32000, 'is_fasting' => false, 'cost_price' => 15000],
            ['slug' => 'sishu', 'name' => 'Bacon Avocado Burger', 'price' => 39000, 'is_fasting' => false, 'cost_price' => 18000],
            ['slug' => 'sishu', 'name' => 'Veggie Garden Burger', 'price' => 26000, 'is_fasting' => true, 'cost_price' => 10000],
            ['slug' => 'sishu', 'name' => 'Hand-cut Seasoned Fries', 'price' => 12000, 'is_fasting' => true, 'cost_price' => 4000],

            // 2000 Habesha (Bole)
            ['slug' => '2000-habesha', 'name' => 'Derek Tibs', 'price' => 37000, 'is_fasting' => false, 'cost_price' => 18000],
            ['slug' => '2000-habesha', 'name' => 'Quanta Firfir', 'price' => 31000, 'is_fasting' => false, 'cost_price' => 14000],
            ['slug' => '2000-habesha', 'name' => 'Fasting Firfir', 'price' => 19000, 'is_fasting' => true, 'cost_price' => 8000],
            ['slug' => '2000-habesha', 'name' => 'Kik Alicha', 'price' => 17000, 'is_fasting' => true, 'cost_price' => 7000],

            // Ristorante Castelli (Piassa)
            ['slug' => 'castelli', 'name' => 'Homemade Tagliatelle Bolognese', 'price' => 46000, 'is_fasting' => false, 'cost_price' => 21000],
            ['slug' => 'castelli', 'name' => 'Spaghetti Aglio e Olio', 'price' => 25000, 'is_fasting' => true, 'cost_price' => 9000],
            ['slug' => 'castelli', 'name' => 'Filetto al Pepe Verde', 'price' => 58000, 'is_fasting' => false, 'cost_price' => 28000],
            ['slug' => 'castelli', 'name' => 'Mixed Green Salad', 'price' => 15000, 'is_fasting' => true, 'cost_price' => 5000],

            // Lucy Lounge (Arat Kilo)
            ['slug' => 'lucy-lounge', 'name' => 'Lucy Special Mixed Grill', 'price' => 49000, 'is_fasting' => false, 'cost_price' => 23000],
            ['slug' => 'lucy-lounge', 'name' => 'Fish Dulet', 'price' => 28000, 'is_fasting' => true, 'cost_price' => 12000],
            ['slug' => 'lucy-lounge', 'name' => 'Atkilt Beyaynetu', 'price' => 22000, 'is_fasting' => true, 'cost_price' => 9000],
            ['slug' => 'lucy-lounge', 'name' => 'Chicken Salad Bowl', 'price' => 27000, 'is_fasting' => false, 'cost_price' => 11000],

            // Bait Al Mandi (Bole)
            ['slug' => 'bait-al-mandi', 'name' => 'Chicken Mandi', 'price' => 38000, 'is_fasting' => false, 'cost_price' => 17000],
            ['slug' => 'bait-al-mandi', 'name' => 'Lamb Mandi', 'price' => 52000, 'is_fasting' => false, 'cost_price' => 25000],
            ['slug' => 'bait-al-mandi', 'name' => 'Hummus with Khubz', 'price' => 14000, 'is_fasting' => true, 'cost_price' => 5000],
            ['slug' => 'bait-al-mandi', 'name' => 'Fattoush Salad', 'price' => 16000, 'is_fasting' => true, 'cost_price' => 6000],

            // Romina (Arat Kilo)
            ['slug' => 'romina', 'name' => 'Romina Special Club Sandwich', 'price' => 24000, 'is_fasting' => false, 'cost_price' => 10000],
            ['slug' => 'romina', 'name' => 'Tuna Pizza', 'price' => 32000, 'is_fasting' => true, 'cost_price' => 13000],
            ['slug' => 'romina', 'name' => 'Vegetable Soup', 'price' => 13000, 'is_fasting' => true, 'cost_price' => 4500],
            ['slug' => 'romina', 'name' => 'Beef Lasagna', 'price' => 34000, 'is_fasting' => false, 'cost_price' => 15000],

            // Addis Red Mebad (Piassa)
            ['slug' => 'addis-red-mebad', 'name' => 'Piassa Beef Tibs', 'price' => 33000, 'is_fasting' => false, 'cost_price' => 15000],
            ['slug' => 'addis-red-mebad', 'name' => 'Red Lentil Wat', 'price' => 15000, 'is_fasting' => true, 'cost_price' => 5500],
            ['slug' => 'addis-red-mebad', 'name' => 'Minchet Abish Wat', 'price' => 36000, 'is_fasting' => false, 'cost_price' => 16000],

            // Gusto (Kazanchis)
            ['slug' => 'gusto', 'name' => 'Margherita Pizza Woodfire', 'price' => 29000, 'is_fasting' => false, 'cost_price' => 11000],
            ['slug' => 'gusto', 'name' => 'Quattro Formaggi Pizza', 'price' => 39000, 'is_fasting' => false, 'cost_price' => 16000],
            ['slug' => 'gusto', 'name' => 'Marinara Fasting Pizza', 'price' => 22000, 'is_fasting' => true, 'cost_price' => 7000],

            // Dashen (Kazanchis)
            ['slug' => 'dashen', 'name' => 'Dashen Special Kitfo Roll', 'price' => 44000, 'is_fasting' => false, 'cost_price' => 20000],
            ['slug' => 'dashen', 'name' => 'Zilzil Tibs in Clay Pot', 'price' => 41000, 'is_fasting' => false, 'cost_price' => 19000],

            // Green Land (CMC)
            ['slug' => 'green-land', 'name' => 'CMC Roasted Goat Ribs', 'price' => 55000, 'is_fasting' => false, 'cost_price' => 26000],
            ['slug' => 'green-land', 'name' => 'Green Land Fasting Platter', 'price' => 23000, 'is_fasting' => true, 'cost_price' => 9000],
        ];

        foreach ($dishes as $dish) {
            $restaurant = $restaurants->get($dish['slug']);
            if (!$restaurant) {
                continue;
            }

            Dish::create([
                'restaurant_id' => $restaurant->id,
                'name'          => $dish['name'],
                'restaurant'    => $restaurant->name,
                'price'         => $dish['price'],
                'is_fasting'    => $dish['is_fasting'],
                'area'          => $restaurant->area,
                'cost_price'    => $dish['cost_price'],
            ]);
        }
    }
}
