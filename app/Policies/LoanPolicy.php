<?php

namespace App\Policies;

use App\Models\Loan;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class LoanPolicy
{
    use HandlesAuthorization;

    public function view(User $user, Loan $loan): bool
    {
        return $user->id === $loan->user_id || $user->hasRole('chairperson') || $user->hasRole('treasurer');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('member');
    }

    public function approve(User $user, Loan $loan): bool
    {
        return $user->hasRole('chairperson');
    }
}
