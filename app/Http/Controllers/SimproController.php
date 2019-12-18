<?php

namespace App\Http\Controllers;



use App\Http\Requests\Simpro\WebhookRequest;
use App\Services\SimproService;

class SimproController extends Controller
{
    public function webhook(WebhookRequest $request, SimproService $service)
    {
        $service->webhookHandler($request->validated());

        return response('OK');
    }
}
