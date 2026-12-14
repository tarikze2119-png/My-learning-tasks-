<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Dish;
use App\Models\Order;
use App\Models\OrderLine;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderLine>
 */
class OrderLineFactory extends Factory
{
    protected $model = OrderLine::class;

    public function definition(): array
    {
        $unitPrice = fake()->numberBetween(150, 400) * 100;
        $qty = fake()->numberBetween(1, 3);

        return [
            'order_id'          => Order::factory(),
            'dish_id'           => Dish::factory(),
            'dish_name'         => fake()->words(2, true),
            'unit_price_santim' => $unitPrice,
            'quantity'          => $qty,
            'line_total_santim' => $unitPrice * $qty,
        ];
    }
}
