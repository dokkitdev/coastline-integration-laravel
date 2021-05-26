<?php

namespace App\Mails;

class CP12AttachmentsMail extends BaseMail
{
    public function __construct($to, array $data)
    {
        parent::__construct(
            $to,
            $data,
            $data['name'],
            'emails.cp12_attachments'
        );

        $this->attachFromStorage($data['name']);
    }
}
