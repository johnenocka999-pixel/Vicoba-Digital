<?php

namespace App\Repositories;

use App\Models\Contribution;
use Illuminate\Database\Eloquent\Collection;

class ContributionRepository extends BaseRepository
{
    public function __construct(Contribution $contribution)
    {
        parent::__construct($contribution);
    }

    public function getByGroup(int $groupId): Collection
    {
        return $this->model->where('group_id', $groupId)->with('user')->get();
    }

    public function getByUser(int $userId): Collection
    {
        return $this->model->where('user_id', $userId)->get();
    }

    public function getByGroupAndUser(int $groupId, int $userId): Collection
    {
        return $this->model->where('group_id', $groupId)->where('user_id', $userId)->get();
    }

    public function getTotalByGroup(int $groupId): float
    {
        return (float) $this->model->where('group_id', $groupId)->where('status', 'confirmed')->sum('amount');
    }
}
