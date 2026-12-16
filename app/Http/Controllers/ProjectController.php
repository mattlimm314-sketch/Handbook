<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $query = Project::query()->where('user_id', $request->user()->id);

        if (in_array($status, ['ongoing', 'completed'], true)) {
            $query->where('status', $status);
        } else {
            $status = null;
        }

        $projects = $query->latest()->paginate(10)->withQueryString();

        return view('projects.index', compact('projects', 'status'));
    }

    public function create(): View
    {
        return view('projects.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'deadline' => ['nullable', 'date'],
            'status' => ['required', 'in:ongoing,completed'],
        ]);

        $project = new Project();
        $project->user_id = $request->user()->id;
        $project->name = $validated['name'];
        $project->description = $validated['description'] ?? null;
        $project->deadline = $validated['deadline'] ?: null;
        $project->status = $validated['status'];
        $project->save();

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project created.');
    }

    public function show(Request $request, Project $project): View
    {
        abort_unless($project->user_id === $request->user()->id, 404);

        $tasks = Task::query()
            ->where('project_id', $project->id)
            ->orderByRaw("CASE WHEN status = 'ongoing' THEN 0 ELSE 1 END")
            ->latest()
            ->get();

        return view('projects.show', compact('project', 'tasks'));
    }

    public function edit(Request $request, Project $project): View
    {
        abort_unless($project->user_id === $request->user()->id, 404);

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        abort_unless($project->user_id === $request->user()->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'deadline' => ['nullable', 'date'],
            'status' => ['required', 'in:ongoing,completed'],
        ]);

        $project->name = $validated['name'];
        $project->description = $validated['description'] ?? null;
        $project->deadline = $validated['deadline'] ?: null;
        $project->status = $validated['status'];
        $project->save();

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project updated.');
    }

    public function destroy(Request $request, Project $project): RedirectResponse
    {
        abort_unless($project->user_id === $request->user()->id, 404);

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted.');
    }
}
