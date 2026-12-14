<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domain\OrderStatus;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $zones = config('addiseats.zones', ['Bole', 'Kazanchis', 'Piassa', 'Arat Kilo', 'CMC', 'Ayat']);
        $subtotal = fake()->numberBetween(200, 800) * 100;
        $fee = $subtotal >= 50000 ? 0 : 5000;

        return [
            'customer_phone'      => '09' . fake()->numerify('########'),
            'area'                => fake()->randomElement($zones),
            'subtotal_santim'     => $subtotal,
            'delivery_fee_santim' => $fee,
            'total_santim'        => $subtotal + $fee,
            'status'              => fake()->randomElement(OrderStatus::cases())->value,
        ];
    }
}
