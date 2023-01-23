<?php

namespace App\Listeners;

use App\Services\TransactionLogService;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageSent;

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
            TransactionLogService::HANDLER_MAIL_SENDING, $message->getFrom(), $message->getTo(), $message->getBody()
        );
    }

    public function messageSent(MessageSent $event)
    {
        $message = $event->message;

        $this->transactionLogService->createMailLog(
            TransactionLogService::HANDLER_MAIL_SENT, $message->getFrom(), $message->getTo(), $message->getBody()
        );
    }
}