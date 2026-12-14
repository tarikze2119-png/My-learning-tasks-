<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;

class OutsideZoneException extends Exception
{
    public function __construct(
        public readonly string $area,
        string $message = 'The requested delivery area is outside the active delivery zones.'
    ) {
        parent::__construct($message);
    }
}
