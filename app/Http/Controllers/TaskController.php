<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function create(Project $project): RedirectResponse
    {
        Gate::authorize('update', $project);

        return redirect()->route('projects.show', $project);
    }

    public function store(StoreTaskRequest $request, Project $project): RedirectResponse
    {
        Gate::authorize('update', $project);

        $validated = $request->validated();
        $task = new Task();
        $task->project_id = $project->id;
        $task->name = $validated['name'];
        $task->description = $validated['description'] ?? null;
        $task->deadline = $validated['deadline'] ?: null;
        $task->status = 'ongoing';
        $task->save();

        return redirect()->route('projects.show', $project)
            ->with('success', 'Task added.');
    }

    public function edit(Request $request, Project $project, Task $task): View
    {
        abort_unless($task->project_id === $project->id, 404);
        Gate::authorize('update', $task);

        return view('tasks.edit', compact('project', 'task'));
    }

    public function update(UpdateTaskRequest $request, Project $project, Task $task): RedirectResponse
    {
        abort_unless($task->project_id === $project->id, 404);
        Gate::authorize('update', $task);

        $validated = $request->validated();
        $task->name = $validated['name'];
        $task->description = $validated['description'] ?? null;
        $task->deadline = $validated['deadline'] ?: null;
        $task->status = $validated['status'];
        $task->save();

        return redirect()->route('projects.show', $project)
            ->with('success', 'Task updated.');
    }

    public function destroy(Request $request, Project $project, Task $task): RedirectResponse
    {
        abort_unless($task->project_id === $project->id, 404);
        Gate::authorize('update', $task);

        $task->delete();

        return redirect()->route('projects.show', $project)
            ->with('success', 'Task deleted.');
    }

    public function toggle(Request $request, Project $project, Task $task): RedirectResponse
    {
        abort_unless($task->project_id === $project->id, 404);
        Gate::authorize('update', $task);

        $task->status = $task->status === 'completed' ? 'ongoing' : 'completed';
        $task->save();

        return redirect()->route('projects.show', $project);
    }
}
