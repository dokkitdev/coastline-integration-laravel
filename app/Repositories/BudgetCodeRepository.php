<?php

namespace App\Repositories;

use App\Models\BudgetCode;
use RonasIT\Support\Repositories\BaseRepository;

/**
 * @property BudgetCode $model
 */
class BudgetCodeRepository extends BaseRepository
{
    public function __construct()
    {
        $this->setModel(BudgetCode::class);
    }

    public function search($filters)
    {
        return $this
            ->searchQuery($filters)
            ->with()
            ->getSearchResults();
    }
}
