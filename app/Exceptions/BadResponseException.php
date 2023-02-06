<?php

namespace App\Exceptions;

use Exception;
use GuzzleHttp\Psr7\Response;

class BadResponseException extends Exception
{
    protected $response;

    public function __construct(Response $response)
    {
        parent::__construct($response->getReasonPhrase(), $response->getStatusCode());

        $this->response = $response;
    }

    public function getResponse(): Response
    {
        return $this->response;
    }
}
