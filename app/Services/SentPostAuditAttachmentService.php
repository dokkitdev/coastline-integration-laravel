<?php

namespace App\Services;

use App\Repositories\SentPostAuditAttachmentRepository;
use RonasIT\Support\Services\EntityService;

/**
 * @property SentPostAuditAttachmentRepository $repository
 * @mixin SentPostAuditAttachmentRepository
 */
class SentPostAuditAttachmentService extends EntityService
{
    public function __construct()
    {
        $this->setRepository(SentPostAuditAttachmentRepository::class);
    }
}
