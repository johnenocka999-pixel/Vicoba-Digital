<?php

namespace App\Repositories;

use App\Models\TransactionLedger;
use Illuminate\Database\Eloquent\Collection;

class LedgerRepository extends BaseRepository
{
    public function __construct(TransactionLedger $ledger)
    {
        parent::__construct($ledger);
    }

    public function getByGroup(int $groupId): Collection
    {
        return $this->model->where('group_id', $groupId)->with('user')->orderBy('id', 'desc')->get();
    }

    public function getByUser(int $userId): Collection
    {
        return $this->model->where('user_id', $userId)->latest()->get();
    }

    public function getGroupBalance(int $groupId): float
    {
        $last = $this->model->where('group_id', $groupId)->orderBy('id', 'desc')->first();

        return $last ? (float) $last->balance_after : 0.00;
    }

    public function getTransactionsByType(int $groupId, string $type): Collection
    {
        return $this->model->where('group_id', $groupId)->where('type', $type)->get();
    }

    public function getTransactionsByDateRange(int $groupId, string $from, string $to): Collection
    {
        return $this->model->where('group_id', $groupId)
            ->whereBetween('created_at', [$from, $to])
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
