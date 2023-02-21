<?php

namespace App\Mails;

class CannonOrderDoesNotExistMail extends BaseMail
{
    public function __construct($to, int $simproJobId, string $primaryOrderNumber)
    {
        parent::__construct(
            $to,
            [
                'jobId' => $simproJobId,
                'primaryOrderNumber' => $primaryOrderNumber
            ],
            'Coastline Integration Error',
            'emails.cannon_order_does_not_exist'
        );
    }
}
