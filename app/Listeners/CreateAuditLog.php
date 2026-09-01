<?php

namespace App\Listeners;

use App\Events\ContributionCreated;
use App\Events\LoanApproved;
use App\Services\AuditService;

class CreateAuditLog
{
    public function __construct(
        protected AuditService $auditService
    ) {}

    public function handleContribution(ContributionCreated $event): void
    {
        $this->auditService->log(
            'CREATE',
            'Contribution',
            $event->contribution->id,
            "Contribution of {$event->contribution->amount} recorded",
            [],
            $event->contribution->toArray()
        );
    }

    public function handleLoan(LoanApproved $event): void
    {
        $this->auditService->log(
            'APPROVE',
            'Loan',
            $event->loan->id,
            "Loan of {$event->loan->amount} approved",
            ['status' => 'pending'],
            ['status' => 'approved']
        );
    }
}
