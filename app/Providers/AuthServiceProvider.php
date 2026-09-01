<?php

namespace App\Providers;

use App\Models\Group;
use App\Models\Loan;
use App\Models\WithdrawalRequest;
use App\Policies\GroupPolicy;
use App\Policies\LoanPolicy;
use App\Policies\WithdrawalRequestPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Group::class => GroupPolicy::class,
        Loan::class => LoanPolicy::class,
        WithdrawalRequest::class => WithdrawalRequestPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
