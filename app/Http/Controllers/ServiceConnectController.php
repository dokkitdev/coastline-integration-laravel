<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServiceConnect\WebhookRequest;
use App\Services\ServiceConnectService;

class ServiceConnectController extends Controller
{
    public function webhook(WebhookRequest $request, ServiceConnectService $service)
    {
        $service->webhookHandler($request->validated());

        return response('OK');
    }
}