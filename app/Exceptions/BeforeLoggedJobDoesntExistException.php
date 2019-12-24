<?php

namespace App\Exceptions;

use Exception;
use Throwable;

class BeforeLoggedJobDoesntExistException extends Exception
{
    public function __construct($message = "", $code = 0, Throwable $previous = null)
    {
        parent::__construct('Before logged Job doesn\'t exist', 500, $previous);
    }
}
