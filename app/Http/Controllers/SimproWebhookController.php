<?php

namespace App\Http\Controllers;

use App\Http\Requests\SimproWebhooks\WebhookRequest;
use App\Services\SimproWebhookService;

class SimproWebhookController extends Controller
{
    public function webhook(WebhookRequest $request, SimproWebhookService $service)
    {
        $service->webhookHandler($request->validated());

        return response('OK');
    }
}