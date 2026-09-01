<?php

namespace App\Console\Commands;

use App\Models\Fine;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class SendFineReminders extends Command
{
    protected $signature = 'vicoba:fine-reminders {--dry-run : Preview without sending}';

    protected $description = 'Send reminders for unpaid fines and alert treasurers of overdue fines';

    public function handle(NotificationService $notify): int
    {
        $dryRun = $this->option('dry-run');
        $notified = 0;

        Fine::where('status', 'pending')
            ->with('user', 'group')
            ->chunk(50, function ($fines) use ($dryRun, $notify, &$notified) {
                foreach ($fines as $fine) {
                    if (! $fine->user || ! $fine->group) {
                        continue;
                    }

                    $overdueDays = now()->diffInDays($fine->created_at);
                    if ($overdueDays < 3) {
                        continue;
                    }

                    $severity = $overdueDays >= 7 ? 'danger' : 'warning';
                    $message = __('messages.notif_fine_payment_reminder_msg', ['amount' => number_format($fine->amount), 'reason' => $fine->reason, 'days' => $overdueDays]);

                    if (! $dryRun) {
                        $notify->notifyUser(
                            $fine->user_id,
                            __('messages.notif_fine_payment_reminder'),
                            $message,
                            $severity,
                            'Fine',
                            $fine->id,
                        );

                        $notify->notifyGroupRole(
                            $fine->group_id,
                            'treasurer',
                            __('messages.notif_unpaid_fine_alert'),
                            __('messages.notif_unpaid_fine_alert_msg', ['name' => $fine->user->name, 'amount' => number_format($fine->amount), 'days' => $overdueDays, 'reason' => $fine->reason]),
                            $severity,
                            'Fine',
                            $fine->id,
                        );
                    }
                    $notified++;
                }
            });

        if ($dryRun) {
            $this->info("[DRY RUN] Would send {$notified} fine reminder(s).");
        } else {
            $this->info("Sent {$notified} fine reminder(s).");
        }

        return Command::SUCCESS;
    }
}
