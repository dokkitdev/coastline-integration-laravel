<?php

namespace App\Http\Controllers;

use App\Http\Requests\Simpro\WebhookRequest;
use App\Services\SimproService;
use Symfony\Component\HttpFoundation\Response;

class SimproController extends Controller
{
    public function webhook(WebhookRequest $request, SimproService $service)
    {
        $service->webhookHandler($request->onlyValidated());

        return response('', Response::HTTP_NO_CONTENT);
    }
}