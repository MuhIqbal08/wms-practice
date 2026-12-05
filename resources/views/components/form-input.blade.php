@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => '',
    'required' => false,
    'hint' => null,
])

@php
    $inputId = $attributes->get('id', $name);
    $hasError = $errors->has($name);
@endphp

<div class="space-y-1.5">
    @if ($label)
        <label for="{{ $inputId }}" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
            {{ $label }}
            @if ($required)
                <span class="text-rose-600" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <input
        id="{{ $inputId }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        @if ($required) required @endif
        {{ $attributes->merge([
            'class' => 'w-full min-h-11 sm:min-h-10 px-3.5 py-2 rounded-lg bg-white text-sm text-slate-800 placeholder:text-slate-400 border transition-colors focus:outline-none focus:ring-2 '
                . ($hasError
                    ? 'border-rose-500 focus:border-rose-600 focus:ring-rose-500/20'
                    : 'border-[#DCE0EC] focus:border-brand-navy focus:ring-brand-navy/15'),
        ]) }}
    >

    @if ($hint && ! $hasError)
        <p class="text-xs text-slate-600">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="text-xs font-semibold text-rose-700" role="alert">{{ $message }}</p>
    @enderror
</div>
