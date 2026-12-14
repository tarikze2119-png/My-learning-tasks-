<?php

declare(strict_types=1);

namespace App\Support;

trait FormatsEtb
{
    /**
     * Formats an integer santim amount into ETB representation.
     */
    public function toEtb(int $santim): string
    {
        return number_format($santim / 100, 2) . ' ETB';
    }
}
