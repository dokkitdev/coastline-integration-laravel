<?php

namespace App\Services;

use App\Repositories\TransactionLogRepository;
use RonasIT\Support\Services\EntityService;

/**
 * @property TransactionLogRepository $repository
 */
class TransactionLogService extends EntityService
{
    public function __construct()
    {
        $this->setRepository(TransactionLogRepository::class);
    }
}
