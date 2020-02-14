<?php

namespace App\Services;

use App\Repositories\BudgetCodeRepository;
use RonasIT\Support\Services\EntityService;

/**
 * @property BudgetCodeRepository $repository
 */
class BudgetCodeService extends EntityService
{
    public function __construct()
    {
        $this->setRepository(BudgetCodeRepository::class);
    }
}
