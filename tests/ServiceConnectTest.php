<?php

namespace App\Tests;

use App\Mails\AuthorisedOrderMail;
use Symfony\Component\HttpFoundation\Response;

class ServiceConnectTest extends TestCase
{
    public function testAuthorizedOrderWebhook()
    {
        $response = $this->json('post', '/service-connect/webhook', [
            'OrderNo' => 'CHL 2020',
            'UPRNCustomField' => 'PARCENY019',
            'DueDate' => '2019-11-17',
            'ResponseTime' => 'Planned work - No response time required',
            'JobDescription' => 'Refurbish external...'
        ]);

        $response->assertStatus(Response::HTTP_OK);

        $this->assertMailEquals(AuthorisedOrderMail::class, [
            [
                'emails' => env('BLUEFLAME_EMAIL'),
                'fixture' => 'authorised_order.html'
            ]
        ]);
    }
}
