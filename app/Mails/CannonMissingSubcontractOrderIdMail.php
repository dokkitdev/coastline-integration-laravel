<?php

namespace App\Mails;

class CannonMissingSubcontractOrderIdMail extends BaseMail
{
    public function __construct($to, array $data)
    {
        parent::__construct(
            $to,
            $data,
            'Cannon missing SubcontractOrderId',
            'emails.cannon_missing_subcontract_order_id'
        );
    }
}
