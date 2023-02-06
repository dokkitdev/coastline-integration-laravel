<?php

namespace App\Listeners;

use App\Services\TransactionLogService;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Arr;

class LogMails
{
    protected $transactionLogService;

    public function __construct()
    {
        $this->transactionLogService = app(TransactionLogService::class);
    }

    public function messageSending(MessageSending $event)
    {
        $message = $event->message;

        $this->transactionLogService->createMailLog(
            TransactionLogService::HANDLER_MAIL_SENDING,
            Arr::get($event->data, 'transaction_log.job_id'),
            Arr::get($event->data, 'transaction_log.service_connect_id'),
            $message->getFrom(),
            $message->getTo(),
            $message->getBody()
        );
    }

    public function messageSent(MessageSent $event)
    {
        $message = $event->message;

        $this->transactionLogService->createMailLog(
            TransactionLogService::HANDLER_MAIL_SENT,
            Arr::get($event->data, 'transaction_log.job_id'),
            Arr::get($event->data, 'transaction_log.service_connect_id'),
            $message->getFrom(),
            $message->getTo(),
            $message->getBody()
        );
    }
}