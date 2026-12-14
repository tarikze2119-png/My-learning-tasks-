<?php

declare(strict_types=1);

namespace App\Domain;

use App\Exceptions\EmptyOrderException;
use App\Exceptions\OutsideZoneException;
use App\Support\FormatsEtb;

class Order
{
    use FormatsEtb;

    /**
     * @param array<int, OrderLine> $lines
     */
    public function __construct(
        public readonly string $customerPhone,
        public readonly string $area,
        public readonly array $lines,
        public OrderStatus $status = OrderStatus::Placed,
        private readonly ?PricingRule $pricingRule = null
    ) {
        if (empty($lines)) {
            throw new EmptyOrderException();
        }

        $validZones = config('addiseats.zones', ['Bole', 'Kazanchis', 'Piassa', 'Arat Kilo', 'CMC', 'Ayat']);
        $zoneMatch = false;
        foreach ($validZones as $zone) {
            if (strcasecmp($zone, $area) === 0) {
                $zoneMatch = true;
                break;
            }
        }
        if (!$zoneMatch) {
            throw new OutsideZoneException($area);
        }
    }

    public function subtotal(): int
    {
        return array_sum(array_map(fn(OrderLine $line) => $line->lineTotal(), $this->lines));
    }

    public function deliveryFee(): int
    {
        $rule = $this->pricingRule ?? new StandardRule();
        return $rule->feeFor($this->area, $this->subtotal());
    }

    public function total(): int
    {
        return $this->subtotal() + $this->deliveryFee();
    }

    public function subtotalEtb(): string
    {
        return $this->toEtb($this->subtotal());
    }

    public function deliveryFeeEtb(): string
    {
        return $this->toEtb($this->deliveryFee());
    }

    public function totalEtb(): string
    {
        return $this->toEtb($this->total());
    }
}
