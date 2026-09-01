<?php

namespace App\Console\Commands;

use App\Models\Contribution;
use App\Models\GroupMember;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class CheckContributionStatus extends Command
{
    protected $signature = 'vicoba:contribution-check {--dry-run : Preview without sending}';

    protected $description = 'Alert treasurer about members who have not contributed this week';

    public function handle(NotificationService $notify): int
    {
        $dryRun = $this->option('dry-run');
        $groupId = defaultGroupId();

        if (! $groupId) {
            $this->info('No active group found.');

            return Command::SUCCESS;
        }

        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();

        $memberIds = GroupMember::where('group_id', $groupId)
            ->where('status', 'active')
            ->pluck('user_id')
            ->toArray();

        $paidIds = Contribution::where('group_id', $groupId)
            ->where('type', 'weekly')
            ->whereBetween('transaction_date', [$weekStart, $weekEnd])
            ->distinct('user_id')
            ->pluck('user_id')
            ->toArray();

        $unpaidIds = array_diff($memberIds, $paidIds);

        if (empty($unpaidIds)) {
            $this->info('All members have contributed this week.');

            return Command::SUCCESS;
        }

        $totalMembers = count($memberIds);
        $paidCount = count($paidIds);
        $unpaidCount = count($unpaidIds);

        $unpaidNames = \App\Models\User::whereIn('id', $unpaidIds)->pluck('name')->implode(', ');

        if (! $dryRun) {
            $notify->notifyGroupRole(
                $groupId,
                'treasurer',
                __('messages.notif_weekly_contribution_status'),
                __('messages.notif_weekly_contribution_status_msg', ['unpaid' => $unpaidCount, 'total' => $totalMembers, 'paid' => $paidCount, 'names' => $unpaidNames]),
                'warning'
            );
        }

        $this->info("{$unpaidCount} of {$totalMembers} members have not contributed this week.");

        return Command::SUCCESS;
    }
}
