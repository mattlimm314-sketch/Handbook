<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function update(User $user, Task $task): bool
    {
        $project = Project::find($task->project_id);

        return $project !== null && $project->user_id === $user->id;
    }
}
