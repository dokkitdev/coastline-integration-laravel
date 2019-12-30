<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServiceConnect\WebhookRequest;
use App\Services\ServiceConnectService;
use Symfony\Component\HttpFoundation\Response;

class ServiceConnectController extends Controller
{
    public function webhook(WebhookRequest $request, ServiceConnectService $service)
    {
        $service->webhookHandler($request->onlyValidated());

        return response('', Response::HTTP_NO_CONTENT);
    }
}