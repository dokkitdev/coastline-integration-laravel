<?php

namespace App\Mails;

class AuthorizedOrderMail extends BaseMail
{
    public function __construct($to, array $data, ?string $serviceConnectId)
    {
        $data['transaction_log']['service_connect_id'] = $serviceConnectId;

        parent::__construct(
            $to,
            $data,
            'CHL works order > 500',
            'emails.authorized_order'
        );
    }
}
