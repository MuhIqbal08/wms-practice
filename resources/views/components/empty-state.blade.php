@props([
    'title' => 'No records found',
    'description' => 'There are no items matching your current criteria.',
])

<div {{ $attributes->merge(['class' => 'py-12 px-6 text-center flex flex-col items-center justify-center']) }}>
    <div class="w-12 h-12 rounded-full bg-input-surface flex items-center justify-center text-slate-600 mb-3" aria-hidden="true">
        @isset($icon)
            {{ $icon }}
        @else
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
        @endisset
    </div>

    <h3 class="text-sm font-bold text-brand-navy">{{ $title }}</h3>
    <p class="text-xs text-slate-600 mt-1 max-w-sm">{{ $description }}</p>

    @isset($action)
        <div class="mt-4">
            {{ $action }}
        </div>
    @endisset
</div>
