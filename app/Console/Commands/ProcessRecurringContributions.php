<?php

namespace App\Console\Commands;

use App\Models\Contribution;
use App\Models\Group;
use App\Services\AuditService;
use App\Services\LedgerService;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ProcessRecurringContributions extends Command
{
    protected $signature = 'vicoba:process-contributions
                            {--group= : Process only specific group ID}
                            {--dry-run : Preview without processing}';

    protected $description = 'Auto-create contributions for active group members';

    public function handle(LedgerService $ledger, NotificationService $notify, AuditService $audit): int
    {
        $dryRun = $this->option('dry-run');
        $processed = 0;

        $query = Group::where('status', 'active');
        if ($groupId = $this->option('group')) {
            $query->where('id', $groupId);
        }

        $query->chunk(50, function ($groups) use ($dryRun, $ledger, $notify, $audit, &$processed) {
            foreach ($groups as $group) {
                $today = now()->format('Y-m-d');
                $alreadyRun = Contribution::where('group_id', $group->id)
                    ->whereDate('created_at', $today)
                    ->exists();

                if ($alreadyRun) {
                    continue;
                }

                $members = $group->members()->where('status', 'active')->with('user')->get();

                foreach ($members as $member) {
                    if ($dryRun) {
                        $this->line("[DRY RUN] Would create contribution: Group {$group->name}, Member {$member->user->name}, Amount {$group->contribution_minimum}");
                        $processed++;

                        continue;
                    }

                    DB::transaction(function () use ($group, $member, $ledger, $notify, $audit, &$processed) {
                        $contribution = Contribution::create([
                            'group_id' => $group->id,
                            'user_id' => $member->user_id,
                            'amount' => $group->contribution_minimum,
                            'type' => 'weekly',
                            'status' => 'confirmed',
                            'transaction_date' => now()->toDateString(),
                        ]);
                        $ledger->recordContribution($group->id, $member->user_id, $group->contribution_minimum, $contribution->id);
                        $audit->log('CREATE', 'Contribution', $contribution->id, "Auto contribution of {$group->contribution_minimum} TSh for {$member->user->name}", [], $contribution->toArray());
                        $notify->notifyUser($member->user_id, __('messages.notif_contribution_recorded'), __('messages.notif_contribution_recorded_msg', ['amount' => number_format($group->contribution_minimum)]), 'info', 'Contribution', $contribution->id);
                        $processed++;
                    });
                }
            }
        });

        $prefix = $dryRun ? '[DRY RUN] Would have processed' : 'Processed';
        $this->info("{$prefix} {$processed} recurring contribution(s).");

        return Command::SUCCESS;
    }
}
