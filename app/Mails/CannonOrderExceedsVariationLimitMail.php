<?php

namespace App\Mails;

class CannonOrderExceedsVariationLimitMail extends BaseMail
{
    public function __construct($to, int $simproJobId, string $subcontractOrderId)
    {
        parent::__construct(
            $to,
            [
                'jobId' => $simproJobId,
                'subcontractOrderId' => $subcontractOrderId
            ],
            'Coastline Integration Error',
            'emails.cannon_order_exceeds_variation_limit'
        );
    }
}
