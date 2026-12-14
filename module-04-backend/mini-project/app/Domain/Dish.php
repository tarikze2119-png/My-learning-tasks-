<?php

declare(strict_types=1);

namespace App\Domain;

use App\Support\FormatsEtb;

class Dish
{
    use FormatsEtb;

    public function __construct(
        public readonly string $name,
        public readonly string $restaurant,
        public readonly int $price, // in santim
        public readonly bool $isFasting = false,
        public readonly string $area = 'Bole'
    ) {}

    public function priceEtb(): string
    {
        return $this->toEtb($this->price);
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'restaurant' => $this->restaurant,
            'price_santim' => $this->price,
            'price_etb' => $this->priceEtb(),
            'is_fasting' => $this->isFasting,
            'area' => $this->area,
        ];
    }
}
