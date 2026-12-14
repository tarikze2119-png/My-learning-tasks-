<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Addis Eats Pricing functions.
 */
function deliveryFee(string $area, int $subtotal): int
{
    // Subtotal >= 50000 santim (500 ETB) ships free (>= not >)
    if ($subtotal >= 50000) {
        return 0;
    }

    return match (strtolower(trim($area))) {
        'bole' => 5000,
        'kazanchis' => 4000,
        'piassa' => 4500,
        'arat kilo' => 4500,
        'cmc' => 7000,
        'ayat' => 8000,
        default => 6000,
    };
}

/**
 * Calculates order total including delivery fee.
 *
 * @param array<int, array{dish_id: int, name: string, price: int, qty: int}> $lines
 * @return array{lines: array, subtotal: int, delivery_fee: int, total: int, subtotal_etb: string, delivery_fee_etb: string, total_etb: string}
 */
function orderTotal(array $lines, string $area): array
{
    $subtotal = 0;
    $computedLines = [];

    foreach ($lines as $line) {
        $lineTotal = $line['price'] * $line['qty'];
        $subtotal += $lineTotal;
        $computedLines[] = [
            'dish_id' => $line['dish_id'],
            'name' => $line['name'],
            'price' => $line['price'],
            'qty' => $line['qty'],
            'line_total' => $lineTotal,
            'price_etb' => number_format($line['price'] / 100, 2) . ' ETB',
            'line_total_etb' => number_format($lineTotal / 100, 2) . ' ETB',
        ];
    }

    $fee = deliveryFee($area, $subtotal);
    $total = $subtotal + $fee;

    return [
        'area' => $area,
        'lines' => $computedLines,
        'subtotal' => $subtotal,
        'delivery_fee' => $fee,
        'total' => $total,
        'subtotal_etb' => number_format($subtotal / 100, 2) . ' ETB',
        'delivery_fee_etb' => number_format($fee / 100, 2) . ' ETB',
        'total_etb' => number_format($total / 100, 2) . ' ETB',
    ];
}
