<?php

namespace App\Exceptions;

use Exception;
use Throwable;

class ApiCallException extends Exception
{
    public function __construct(Throwable $previous = null)
    {
        parent::__construct("Api call exception", 0, $previous);
    }
}
