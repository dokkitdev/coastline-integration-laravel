<?php

namespace App\Services;

use App\Repositories\TransactionLogRepository;
use RonasIT\Support\Services\EntityService;

/**
 * @property TransactionLogRepository $repository
 */
class TransactionLogService extends EntityService
{
    const HANDLE_STATUS_NEW = 'new';
    const HANDLE_STATUS_ERROR = 'error';
    const HANDLE_STATUS_SUCCESS = 'success';
    const HANDLE_STATUS_WRONG_CUSTOMER = 'wrong_customer';

    public function __construct()
    {
        $this->setRepository(TransactionLogRepository::class);
    }
}
