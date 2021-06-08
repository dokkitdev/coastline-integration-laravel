<?php

namespace App\Mails;

class MissingEICRMail extends BaseMail
{
    public function __construct($to, array $data)
    {
        parent::__construct(
            $to,
            $data,
            'Missing EICR PDFs',
            'emails.missing_eicr'
        );

        $this->bcc('support@dokkit.co.uk');

        $this->attach('storage/Missing EICR PDFs.csv');
    }
}
