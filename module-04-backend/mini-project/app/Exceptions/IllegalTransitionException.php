<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;

class IllegalTransitionException extends Exception
{
    public function __construct(string $fromStatus, string $toStatus)
    {
        parent::__construct("Cannot transition order status from '{$fromStatus}' to '{$toStatus}'.");
    }
}
