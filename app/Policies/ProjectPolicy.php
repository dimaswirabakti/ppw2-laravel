<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Project $project): bool
    {
        return $this->owns($user, $project);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Project $project): bool
    {
        return $this->owns($user, $project);
    }

    public function delete(User $user, Project $project): bool
    {
        return $this->owns($user, $project);
    }

    public function restore(User $user, Project $project): bool
    {
        return $this->owns($user, $project);
    }

    public function forceDelete(User $user, Project $project): bool
    {
        return $this->owns($user, $project);
    }

    // Only admins can change status and is_featured.
    public function publish(User $user): bool
    {
        return $user->isAdmin();
    }

    private function owns(User $user, Project $project): bool
    {
        return $user->isAdmin() || $project->user_id === $user->id;
    }
}
