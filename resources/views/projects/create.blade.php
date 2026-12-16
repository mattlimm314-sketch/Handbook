<x-app-layout>
    <div class="mx-auto max-w-2xl space-y-6">
        <div>
            <a href="{{ route('projects.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">&larr; Back to projects</a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">New project</h1>
        </div>

        <form method="POST" action="{{ route('projects.store') }}" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @include('projects._form')

            <div class="mt-6 flex items-center gap-3 border-t border-slate-100 pt-5">
                <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                    Save
                </button>
                <a href="{{ route('projects.index') }}" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
