<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class GroupPolicy
{
    use HandlesAuthorization;

    public function view(User $user, Group $group): bool
    {
        return $user->groups()->where('group_id', $group->id)->exists() || $user->hasRole('chairperson');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('chairperson');
    }

    public function update(User $user, Group $group): bool
    {
        return $user->hasRole('chairperson');
    }

    public function delete(User $user, Group $group): bool
    {
        return $user->hasRole('chairperson');
    }
}
