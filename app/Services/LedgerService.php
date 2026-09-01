<?php

namespace App\Services;

use App\Models\TransactionLedger;
use App\Repositories\LedgerRepository;
use Illuminate\Support\Facades\DB;

class LedgerService
{
    public function __construct(
        protected LedgerRepository $ledgerRepository
    ) {}

    public function recordContribution(int $groupId, int $userId, float $amount, int $contributionId): TransactionLedger
    {
        return $this->createEntry($groupId, $userId, 'contribution', 'IN', $amount, 'Contribution', $contributionId, 'Contribution recorded');
    }

    public function recordLoanDisbursement(int $groupId, int $userId, float $amount, int $loanId): TransactionLedger
    {
        return $this->createEntry($groupId, $userId, 'loan_disbursement', 'OUT', $amount, 'Loan', $loanId, 'Loan disbursement');
    }

    public function recordRepayment(int $groupId, int $userId, float $amount, int $loanId): TransactionLedger
    {
        return $this->createEntry($groupId, $userId, 'loan_repayment', 'IN', $amount, 'Loan', $loanId, 'Loan repayment received');
    }

    public function recordFine(int $groupId, int $userId, float $amount, int $fineId): TransactionLedger
    {
        return $this->createEntry($groupId, $userId, 'fine', 'IN', $amount, 'Fine', $fineId, 'Fine applied');
    }

    public function recordWithdrawal(int $groupId, int $userId, float $amount, int $referenceId): TransactionLedger
    {
        return $this->createEntry($groupId, $userId, 'withdrawal', 'OUT', $amount, 'Withdrawal', $referenceId, 'Member withdrawal payout');
    }

    public function recordDividend(int $groupId, int $userId, float $amount, int $referenceId): TransactionLedger
    {
        return $this->createEntry($groupId, $userId, 'dividend', 'OUT', $amount, 'Dividend', $referenceId, 'Dividend distribution');
    }

    public function getGroupBalance(int $groupId): float
    {
        return $this->ledgerRepository->getGroupBalance($groupId);
    }

    public function createEntry(int $groupId, ?int $userId, string $type, string $direction, float $amount, string $referenceType, int $referenceId, string $description): TransactionLedger
    {
        return DB::transaction(function () use ($groupId, $userId, $type, $direction, $amount, $referenceType, $referenceId, $description) {
            $balanceBefore = $this->getGroupBalance($groupId);
            $balanceAfter = $direction === 'IN' ? $balanceBefore + $amount : $balanceBefore - $amount;
            if ($balanceAfter < 0) {
                throw new \RuntimeException('Insufficient group balance for this transaction');
            }

            return $this->ledgerRepository->create([
                'group_id' => $groupId,
                'user_id' => $userId,
                'type' => $type,
                'direction' => $direction,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'description' => $description,
            ]);
        });
    }

    public function reverseEntry(string $referenceType, int $referenceId, string $description = 'Entry reversed'): void
    {
        $entry = TransactionLedger::where('reference_type', $referenceType)
            ->where('reference_id', $referenceId)->latest()->first();
        if (! $entry) {
            return;
        }
        $reverseDirection = $entry->direction === 'IN' ? 'OUT' : 'IN';
        $this->createEntry(
            $entry->group_id, $entry->user_id, $entry->type.'_reversal',
            $reverseDirection, $entry->amount, $referenceType,
            $referenceId, $description
        );
    }

    public function getLedgerByGroup(int $groupId)
    {
        return $this->ledgerRepository->getByGroup($groupId);
    }
}
