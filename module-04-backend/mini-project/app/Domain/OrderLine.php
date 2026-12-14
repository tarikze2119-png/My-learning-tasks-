<?php

declare(strict_types=1);

namespace App\Domain;

use App\Support\FormatsEtb;

class OrderLine
{
    use FormatsEtb;

    public function __construct(
        public readonly Dish $dish,
        public readonly int $quantity
    ) {}

    public function lineTotal(): int
    {
        return $this->dish->price * $this->quantity;
    }

    public function lineTotalEtb(): string
    {
        return $this->toEtb($this->lineTotal());
    }
}
