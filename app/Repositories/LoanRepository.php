<?php

namespace App\Repositories;

use App\Models\Loan;
use Illuminate\Database\Eloquent\Collection;

class LoanRepository extends BaseRepository
{
    public function __construct(Loan $loan)
    {
        parent::__construct($loan);
    }

    public function getByGroup(int $groupId): Collection
    {
        return $this->model->where('group_id', $groupId)->with('user', 'repayments')->get();
    }

    public function getByUser(int $userId): Collection
    {
        return $this->model->where('user_id', $userId)->with('repayments')->get();
    }

    public function getPendingApprovals(int $groupId): Collection
    {
        return $this->model->where('group_id', $groupId)->where('status', 'pending')->with('user')->get();
    }

    public function getActiveLoans(int $groupId): Collection
    {
        return $this->model->where('group_id', $groupId)->where('status', 'active')->with('user')->get();
    }
}
