<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight text-slate-950">Projects</h1>
            </div>
            <a href="{{ route('projects.create') }}" class="inline-flex min-h-10 items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                New project
            </a>
        </div>

        <nav class="flex gap-1 rounded-lg border border-slate-200 bg-white p-1" aria-label="Status filters">
            @foreach ([null => 'All', 'ongoing' => 'Ongoing', 'completed' => 'Completed'] as $value => $label)
                <a href="{{ route('projects.index', $value ? ['status' => $value] : []) }}"
                    class="{{ $status === $value ? 'bg-slate-950 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-950' }} rounded-md px-3 py-2 text-sm font-medium">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        @if ($projects->isEmpty())
            <div class="rounded-lg border border-dashed border-slate-300 bg-white px-6 py-16 text-center shadow-sm">
                <h2 class="text-lg font-semibold text-slate-950">No projects here yet</h2>
                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-600">Create a project to give your next set of tasks a clear place to live.</p>
                <a href="{{ route('projects.create') }}" class="mt-6 inline-flex min-h-10 items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                    Create your first project
                </a>
            </div>
        @else
            <div class="hidden overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm md:block">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-600">Project</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-600">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-600">Deadline</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-slate-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($projects as $project)
                            <tr>
                                <td class="px-6 py-4">
                                    <a href="{{ route('projects.show', $project) }}" class="font-semibold text-slate-950 hover:text-indigo-700">{{ $project->name }}</a>
                                </td>
                                <td class="px-6 py-4"><x-status-badge :status="$project->status" /></td>
                                <td class="px-6 py-4 text-sm">
                                    @if ($project->deadline)
                                        @php $deadline = \Carbon\Carbon::parse($project->deadline); $isOverdue = $project->status === 'ongoing' && $deadline->isPast() && !$deadline->isToday(); @endphp
                                        <div class="{{ $isOverdue ? 'font-medium text-red-600' : 'text-slate-700' }}">{{ $deadline->format('M j, Y') }}</div>
                                        @if ($isOverdue)<div class="mt-1 text-xs font-semibold text-red-600">Overdue</div>@endif
                                    @else
                                        <span class="text-slate-400">No deadline</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('projects.edit', $project) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Edit</a>
                                    <form method="POST" action="{{ route('projects.destroy', $project) }}" class="inline" onsubmit="return confirm('Delete this project?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-4 text-sm font-medium text-red-600 hover:text-red-800">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="space-y-3 md:hidden">
                @foreach ($projects as $project)
                    <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <a href="{{ route('projects.show', $project) }}" class="font-semibold text-slate-950">{{ $project->name }}</a>
                            <x-status-badge :status="$project->status" />
                        </div>
                        <div class="mt-4 text-sm">
                            @if ($project->deadline)
                                @php $deadline = \Carbon\Carbon::parse($project->deadline); $isOverdue = $project->status === 'ongoing' && $deadline->isPast() && !$deadline->isToday(); @endphp
                                <span class="{{ $isOverdue ? 'font-medium text-red-600' : 'text-slate-700' }}">{{ $deadline->format('M j, Y') }}</span>
                                @if ($isOverdue)<span class="ml-2 text-xs font-semibold text-red-600">Overdue</span>@endif
                            @else
                                <span class="text-slate-400">No deadline</span>
                            @endif
                        </div>
                        <div class="mt-4 flex gap-4 border-t border-slate-100 pt-4">
                            <a href="{{ route('projects.edit', $project) }}" class="text-sm font-medium text-indigo-600">Edit</a>
                            <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Delete this project?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-medium text-red-600">Delete</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($projects->hasPages())
                <div class="pt-2">{{ $projects->links() }}</div>
            @endif
        @endif
    </div>
</x-app-layout>
