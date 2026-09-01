<?php

namespace App\Listeners;

use App\Events\ContributionCreated;
use App\Events\LoanApproved;
use App\Services\LedgerService;

class CreateLedgerEntry
{
    public function __construct(
        protected LedgerService $ledgerService
    ) {}

    public function handleContribution(ContributionCreated $event): void
    {
        $this->ledgerService->recordContribution(
            $event->contribution->group_id,
            $event->contribution->user_id,
            $event->contribution->amount,
            $event->contribution->id
        );
    }

    public function handleLoan(LoanApproved $event): void
    {
        $this->ledgerService->recordLoanDisbursement(
            $event->loan->group_id,
            $event->loan->user_id,
            $event->loan->amount,
            $event->loan->id
        );
    }
}
