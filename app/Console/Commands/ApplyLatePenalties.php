<?php

namespace App\Console\Commands;

use App\Models\Fine;
use App\Models\Loan;
use App\Services\AuditService;
use App\Services\LedgerService;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ApplyLatePenalties extends Command
{
    protected $signature = 'vicoba:apply-penalties {--dry-run : Preview without applying}';

    protected $description = 'Apply late payment penalties for overdue loan installments';

    public function handle(LedgerService $ledger, NotificationService $notify, AuditService $audit): int
    {
        $penaltyRate = setting('late_penalty_rate', 5);
        $penaltyMax = (float) setting('late_penalty_max', 50000);
        $dryRun = $this->option('dry-run');
        $applied = 0;

        Loan::where('status', 'active')
            ->whereHas('schedules', fn ($q) => $q->where('status', 'pending')->where('due_date', '<', now()))
            ->chunk(50, function ($loans) use ($penaltyRate, $penaltyMax, $dryRun, $ledger, $notify, $audit, &$applied) {
                foreach ($loans as $loan) {
                    DB::transaction(function () use ($loan, $penaltyRate, $penaltyMax, $dryRun, $ledger, $notify, $audit, &$applied) {
                        $overdueSchedules = $loan->schedules()
                            ->where('status', 'pending')
                            ->where('due_date', '<', now())
                            ->get();

                        foreach ($overdueSchedules as $schedule) {
                            $amount = min($schedule->amount * $penaltyRate / 100, $penaltyMax);

                            if ($amount <= 0) {
                                continue;
                            }

                            $alreadyFined = Fine::where('user_id', $loan->user_id)
                                ->where('type', 'late_loan')
                                ->whereDate('created_at', today())
                                ->exists();

                            if ($alreadyFined) {
                                continue;
                            }

                            if (! $dryRun) {
                                $fine = Fine::create([
                                    'group_id' => $loan->group_id,
                                    'user_id' => $loan->user_id,
                                    'type' => 'late_loan',
                                    'amount' => $amount,
                                    'reason' => "Late payment penalty for loan #{$loan->id}, installment #{$schedule->installment_number} (due {$schedule->due_date->format('d M Y')})",
                                    'status' => 'pending',
                                ]);
                                $ledger->recordFine($loan->group_id, $loan->user_id, $amount, $fine->id);
                                $audit->log('CREATE', 'Fine', $fine->id, "Late loan penalty of {$amount} TSh applied for installment #{$schedule->installment_number}", [], $fine->toArray());
                                $notify->notifyUser($loan->user_id, __('messages.notif_late_payment_penalty'), __('messages.notif_late_payment_penalty_msg', ['amount' => number_format($amount), 'id' => $loan->id]), 'warning', 'Loan', $loan->id, 'loan');
                                $notify->notifyGroupRole($loan->group_id, 'chairperson', __('messages.notif_loan_overdue_alert'), __('messages.notif_loan_overdue_alert_msg', ['id' => $loan->id, 'name' => $loan->user->name, 'amount' => number_format($amount)]), 'warning', 'Loan', $loan->id, 'loan');
                                $notify->notifyGroupRole($loan->group_id, 'treasurer', __('messages.notif_loan_overdue_alert'), __('messages.notif_loan_overdue_alert_msg', ['id' => $loan->id, 'name' => $loan->user->name, 'amount' => number_format($amount)]), 'warning', 'Loan', $loan->id, 'loan');
                            }
                            $applied++;
                        }
                    });
                }
            });

        if ($dryRun) {
            $this->info("[DRY RUN] Would apply {$applied} penalty(ies).");
        } else {
            $this->info("Applied {$applied} late payment penalty(ies).");
        }

        return Command::SUCCESS;
    }
}
