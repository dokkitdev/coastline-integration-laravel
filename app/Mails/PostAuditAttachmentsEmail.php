<?php

namespace App\Mails;

class PostAuditAttachmentsEmail extends BaseMail
{
    public function __construct($to, array $data)
    {
        parent::__construct(
            $to,
            $data,
            $data['name'],
            'emails.post_audit_attachments'
        );

        $this->attachFromStorage($data['name']);
    }
}
