<?php

namespace App\Repositories;

use Illuminate\Support\Arr;
use RonasIT\Support\Repositories\BaseRepository;
use App\Models\SimproWebhook;

/**
 * @property SimproWebhook $model
 */
class SimproWebhookRepository extends BaseRepository
{
    public function __construct()
    {
        $this->setModel(SimproWebhook::class);
    }

    public function search($filters)
    {
        return $this
            ->searchQuery($filters)
            ->with()
            ->getSearchResults();
    }
}
