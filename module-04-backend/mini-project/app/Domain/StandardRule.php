<?php

declare(strict_types=1);

namespace App\Domain;

class StandardRule implements PricingRule
{
    public function feeFor(string $area, int $subtotal): int
    {
        $threshold = config('addiseats.free_delivery_threshold', 50000);
        if ($subtotal >= $threshold) {
            return 0;
        }

        $baseFees = config('addiseats.base_fees', [
            'Bole' => 5000,
            'Kazanchis' => 4000,
            'Piassa' => 4500,
            'Arat Kilo' => 4500,
            'CMC' => 7000,
            'Ayat' => 8000,
        ]);

        foreach ($baseFees as $zone => $fee) {
            if (strcasecmp($zone, $area) === 0) {
                return $fee;
            }
        }

        return 6000;
    }
}
