<?php

namespace App\Mails;

class AuthorizedOrderMail extends BaseMail
{
    public function __construct($to, array $data)
    {
        parent::__construct(
            $to,
            $data,
            'Authorised CHL Work Order',
            'emails.authorised_order'
        );
    }
}
