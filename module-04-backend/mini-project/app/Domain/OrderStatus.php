<?php

declare(strict_types=1);

namespace App\Domain;

enum OrderStatus: string
{
    case Placed = 'placed';
    case Preparing = 'preparing';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Placed => 'Order Placed',
            self::Preparing => 'Preparing in Kitchen',
            self::Delivered => 'Delivered to Customer',
            self::Cancelled => 'Order Cancelled',
        };
    }

    /**
     * Determine if transitioning to the target status is allowed.
     */
    public function canTransitionTo(OrderStatus $target): bool
    {
        return match ($this) {
            self::Placed => in_array($target, [self::Preparing, self::Cancelled], true),
            self::Preparing => in_array($target, [self::Delivered], true),
            self::Delivered, self::Cancelled => false,
        };
    }
}
