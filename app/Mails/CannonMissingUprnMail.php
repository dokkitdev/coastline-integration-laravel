<?php

namespace App\Mails;

class CannonMissingUprnMail extends BaseMail
{
    public function __construct($to, $siteId, $jobId)
    {
        $data = [
            'siteId' => $siteId,
            'jobId' => $jobId,
            'transaction_log' => [
                'job_id' => $jobId,
            ],
        ];

        parent::__construct(
            $to,
            $data,
            'Cannon missing UPRN',
            'emails.cannon_missing_uprn'
        );
    }
}
