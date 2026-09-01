<?php

namespace App\Console\Commands;

use App\Models\Notification;
use Illuminate\Console\Command;

class CleanupNotifications extends Command
{
    protected $signature = 'vicoba:cleanup-notifications {--days=90 : Delete notifications older than this many days}';

    protected $description = 'Delete read notifications older than the specified number of days';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $cutoff = now()->subDays($days);

        $deleted = Notification::where('status', 'read')
            ->where('created_at', '<', $cutoff)
            ->delete();

        $this->info("Deleted {$deleted} read notification(s) older than {$days} days.");

        return Command::SUCCESS;
    }
}
