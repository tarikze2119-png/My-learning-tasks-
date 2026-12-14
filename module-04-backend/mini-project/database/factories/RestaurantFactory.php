<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Restaurant>
 */
class RestaurantFactory extends Factory
{
    protected $model = Restaurant::class;

    public function definition(): array
    {
        $name = fake()->company() . ' Restaurant';
        $zones = config('addiseats.zones', ['Bole', 'Kazanchis', 'Piassa', 'Arat Kilo', 'CMC', 'Ayat']);

        return [
            'name'  => $name,
            'slug'  => Str::slug($name) . '-' . fake()->unique()->numberBetween(100, 999),
            'area'  => fake()->randomElement($zones),
            'phone' => '09' . fake()->numerify('########'),
        ];
    }
}
