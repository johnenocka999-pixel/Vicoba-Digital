<?php

namespace App\Services;

use App\Events\LoanApproved;
use App\Models\GroupMember;
use App\Models\Loan;
use App\Repositories\LoanRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LoanService
{
    public function __construct(
        protected LoanRepository $loanRepository,
        protected LedgerService $ledgerService,
        protected AuditService $auditService,
        protected NotificationService $notificationService
    ) {}

    public function applyForLoan(int $groupId, int $userId, float $amount, string $purpose, float $interestRate = 10, int $durationWeeks = 4): Loan
    {
        $user = \App\Models\User::findOrFail($userId);
        $maxLoan = $user->getMaxLoanAmount($groupId);

        if ($amount > $maxLoan) {
            throw new \RuntimeException("Loan amount exceeds contribution-based limit. You can borrow up to {$maxLoan} TSh based on your total contributions.");
        }

        $membership = GroupMember::where('group_id', $groupId)
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->first();

        if (! $membership || ! $membership->activated_at) {
            throw new \RuntimeException("You must be an active member to apply for a loan.");
        }

        $activatedAt = Carbon::parse($membership->activated_at);
        $eligibleAt = $activatedAt->copy()->addWeeks(4);
        if (now()->lessThan($eligibleAt)) {
            $weeksRemaining = (int) now()->diffInWeeks($eligibleAt, false);
            if ($weeksRemaining <= 0) {
                $weeksRemaining = 1;
            }
            throw new \RuntimeException("You can apply for a loan after being an active member for 4 weeks. Please wait {$weeksRemaining} more week(s).");
        }

        return DB::transaction(function () use ($groupId, $userId, $amount, $purpose, $interestRate, $durationWeeks) {
            $totalPayable = $amount + ($amount * $interestRate / 100);
            $loan = $this->loanRepository->create([
                'group_id' => $groupId,
                'user_id' => $userId,
                'amount' => $amount,
                'interest_rate' => $interestRate,
                'total_payable' => $totalPayable,
                'duration_weeks' => $durationWeeks,
                'purpose' => $purpose,
                'status' => 'pending',
            ]);
            $this->auditService->log('CREATE', 'Loan', $loan->id, "Loan application of {$amount} TSh submitted", [], $loan->toArray());
            $this->notificationService->notifyUser($userId, __('messages.notif_loan_application_submitted'), __('messages.notif_loan_application_submitted_msg', ['amount' => number_format($amount)]), 'info', 'Loan', $loan->id, 'loan');

            return $loan;
        });
    }

    public function approveLoan(int $loanId, int $approvedBy, ?string $reason = null): Loan
    {
        $loan = DB::transaction(function () use ($loanId, $approvedBy, $reason) {
            $loan = $this->loanRepository->findOrFail($loanId);

            $loan->load('guarantors');
            if ($loan->guarantors->count() > 0 && $loan->guarantors->where('status', 'approved')->count() !== $loan->guarantors->count()) {
                throw new \RuntimeException(__('messages.guarantors_not_all_approved'));
            }

            $loan->update([
                'status' => 'approved',
                'approved_by' => $approvedBy,
                'approved_at' => now(),
                'notes' => $reason,
            ]);
            $loan = $loan->fresh();
            $this->generateAmortizationSchedule($loan);

            $this->auditService->log('APPROVE', 'Loan', $loan->id, "Loan of {$loan->amount} TSh approved", ['status' => 'pending'], ['status' => 'approved']);

            $this->notificationService->notifyUser($loan->user_id, __('messages.notif_loan_approved'), __('messages.notif_loan_approved_msg', ['amount' => number_format($loan->amount)]), 'success', 'Loan', $loan->id, 'loan');

            $this->notificationService->notifyGroupRole($loan->group_id, 'treasurer', __('messages.notif_loan_needs_disbursement'), __('messages.notif_loan_needs_disbursement_msg', ['id' => $loan->id, 'amount' => number_format($loan->amount), 'name' => $loan->user->name]), 'info', 'Loan', $loan->id, 'loan');
            $this->notificationService->notifyGroupRole($loan->group_id, 'chairperson', __('messages.notif_loan_approved_chairperson'), __('messages.notif_loan_approved_chairperson_msg', ['id' => $loan->id, 'amount' => number_format($loan->amount), 'name' => $loan->user->name]), 'info', 'Loan', $loan->id, 'loan');

            $this->notificationService->notifyGroup(
                $loan->group_id,
                __('messages.notif_loan_approved_group'),
                __('messages.notif_loan_approved_group_msg', ['name' => $loan->user->name, 'amount' => number_format($loan->amount)]),
                'success',
                'Loan',
                $loan->id,
                'loan',
                $loan->user_id
            );

            return $loan;
        });
        event(new LoanApproved($loan));

        return $loan;
    }

    public function disburseLoan(int $loanId, int $userId): Loan
    {
        return DB::transaction(function () use ($loanId, $userId) {
            $loan = $this->loanRepository->findOrFail($loanId);

            if ($loan->status !== 'approved') {
                throw new \RuntimeException('Loan must be approved before disbursement.');
            }

            $loan->update([
                'status' => 'active',
                'disbursed_by' => $userId,
                'disbursed_at' => now(),
            ]);
            $loan = $loan->fresh();

            $this->ledgerService->recordLoanDisbursement($loan->group_id, $loan->user_id, $loan->amount, $loan->id);

            $this->auditService->log('DISBURSE', 'Loan', $loan->id, "Loan of {$loan->amount} TSh disbursed", ['status' => 'approved'], ['status' => 'active']);

            $this->notificationService->notifyUser($loan->user_id, __('messages.notif_loan_disbursed'), __('messages.notif_loan_disbursed_msg', ['amount' => number_format($loan->amount)]), 'success', 'Loan', $loan->id, 'loan');

            $this->notificationService->notifyGroup(
                $loan->group_id,
                __('messages.notif_loan_disbursed_group'),
                __('messages.notif_loan_disbursed_group_msg', ['amount' => number_format($loan->amount)]),
                'info',
                'Loan',
                $loan->id,
                'loan',
                $loan->user_id
            );

            return $loan;
        });
    }

    public function rejectLoan(int $loanId, int $approvedBy, ?string $reason = null): Loan
    {
        return DB::transaction(function () use ($loanId, $approvedBy, $reason) {
            $loan = $this->loanRepository->findOrFail($loanId);
            $oldStatus = $loan->status;
            $loan->update(['status' => 'rejected', 'approved_by' => $approvedBy, 'notes' => $reason]);
            $this->auditService->log('REJECT', 'Loan', $loan->id, "Loan of {$loan->amount} TSh rejected", ['status' => $oldStatus], ['status' => 'rejected']);
            $this->notificationService->notifyUser($loan->user_id, __('messages.notif_loan_rejected'), $reason ? __('messages.notif_loan_rejected_reason', ['amount' => number_format($loan->amount), 'reason' => $reason]) : __('messages.notif_loan_rejected_msg', ['amount' => number_format($loan->amount)]), 'error', 'Loan', $loan->id, 'loan');
            $this->notificationService->notifyGroupRole($loan->group_id, 'treasurer', __('messages.notif_loan_rejected_chairperson'), $reason ? __('messages.notif_loan_rejected_chairperson_reason', ['id' => $loan->id, 'amount' => number_format($loan->amount), 'name' => $loan->user->name, 'reason' => $reason]) : __('messages.notif_loan_rejected_chairperson_msg', ['id' => $loan->id, 'amount' => number_format($loan->amount), 'name' => $loan->user->name]), 'info', 'Loan', $loan->id, 'loan');

            $this->notificationService->notifyGroup(
                $loan->group_id,
                __('messages.notif_loan_rejected_group'),
                __('messages.notif_loan_rejected_group_msg', ['name' => $loan->user->name, 'amount' => number_format($loan->amount)]),
                'warning',
                'Loan',
                $loan->id,
                'loan',
                $loan->user_id
            );

            return $loan->fresh();
        });
    }

    public function processRepayment(int $loanId, float $amount, ?string $notes = null, ?int $recordedBy = null): Loan
    {
        return DB::transaction(function () use ($loanId, $amount, $notes, $recordedBy) {
            $loan = $this->loanRepository->findOrFail($loanId);
            $repayment = $loan->repayments()->create([
                'loan_id' => $loanId,
                'amount' => $amount,
                'payment_date' => now(),
                'notes' => $notes,
                'recorded_by' => $recordedBy,
            ]);
            $this->ledgerService->recordRepayment($loan->group_id, $loan->user_id, $amount, $loan->id);
            $totalPaid = $loan->repayments()->sum('amount');
            if ($totalPaid >= $loan->total_payable) {
                $loan->update(['status' => 'completed']);
                $this->notificationService->notifyUser($loan->user_id, __('messages.notif_loan_completed'), __('messages.notif_loan_completed_msg', ['amount' => number_format($loan->amount)]), 'success', 'Loan', $loan->id, 'loan');
                $this->notificationService->notifyGroupRole($loan->group_id, 'chairperson', __('messages.notif_loan_completed_chairperson'), __('messages.notif_loan_completed_chairperson_msg', ['id' => $loan->id, 'amount' => number_format($loan->amount), 'name' => $loan->user->name]), 'success', 'Loan', $loan->id, 'loan');
                $this->notificationService->notifyGroup(
                    $loan->group_id,
                    __('messages.notif_loan_completed_group'),
                    __('messages.notif_loan_completed_group_msg', ['name' => $loan->user->name, 'amount' => number_format($loan->amount)]),
                    'success',
                    'Loan',
                    $loan->id,
                    'loan',
                    $loan->user_id
                );
            } else {
                $remaining = number_format($loan->total_payable - $totalPaid);
                $this->notificationService->notifyUser($loan->user_id, __('messages.notif_repayment_received'), __('messages.notif_repayment_received_msg', ['amount' => number_format($amount), 'remaining' => $remaining]), 'info', 'Loan', $loan->id, 'loan');
                $this->notificationService->notifyGroupRole($loan->group_id, 'chairperson', __('messages.notif_loan_repayment_received'), __('messages.notif_loan_repayment_received_msg', ['amount' => number_format($amount), 'id' => $loan->id, 'name' => $loan->user->name, 'remaining' => $remaining]), 'info', 'Loan', $loan->id, 'loan');
                $this->notificationService->notifyGroupRole($loan->group_id, 'treasurer', __('messages.notif_loan_repayment_received'), __('messages.notif_loan_repayment_received_msg', ['amount' => number_format($amount), 'id' => $loan->id, 'name' => $loan->user->name, 'remaining' => $remaining]), 'info', 'Loan', $loan->id, 'loan');
            }
            $this->auditService->log('CREATE', 'LoanRepayment', $repayment->id, "Repayment of {$amount} TSh for loan #{$loanId}", [], $repayment->toArray());
            $this->updateAmortizationStatus($loan->fresh());

            return $loan->fresh();
        });
    }

    public function getPendingLoans(int $groupId)
    {
        return $this->loanRepository->getPendingApprovals($groupId);
    }

    protected function generateAmortizationSchedule(Loan $loan): void
    {
        $installmentAmount = round($loan->total_payable / $loan->duration_weeks, 2);
        $principalPerInstallment = round($loan->amount / $loan->duration_weeks, 2);
        $interestPerInstallment = round(($loan->total_payable - $loan->amount) / $loan->duration_weeks, 2);
        $approvedAt = $loan->approved_at ?? now();
        for ($i = 1; $i <= $loan->duration_weeks; $i++) {
            $dueDate = $approvedAt->copy()->addWeeks($i)->toDateString();
            $loan->schedules()->create([
                'installment_number' => $i,
                'amount' => $installmentAmount,
                'principal' => $principalPerInstallment,
                'interest' => $interestPerInstallment,
                'paid_amount' => 0,
                'due_date' => $dueDate,
                'status' => 'pending',
            ]);
        }
    }

    protected function updateAmortizationStatus(Loan $loan): void
    {
        $totalPaid = $loan->repayments()->sum('amount');
        $remaining = $totalPaid;
        $schedules = $loan->schedules()->orderBy('installment_number')->get();
        foreach ($schedules as $schedule) {
            if ($remaining <= 0) {
                if ($schedule->paid_amount > 0) {
                    $schedule->paid_amount = 0;
                    $schedule->status = 'pending';
                    $schedule->save();
                }

                continue;
            }
            $paidForThis = min($schedule->amount, $remaining);
            $remaining -= $paidForThis;
            $schedule->paid_amount = $paidForThis;
            if ($paidForThis >= $schedule->amount) {
                $schedule->status = 'paid';
            } elseif ($paidForThis > 0) {
                $schedule->status = 'partial';
            } else {
                $schedule->status = 'pending';
            }
            if ($schedule->status !== 'paid' && $schedule->due_date && now()->greaterThan($schedule->due_date)) {
                $schedule->status = 'late';
            }
            $schedule->save();
        }
    }
}
