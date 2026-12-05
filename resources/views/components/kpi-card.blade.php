@props([
    'value',
    'label',
    'color' => 'navy',
])

@php
    $valueColorClass = match ($color) {
        'amber' => 'text-amber-800',
        'blue' => 'text-blue-700',
        'teal' => 'text-teal-700',
        'orange' => 'text-orange-600',
        'rose', 'red' => 'text-rose-600',
        'slate' => 'text-slate-700',
        'purple' => 'text-purple-700',
        default => 'text-brand-navy',
    };
@endphp

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl p-5 shadow-[0_2px_12px_rgba(30,36,104,0.04)] border border-border-subtle flex items-center justify-between gap-4 transition hover:shadow-md']) }}>
    <div class="min-w-0">
        <div class="text-[28px] font-extrabold leading-tight tracking-tight tabular-nums truncate {{ $valueColorClass }}">
            {{ $value }}
        </div>
        <div class="text-[13px] font-medium text-slate-600 mt-1.5">
            {{ $label }}
        </div>
    </div>

    @isset($icon)
        <div class="w-10 h-10 rounded-full bg-input-surface flex items-center justify-center text-slate-600 shrink-0" aria-hidden="true">
            {{ $icon }}
        </div>
    @endisset
</div>
