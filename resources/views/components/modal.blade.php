@props([
    'name',
    'title' => 'Confirm Action',
    'maxWidth' => 'max-w-lg',
])

<div
    x-data="{ open: false }"
    x-on:open-modal.window="if ($event.detail === '{{ $name }}') open = true"
    x-on:close-modal.window="if ($event.detail === '{{ $name }}') open = false"
    x-on:keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modal-title-{{ $name }}"
>
    {{-- Backdrop --}}
    <div
        x-show="open"
        @click="open = false"
        class="fixed inset-0 bg-slate-900/50 transition-opacity"
        aria-hidden="true"
    ></div>

    {{-- Dialog Panel --}}
    <div
        x-show="open"
        class="relative w-full {{ $maxWidth }} bg-white rounded-2xl border border-border-subtle shadow-xl overflow-hidden z-10"
    >
        <div class="px-6 py-4 border-b border-border-subtle flex items-center justify-between">
            <h3 id="modal-title-{{ $name }}" class="text-base font-extrabold text-brand-navy">
                {{ $title }}
            </h3>
            <button
                type="button"
                @click="open = false"
                class="min-h-10 min-w-10 inline-flex items-center justify-center rounded-lg text-slate-500 hover:bg-input-surface hover:text-slate-800 focus-visible:outline-2 focus-visible:outline-brand-navy"
                aria-label="Close modal"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-6">
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="px-6 py-4 bg-canvas-bg border-t border-border-subtle flex items-center justify-end gap-3">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
