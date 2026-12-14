<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Dish;
use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dish>
 */
class DishFactory extends Factory
{
    protected $model = Dish::class;

    public function definition(): array
    {
        $dishNames = [
            'Doro Wat', 'Special Kitfo', 'Shiro Tegabino', 'Beyaynetu',
            'Shekla Tibs', 'Gomen Besiga', 'Bozena Shiro', 'Zilzil Tibs',
            'Quanta Firfir', 'Misir Wat', 'Atkilt Wat', 'Kik Alicha',
            'Derek Tibs', 'Dulet', 'Fish Cutlet', 'Asa Gulash'
        ];

        $price = fake()->numberBetween(150, 600) * 100; // in santim (150.00 to 600.00 ETB)
        $costPrice = (int) round($price * 0.55); // 55% food cost

        return [
            'restaurant_id' => Restaurant::factory(),
            'name'          => fake()->randomElement($dishNames) . ' ' . fake()->word(),
            'restaurant'    => fake()->company(),
            'price'         => $price,
            'is_fasting'    => fake()->boolean(40),
            'area'          => fake()->randomElement(config('addiseats.zones', ['Bole', 'Kazanchis'])),
            'cost_price'    => $costPrice,
        ];
    }
}
