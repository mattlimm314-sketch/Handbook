@props(['status'])

@php
    $completed = $status === 'completed';
@endphp

<span {{ $attributes->merge(['class' => $completed
    ? 'inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700'
    : 'inline-flex items-center rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800']) }}>
    {{ $completed ? 'Completed' : 'Ongoing' }}
</span>
