<?php

namespace App\Mails;

class EICRAttachmentsMail extends BaseMail
{
    public function __construct($to, array $data)
    {
        parent::__construct(
            $to,
            $data,
            $data['name'],
            'emails.eicr_attachments'
        );

        $this->attachFromStorage($data['name']);
    }
}
