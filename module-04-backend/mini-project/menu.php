<?php

declare(strict_types=1);

/**
 * Addis Eats Menu Report (Day 52 Mini-Project)
 */

$dishes = [
    [
        'name' => 'Doro Wat',
        'restaurant' => 'Yod Abyssinia',
        'price' => 45000, // in santim
        'is_fasting' => false,
    ],
    [
        'name' => 'Special Kitfo',
        'restaurant' => 'Yod Abyssinia',
        'price' => 42000,
        'is_fasting' => false,
    ],
    [
        'name' => 'Beyaynetu',
        'restaurant' => 'Yod Abyssinia',
        'price' => 24000,
        'is_fasting' => true,
    ],
    [
        'name' => 'Shiro Tegabino',
        'restaurant' => 'Kategna',
        'price' => 18000,
        'is_fasting' => true,
    ],
    [
        'name' => 'Gomen Besiga',
        'restaurant' => 'Kategna',
        'price' => 29000,
        'is_fasting' => false,
    ],
    [
        'name' => 'Bozena Shiro',
        'restaurant' => 'Kategna',
        'price' => 26000,
        'is_fasting' => false,
    ],
    [
        'name' => 'Classic Cheeseburger',
        'restaurant' => 'Sishu',
        'price' => 32000,
        'is_fasting' => false,
    ],
    [
        'name' => 'Veggie Burger',
        'restaurant' => 'Sishu',
        'price' => 25000,
        'is_fasting' => true,
    ],
];

function formatEtb(int $santim): string
{
    return number_format($santim / 100, 2) . ' ETB';
}

function fastingLabel(bool $isFasting): string
{
    return match ($isFasting) {
        true => '[Fasting]',
        false => '[Non-Fasting]',
    };
}

// 1. Sort dishes by price ascending using usort
$sortedDishes = $dishes;
usort($sortedDishes, fn(array $a, array $b): int => $a['price'] <=> $b['price']);

// 2. Count fasting dishes using array_filter
$fastingDishes = array_filter($dishes, fn(array $d): bool => $d['is_fasting']);
$fastingCount = count($fastingDishes);

// 3. Cheapest dish
$cheapest = $sortedDishes[0];

// 4. Average price using array_map and array_sum
$prices = array_map(fn(array $d): int => $d['price'], $dishes);
$totalSum = array_sum($prices);
$averagePriceSantim = (int) round($totalSum / count($dishes));

// Print formatted report
echo "=====================================================================\n";
echo "                   ADDIS EATS MENU REPORT (DAY 52)                   \n";
echo "=====================================================================\n\n";

echo "ALL DISHES (Sorted by Price):\n";
echo str_pad("Dish Name", 25) . str_pad("Restaurant", 18) . str_pad("Type", 16) . "Price\n";
echo str_repeat("-", 69) . "\n";

foreach ($sortedDishes as $dish) {
    echo str_pad($dish['name'], 25)
        . str_pad($dish['restaurant'], 18)
        . str_pad(fastingLabel($dish['is_fasting']), 16)
        . formatEtb($dish['price']) . "\n";
}

echo str_repeat("=", 69) . "\n";
echo "SUMMARY METRICS:\n";
echo "- Total Dishes:      " . count($dishes) . "\n";
echo "- Fasting Options:   " . $fastingCount . "\n";
echo "- Cheapest Dish:     " . $cheapest['name'] . " (" . formatEtb($cheapest['price']) . ") by " . $cheapest['restaurant'] . "\n";
echo "- Average Price:     " . formatEtb($averagePriceSantim) . "\n";
echo "=====================================================================\n";
