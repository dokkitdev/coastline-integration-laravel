<?php

namespace App\Exceptions;

use Exception;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class EmptyAssetTypeException extends Exception
{
    public function __construct($message = '', $code = 0, Throwable $previous = null)
    {
        parent::__construct('AssetType is empty', Response::HTTP_INTERNAL_SERVER_ERROR, $previous);
    }
}
