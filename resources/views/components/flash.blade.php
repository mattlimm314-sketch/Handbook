@if (session('success'))
    <div x-data="{ show: true }" x-show="show" class="mx-auto max-w-7xl px-6 pt-4 sm:px-8">
        <div class="flex items-center justify-between rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <span>{{ session('success') }}</span>
            <button type="button" @click="show = false" class="rounded p-1 text-emerald-700 hover:bg-emerald-100 focus:outline-none focus:ring-2 focus:ring-emerald-600" aria-label="Dismiss">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }" x-show="show" class="mx-auto max-w-7xl px-6 pt-4 sm:px-8">
        <div class="flex items-center justify-between rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <span>{{ session('error') }}</span>
            <button type="button" @click="show = false" class="rounded p-1 text-red-700 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-600" aria-label="Dismiss">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>
@endif
