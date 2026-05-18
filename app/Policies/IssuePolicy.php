<?php

namespace App\Policies;

use App\Enums\IssueStatus;
use App\Models\Issue;
use App\Models\User;

class IssuePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Issue $issue): bool
    {
        return $user->isAdmin() || $issue->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Issue $issue): bool
    {
        return $user->isAdmin();
    }

    public function comment(User $user, Issue $issue): bool
    {
        return $user->isAdmin() || $issue->user_id === $user->id;
    }

    public function close(User $user, Issue $issue): bool
    {
        return $issue->user_id === $user->id && $issue->status === IssueStatus::Resolved;
    }

    public function changeStatus(User $user, Issue $issue): bool
    {
        return $user->isAdmin();
    }
}
