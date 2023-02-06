<?php

namespace App\Mails;

class PostAuditAttachmentsEmail extends BaseMail
{
    public function __construct($to, $fileName, $jobId)
    {
        $data = [
            'name' => $fileName,
            'transaction_log' => [
                'job_id' => $jobId,
            ],
        ];

        parent::__construct(
            $to,
            $data,
            $data['name'],
            'emails.post_audit_attachments'
        );

        $this->attachFromStorage($data['name']);
    }
}
