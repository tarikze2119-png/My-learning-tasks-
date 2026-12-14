<?php

declare(strict_types=1);

namespace App\Domain;

class PromoRule implements PricingRule
{
    public function __construct(private int $discountPercent = 50) {}

    public function feeFor(string $area, int $subtotal): int
    {
        $standard = (new StandardRule())->feeFor($area, $subtotal);
        $discounted = (int) round($standard * (1 - ($this->discountPercent / 100)));

        return max(0, $discounted);
    }
}
