<x-app-layout>
    <div class="mx-auto max-w-2xl space-y-6">
        <div>
            <nav class="flex flex-wrap items-center gap-2 text-sm" aria-label="Breadcrumb">
                <a href="{{ route('projects.index') }}" class="font-medium text-indigo-600 hover:text-indigo-800">Projects</a>
                <span class="text-slate-400">/</span>
                <a href="{{ route('projects.show', $project) }}" class="font-medium text-indigo-600 hover:text-indigo-800">{{ $project->name }}</a>
                <span class="text-slate-400">/</span>
                <span class="text-slate-600">Edit task</span>
            </nav>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">Edit task</h1>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <form method="POST" action="{{ route('projects.tasks.update', [$project, $task]) }}">
                @csrf
                @method('PATCH')
                @include('tasks._form', ['task' => $task])

                <div class="mt-6 flex items-center gap-3 border-t border-slate-100 pt-5">
                    <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                        Save
                    </button>
                    <a href="{{ route('projects.show', $project) }}" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                        Cancel
                    </a>
                </div>
            </form>

            <form method="POST" action="{{ route('projects.tasks.destroy', [$project, $task]) }}" class="mt-4 border-t border-slate-100 pt-4" onsubmit="return confirm('Delete this task?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-red-200 bg-white px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2">
                    Delete
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
