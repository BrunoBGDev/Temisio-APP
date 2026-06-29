<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use App\Permissions\TaskPermissions;

class TaskPolicy
{
    public function view(User $user, Task $task): bool
    {
        return $user->can(TaskPermissions::VIEW);
    }

    public function create(User $user): bool
    {
        return $user->can(TaskPermissions::CREATE);
    }

    public function update(User $user, Task $task): bool
    {
        return $user->can(TaskPermissions::UPDATE);
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->can(TaskPermissions::DELETE);
    }

    public function archive(User $user, Task $task): bool
    {
        return $user->can(TaskPermissions::ARCHIVE);
    }

    public function assign(User $user, Task $task): bool
    {
        return $user->can(TaskPermissions::ASSIGN);
    }
}
