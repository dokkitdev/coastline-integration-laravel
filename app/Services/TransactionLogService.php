<?php

namespace App\Services;

use App\Repositories\TransactionLogRepository;
use RonasIT\Support\Services\EntityService;

/**
 * @property TransactionLogRepository $repository
 * @mixin TransactionLogRepository
 */
class TransactionLogService extends EntityService
{
    const HANDLE_STATUS_NEW = 'new';
    const HANDLE_STATUS_ERROR = 'error';
    const HANDLE_STATUS_SUCCESS = 'success';
    const HANDLE_STATUS_WRONG_CUSTOMER = 'wrong_customer';
    const HANDLE_STATUS_TURNED_OFF = 'turned_off';
    const HANDLE_STATUS_RETRY = 'retry';

    const CP12_JOB_ERROR = 'error';
    const CP12_JOB_SUCCESS = 'success';
    const CP12_JOB_FALSE = 'false';
    const CP12_JOB_REPARSE = 'reparse';

    public function __construct()
    {
        $this->setRepository(TransactionLogRepository::class);
    }

    public function search($filters)
    {
        return $this->repository
            ->searchQuery($filters)
            ->filterBy('handler')
            ->filterBy('status')
            ->with()
            ->getSearchResults();
    }
}
