@props([
    'type' => 'info',
    'message' => null,
    'dismissible' => true,
])

@php
    $styles = match ($type) {
        'success' => 'bg-teal-50 border-teal-200 text-teal-900',
        'error', 'danger' => 'bg-rose-50 border-rose-200 text-rose-900',
        'warning' => 'bg-amber-50 border-amber-200 text-amber-900',
        default => 'bg-blue-50 border-blue-200 text-blue-900',
    };

    $label = match ($type) {
        'success' => 'Success',
        'error', 'danger' => 'Error',
        'warning' => 'Warning',
        default => 'Info',
    };
@endphp

<div
    x-data="{ show: true }"
    x-show="show"
    x-cloak
    role="alert"
    {{ $attributes->merge(['class' => "rounded-xl border px-4 py-3 flex items-start justify-between gap-3 text-sm {$styles}"]) }}
>
    <div class="flex items-start gap-2.5">
        <span class="font-bold uppercase text-xs tracking-wider mt-0.5 shrink-0">{{ $label }}:</span>
        <div>{{ $message ?? $slot }}</div>
    </div>

    @if ($dismissible)
        <button
            type="button"
            @click="show = false"
            class="min-h-8 min-w-8 inline-flex items-center justify-center rounded-lg opacity-75 hover:opacity-100 focus-visible:outline-2 focus-visible:outline-current shrink-0"
            aria-label="Dismiss alert"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    @endif
</div>
