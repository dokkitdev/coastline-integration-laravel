<?php

namespace App\Exceptions;

use Exception;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class BeforeLoggedJobDoesntExistException extends Exception
{
    public function __construct($message = '', $code = 0, Throwable $previous = null)
    {
        parent::__construct('Before logged Job doesn\'t exist', Response::HTTP_INTERNAL_SERVER_ERROR, $previous);
    }
}
