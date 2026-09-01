<?php

namespace App\Providers;

use App\Events\ContributionCreated;
use App\Events\LoanApproved;
use App\Listeners\CreateAuditLog;
use App\Listeners\CreateDefaultNotificationPreferences;
use App\Listeners\CreateLedgerEntry;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
            CreateDefaultNotificationPreferences::class,
        ],
        ContributionCreated::class => [
            CreateLedgerEntry::class.'@handleContribution',
            CreateAuditLog::class.'@handleContribution',
        ],
        LoanApproved::class => [
            CreateLedgerEntry::class.'@handleLoan',
            CreateAuditLog::class.'@handleLoan',
        ],
    ];

    public function boot(): void
    {
        parent::boot();
    }
}
