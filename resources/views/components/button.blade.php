@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
])

@php
    $variantClasses = match ($variant) {
        'secondary' => 'bg-white hover:bg-slate-50 text-slate-700 border border-border-subtle focus-visible:outline-brand-navy',
        'danger' => 'bg-rose-600 hover:bg-rose-700 text-white border border-transparent focus-visible:outline-rose-700',
        'ghost' => 'bg-transparent hover:bg-input-surface text-brand-navy border border-transparent focus-visible:outline-brand-navy',
        default => 'bg-brand-navy hover:bg-brand-navy-hover text-white border border-transparent shadow-xs focus-visible:outline-brand-navy',
    };

    $baseClasses = 'min-h-11 sm:min-h-10 inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 disabled:opacity-50 disabled:cursor-not-allowed';
@endphp

@if ($href !== null)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "{$baseClasses} {$variantClasses}"]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "{$baseClasses} {$variantClasses}"]) }}>
        {{ $slot }}
    </button>
@endif
