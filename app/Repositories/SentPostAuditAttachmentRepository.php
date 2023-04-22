<?php

namespace App\Repositories;

use App\Models\SentPostAuditAttachment;
use RonasIT\Support\Repositories\BaseRepository;

/**
 * @property SentPostAuditAttachment $model
 */
class SentPostAuditAttachmentRepository extends BaseRepository
{
    public function __construct()
    {
        $this->setModel(SentPostAuditAttachment::class);
    }
}
