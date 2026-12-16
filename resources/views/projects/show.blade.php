<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <a href="{{ route('projects.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">&larr; All projects</a>
                <div class="mt-3 flex flex-wrap items-center gap-3">
                    <h1 class="text-3xl font-semibold tracking-tight text-slate-950">{{ $project->name }}</h1>
                    <x-status-badge :status="$project->status" />
                </div>
                @if ($project->deadline)
                    @php $deadline = \Carbon\Carbon::parse($project->deadline); $isOverdue = $project->status === 'ongoing' && $deadline->isPast() && !$deadline->isToday(); @endphp
                    <p class="mt-2 text-sm {{ $isOverdue ? 'font-medium text-red-600' : 'text-slate-600' }}">
                        Deadline: {{ $deadline->format('M j, Y') }}
                        @if ($isOverdue)<span class="ml-1 font-semibold">Overdue</span>@endif
                    </p>
                @else
                    <p class="mt-2 text-sm text-slate-500">No deadline</p>
                @endif
            </div>

            <div class="flex gap-3">
                <a href="{{ route('projects.edit', $project) }}" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                    Edit
                </a>
                <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Delete this project?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-red-200 bg-white px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2">
                        Delete
                    </button>
                </form>
            </div>
        </div>

        @if ($project->description)
            <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-semibold text-slate-700">Description</h2>
                <p class="mt-3 max-w-3xl whitespace-pre-line leading-7 text-slate-700">{{ $project->description }}</p>
            </section>
        @endif

        <section class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            @php
                $ongoingTasks = $tasks->where('status', 'ongoing');
                $completedTasks = $tasks->where('status', 'completed');
            @endphp

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <h2 class="text-lg font-semibold text-slate-950">Tasks</h2>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                        {{ $ongoingTasks->count() }} open, {{ $completedTasks->count() }} done
                    </span>
                </div>
                <button id="toggle-task-form" type="button" aria-expanded="{{ $errors->any() ? 'true' : 'false' }}" aria-controls="add-task-form"
                    class="inline-flex min-h-10 items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                    Add task
                </button>
            </div>

            <form id="add-task-form" method="POST" action="{{ route('projects.tasks.store', $project) }}"
                class="{{ $errors->any() ? '' : 'hidden' }} mt-4 rounded-lg border border-slate-200 bg-slate-50 p-4">
                @csrf
                <input type="hidden" name="status" value="ongoing">
                <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto]">
                    <div>
                        <label for="task-name" class="block text-sm font-medium text-slate-700">Name</label>
                        <input id="task-name" name="name" type="text" maxlength="255" required value="{{ old('name') }}"
                            class="mt-2 block w-full rounded-lg border-slate-300 text-slate-950 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="task-deadline" class="block text-sm font-medium text-slate-700">Deadline</label>
                        <input id="task-deadline" name="deadline" type="date" value="{{ old('deadline') }}"
                            class="mt-2 block w-full rounded-lg border-slate-300 text-slate-950 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                        @error('deadline')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="hidden md:block"></div>
                </div>
                <div class="mt-4">
                    <label for="task-description" class="block text-sm font-medium text-slate-700">Description</label>
                    <textarea id="task-description" name="description" rows="2"
                        class="mt-2 block w-full rounded-lg border-slate-300 text-slate-950 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mt-4 flex items-center gap-3">
                    <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                        Add task
                    </button>
                    <button id="cancel-task-form" type="button" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                        Cancel
                    </button>
                </div>
            </form>

            @if ($tasks->isEmpty())
                <p class="py-10 text-center text-sm text-slate-500">No tasks yet — add the first one above.</p>
            @else
                <div class="mt-5 space-y-4">
                    <div>
                        <h3 class="mb-2 text-sm font-semibold text-slate-800">Ongoing</h3>
                        @if ($ongoingTasks->isEmpty())
                            <p class="rounded-lg border border-dashed border-slate-200 py-5 text-center text-sm text-slate-400">No ongoing tasks.</p>
                        @else
                            <div class="space-y-2">
                                @foreach ($ongoingTasks as $task)
                                    @include('tasks._row', ['task' => $task, 'project' => $project])
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <details class="group border-t border-slate-100 pt-4">
                        <summary class="cursor-pointer list-none rounded-lg px-1 py-2 text-sm font-semibold text-slate-700 marker:hidden">
                            Completed ({{ $completedTasks->count() }})
                        </summary>
                        @if ($completedTasks->isNotEmpty())
                            <div class="mt-2 space-y-2">
                                @foreach ($completedTasks as $task)
                                    @include('tasks._row', ['task' => $task, 'project' => $project])
                                @endforeach
                            </div>
                        @else
                            <p class="py-4 text-sm text-slate-400">No completed tasks.</p>
                        @endif
                    </details>
                </div>
            @endif
        </section>
    </div>

    <script>
        (function () {
            var button = document.getElementById('toggle-task-form');
            var form = document.getElementById('add-task-form');
            var cancel = document.getElementById('cancel-task-form');

            function setFormVisible(visible) {
                form.classList.toggle('hidden', !visible);
                button.setAttribute('aria-expanded', visible ? 'true' : 'false');
                if (visible) {
                    document.getElementById('task-name').focus();
                }
            }

            button.addEventListener('click', function () {
                setFormVisible(form.classList.contains('hidden'));
            });
            cancel.addEventListener('click', function () {
                setFormVisible(false);
            });
        }());
    </script>
</x-app-layout>
