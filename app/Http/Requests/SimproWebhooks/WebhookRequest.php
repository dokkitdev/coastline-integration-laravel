<?php

namespace App\Http\Requests\SimproWebhooks;

use App\Http\Requests\Request;
use App\Services\SimproWebhookService;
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

        $simproService = app(SimproWebhookService::class);

        $secret = env('SIMPRO_WEBHOOK_SECRET');
        $body = $this->getContent();
        $header = $this->header('X-Response-Signature');

        //echo hash_hmac('sha1', $body, $secret); exit;

        if (!$simproService->requestVerification($header, $body, $secret)) {
            throw new UnprocessableEntityHttpException('Hashes do not match');
        }
    }
}