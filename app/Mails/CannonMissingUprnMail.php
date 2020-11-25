<?php

namespace App\Mails;

class CannonMissingUprnMail extends BaseMail
{
    public function __construct($to, array $data)
    {
        parent::__construct(
            $to,
            $data,
            'Cannon missing UPRN',
            'emails.cannon_missing_uprn'
        );
    }
}
