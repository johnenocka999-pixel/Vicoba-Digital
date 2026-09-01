<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WithdrawalRequest;
use Illuminate\Auth\Access\HandlesAuthorization;

class WithdrawalRequestPolicy
{
    use HandlesAuthorization;

    public function approve(User $user, WithdrawalRequest $withdrawalRequest): bool
    {
        return $user->hasRole('chairperson') && $withdrawalRequest->group_id === defaultGroupId();
    }
}
