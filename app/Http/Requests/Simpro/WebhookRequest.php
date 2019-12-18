<?php

namespace App\Http\Requests\Simpro;

use App\Http\Requests\Request;
use App\Services\SimproService;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class WebhookRequest extends Request
{
    public function rules()
    {
        return [
            'ID' => 'required|string',
            'reference.testID' => 'integer',
            'reference.companyID' => 'integer',
            'reference.jobID' => 'integer'
        ];
    }

    public function validateResolved()
    {
        parent::validateResolved();

        $simproService = app(SimproService::class);

        $secret = env('SIMPRO_WEBHOOK_SECRET');
        $body = $this->getContent();
        $header = $this->header('X-Response-Signature');

        //echo hash_hmac('sha1', $body, $secret); exit;

        if (!$simproService->requestVerification($header, $body, $secret)) {
            throw new UnprocessableEntityHttpException('Hashes do not match');
        }
    }
}