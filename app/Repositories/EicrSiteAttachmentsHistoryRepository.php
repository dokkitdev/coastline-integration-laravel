<?php

namespace App\Repositories;

use App\Models\EicrSiteAttachmentsHistory;
use RonasIT\Support\Repositories\BaseRepository;

/**
 * @property EicrSiteAttachmentsHistory $model
 */
class EicrSiteAttachmentsHistoryRepository extends BaseRepository
{
    public function __construct()
    {
        $this->setModel(EicrSiteAttachmentsHistory::class);
    }

    public function last()
    {
        return $this->getQuery()
            ->orderBy('id', 'desc')
            ->first();
    }
}
