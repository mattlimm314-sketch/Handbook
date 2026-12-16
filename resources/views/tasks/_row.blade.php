<article class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm transition-colors hover:bg-slate-50">
    <div class="flex items-start gap-3">
        <form method="POST" action="{{ route('projects.tasks.toggle', [$project, $task]) }}" class="shrink-0 pt-0.5">
            @csrf
            @method('PATCH')
            <label class="flex min-h-10 min-w-10 cursor-pointer items-center justify-center">
                <input type="checkbox"
                    {{ $task->status === 'completed' ? 'checked' : '' }}
                    onchange="this.form.submit()"
                    class="h-5 w-5 rounded border-slate-300 text-emerald-600 focus:ring-emerald-600"
                    aria-label="Toggle {{ $task->name }} status">
            </label>
        </form>

        <div class="min-w-0 flex-1">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                <div class="min-w-0">
                    <h4 class="{{ $task->status === 'completed' ? 'text-slate-400 line-through' : 'text-slate-950' }} font-semibold">
                        {{ $task->name }}
                    </h4>
                    @if ($task->description)
                        <p class="{{ $task->status === 'completed' ? 'text-slate-400' : 'text-slate-600' }} mt-1 text-sm leading-5">
                            {{ $task->description }}
                        </p>
                    @endif
                </div>

                @if ($task->deadline)
                    @php $deadline = \Carbon\Carbon::parse($task->deadline); $isOverdue = $task->status === 'ongoing' && $deadline->isPast() && !$deadline->isToday(); @endphp
                    <div class="shrink-0 text-sm">
                        <span class="{{ $isOverdue ? 'font-medium text-red-600' : 'text-slate-600' }}">{{ $deadline->format('M j, Y') }}</span>
                        @if ($isOverdue)
                            <span class="ml-1 inline-flex rounded-full bg-red-100 px-2 py-1 text-xs font-semibold text-red-700">Overdue</span>
                        @endif
                    </div>
                @endif
            </div>

            <div class="mt-3 flex gap-4 border-t border-slate-100 pt-3">
                <a href="{{ route('projects.tasks.edit', [$project, $task]) }}" class="inline-flex min-h-8 items-center text-sm font-medium text-indigo-600 hover:text-indigo-800">Edit</a>
                <form method="POST" action="{{ route('projects.tasks.destroy', [$project, $task]) }}" onsubmit="return confirm('Delete this task?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex min-h-8 items-center text-sm font-medium text-red-600 hover:text-red-800">Delete</button>
                </form>
            </div>
        </div>
    </div>
</article>
