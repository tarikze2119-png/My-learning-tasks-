<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\OrderStatus;
use App\Models\Dish;
use App\Models\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $boleDishes = Dish::where('area', 'Bole')->take(3)->get();
        if ($boleDishes->count() < 2) {
            return;
        }

        // Order 1: Placed in Bole
        $subtotal = ($boleDishes[0]->price * 2) + ($boleDishes[1]->price * 1);
        $fee = $subtotal >= 50000 ? 0 : 5000;

        $order1 = Order::create([
            'customer_phone'      => '0911223344',
            'area'                => 'Bole',
            'subtotal_santim'     => $subtotal,
            'delivery_fee_santim' => $fee,
            'total_santim'        => $subtotal + $fee,
            'status'              => OrderStatus::Placed,
        ]);

        $order1->lines()->create([
            'dish_id'           => $boleDishes[0]->id,
            'dish_name'         => $boleDishes[0]->name,
            'unit_price_santim' => $boleDishes[0]->price,
            'quantity'          => 2,
            'line_total_santim' => $boleDishes[0]->price * 2,
        ]);

        $order1->lines()->create([
            'dish_id'           => $boleDishes[1]->id,
            'dish_name'         => $boleDishes[1]->name,
            'unit_price_santim' => $boleDishes[1]->price,
            'quantity'          => 1,
            'line_total_santim' => $boleDishes[1]->price * 1,
        ]);

        // Order 2: Delivered in Kazanchis
        $kazanchisDishes = Dish::where('area', 'Kazanchis')->take(2)->get();
        if ($kazanchisDishes->count() >= 1) {
            $dish = $kazanchisDishes[0];
            $subtotal2 = $dish->price * 2;
            $fee2 = $subtotal2 >= 50000 ? 0 : 4000;

            $order2 = Order::create([
                'customer_phone'      => '0922334455',
                'area'                => 'Kazanchis',
                'subtotal_santim'     => $subtotal2,
                'delivery_fee_santim' => $fee2,
                'total_santim'        => $subtotal2 + $fee2,
                'status'              => OrderStatus::Delivered,
            ]);

            $order2->lines()->create([
                'dish_id'           => $dish->id,
                'dish_name'         => $dish->name,
                'unit_price_santim' => $dish->price,
                'quantity'          => 2,
                'line_total_santim' => $subtotal2,
            ]);
        }
    }
}
