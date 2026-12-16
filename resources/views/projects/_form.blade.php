<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
        <input id="name" name="name" type="text" maxlength="255" required
            value="{{ old('name', $project->name ?? '') }}"
            @if(!isset($project)) autofocus @endif
            class="mt-2 block w-full rounded-lg border-slate-300 text-slate-950 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
        @error('name')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
        <textarea id="description" name="description" rows="4"
            class="mt-2 block w-full rounded-lg border-slate-300 text-slate-950 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">{{ old('description', $project->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="deadline" class="block text-sm font-medium text-slate-700">Deadline</label>
            <input id="deadline" name="deadline" type="date"
                value="{{ old('deadline', isset($project) && $project->deadline ? \Carbon\Carbon::parse($project->deadline)->format('Y-m-d') : '') }}"
                class="mt-2 block w-full rounded-lg border-slate-300 text-slate-950 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
            @error('deadline')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
            <select id="status" name="status"
                class="mt-2 block w-full rounded-lg border-slate-300 text-slate-950 shadow-sm focus:border-indigo-600 focus:ring-indigo-600">
                <option value="ongoing" @selected(old('status', $project->status ?? 'ongoing') === 'ongoing')>Ongoing</option>
                <option value="completed" @selected(old('status', $project->status ?? 'ongoing') === 'completed')>Completed</option>
            </select>
            @error('status')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>
