<?php

namespace App\Mails;

class AuthorizedOrderMail extends BaseMail
{
    public function __construct($to, array $data)
    {
        parent::__construct(
            $to,
            $data,
            'Authorized CHL Work Order',
            'emails.authorized_order'
        );
    }
}
