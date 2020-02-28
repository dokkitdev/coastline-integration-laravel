<?php

namespace App\Tests;

use App\Mails\AuthorizedOrderMail;
use App\Models\TransactionLog;
use Symfony\Component\HttpFoundation\Response;

class ServiceConnectTest extends TestCase
{
    public function testAuthorizedOrderWebhookSuccess()
    {
        $response = $this->json('post', '/service-connect/webhook', [
            'OrderNo' => 'CHL 2020',
            'UPRNCustomField' => 'PARCENY019',
            'DueDate' => '2019-11-17',
            'ResponseTime' => 'Planned work - No response time required',
            'JobDescription' => 'Refurbish external...',
            'SubcontractOrderId' => '10000'
        ]);

        $response->assertStatus(Response::HTTP_OK);

        $this->assertMailEquals(AuthorizedOrderMail::class, [
            [
                'emails' => config('app.blueflame_email'),
                'fixture' => 'authorised_order.html',
                'subject' => 'Authorized CHL Work Order',
            ]
        ]);

        $transactionLog = TransactionLog::where('id', '>', 3)->get()->toArray();

        $this->assertEqualsFixture('authorized_order_webhook.json', $transactionLog);
    }
}
