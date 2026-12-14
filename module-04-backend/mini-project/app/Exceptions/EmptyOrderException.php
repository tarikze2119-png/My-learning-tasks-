<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;

class EmptyOrderException extends Exception
{
    public function __construct(string $message = 'An order must contain at least one item.')
    {
        parent::__construct($message);
    }
}
