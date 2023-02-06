<?php

namespace App\Mails;

class CannonMissingSubcontractOrderIdMail extends BaseMail
{
    public function __construct($to, ?int $jobId)
    {
        $data = [
            'jobId' => $jobId,
            'transaction_log' => [
                'job_id' => $jobId,
            ],
        ];

        parent::__construct(
            $to,
            $data,
            'Cannon missing SubcontractOrderId',
            'emails.cannon_missing_subcontract_order_id'
        );
    }
}
