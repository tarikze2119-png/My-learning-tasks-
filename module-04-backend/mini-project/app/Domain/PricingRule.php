<?php

declare(strict_types=1);

namespace App\Domain;

interface PricingRule
{
    /**
     * Calculates the delivery fee in santim for the given area and order subtotal.
     */
    public function feeFor(string $area, int $subtotal): int;
}
