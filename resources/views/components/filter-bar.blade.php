@props([
    'title',
    'defaultOpen' => false,
])

<div x-data="{ filterOpen: {{ $defaultOpen ? 'true' : 'false' }} }" class="space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-[15px] font-extrabold uppercase tracking-wider text-brand-navy">
            {{ $title }}
        </h2>

        <div class="flex items-center gap-2">
            @isset($actions)
                {{ $actions }}
            @endisset

            @isset($filters)
                <button
                    type="button"
                    @click="filterOpen = !filterOpen"
                    :aria-expanded="filterOpen.toString()"
                    class="min-h-10 bg-white border border-border-subtle hover:bg-slate-50 text-brand-navy text-xs font-bold uppercase tracking-wider px-4 py-2 rounded-lg shadow-2xs inline-flex items-center gap-2 transition-colors focus-visible:outline-2 focus-visible:outline-brand-navy"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span>Filter</span>
                </button>
            @endisset
        </div>
    </div>

    @isset($filters)
        <div
            x-show="filterOpen"
            x-cloak
            class="bg-white rounded-xl border border-border-subtle p-4 shadow-xs"
        >
            {{ $filters }}
        </div>
    @endisset
</div>
