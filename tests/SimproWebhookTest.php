<?php

namespace App\Tests;

use Symfony\Component\HttpFoundation\Response;

class SimproWebhookTest extends TestCase
{
    public function testWebhookIsOk()
    {
        $response = $this->json('post', '/simpro/webhook', [
            'ID' => 'test.updated',
            'build' => 'enterprise-sandbox-uk.simprosuite.com',
            'description' => 'Test #1 has been updated.',
            'name' => 'Test',
            'action' => 'updated',
            'reference' => [
                'testID' => 1
            ],
            'date_triggered' => '2019-12-18T11:52:29+00:00'
        ], [
            'X-Response-Signature' => 'f728460348453437dd9b70a16567a45ba15fe141'
        ]);

        $response->assertStatus(Response::HTTP_OK);
    }

    public function testWebhookIsNotVerify()
    {
        $response = $this->json('post', '/simpro/webhook', [
            'ID' => 'test.updated',
            'build' => 'enterprise-sandbox-uk.simprosuite.com',
            'description' => 'Test #1 has been updated.',
            'name' => 'Test',
            'action' => 'updated',
            'reference' => [
                'testID' => 1
            ],
            'date_triggered' => '2019-12-18T11:52:29+00:00'
        ], [
            'X-Response-Signature' => '-------------'
        ]);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function testJobCreated()
    {
        $response = $this->json('post', '/simpro/webhook', [
            'ID' => 'job.created',
            'build' => 'enterprise-sandbox-uk.simprosuite.com',
            'description' => 'Job #46944 has been created.',
            'name' => 'Job',
            'action' => 'created',
            'reference' => [
                'companyID' => 2,
                'jobID' => 4213//46944//
            ],
            'date_triggered' => '2019-12-18T12:35:47+00:00'
        ], [
            'X-Response-Signature' => '1cfac460c52dae36a1d6088982b0e178a176f639'//'b4c5b0e6bed445ec6e701f74467ba1a5df9a7dd0'//
        ]);

        $response->assertStatus(Response::HTTP_OK);

        $this->assertDatabaseHas('simpro_webhooks', [
            'id' => 2,
            'action' => 'job.created',
            'test_id' => null,
            'company_id' => 2,
            'job_id' => 4213,
            'status' => 'completed'
        ]);
    }

    public function testJobUpdated()
    {
        $response = $this->json('post', '/simpro/webhook', [
            'ID' => 'job.updated',
            'build' => 'enterprise-sandbox-uk.simprosuite.com',
            'description' => 'Job #4213 has been updated.',
            'name' => 'Job',
            'action' => 'updated',
            'reference' => [
                'companyID' => 2,
                'jobID' => 4213
            ],
            'date_triggered' => '2019-12-19T15:05:32+00:00'
        ], [
            'X-Response-Signature' => 'd141e0cad29e7183a664984b0c655d31ee15d60a'
        ]);

        $response->assertStatus(Response::HTTP_OK);
    }
}
