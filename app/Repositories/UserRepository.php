<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository extends BaseRepository
{
    public function __construct(User $user)
    {
        parent::__construct($user);
    }

    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)->first();
    }

    public function getUsersByRole(string $role)
    {
        return $this->model->whereHas('roles', fn ($q) => $q->where('name', $role))->get();
    }

    public function getUsersByGroup(int $groupId)
    {
        return $this->model->whereHas('groups', fn ($q) => $q->where('group_id', $groupId))->get();
    }
}
