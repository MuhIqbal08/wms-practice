@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => 'Select an option...',
    'required' => false,
])

@php
    $selectId = $attributes->get('id', $name);
    $hasError = $errors->has($name);
    $currentValue = old($name, $selected);
@endphp

<div class="space-y-1.5">
    @if ($label)
        <label for="{{ $selectId }}" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
            {{ $label }}
            @if ($required)
                <span class="text-rose-600" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <select
        id="{{ $selectId }}"
        name="{{ $name }}"
        @if ($required) required @endif
        {{ $attributes->merge([
            'class' => 'w-full min-h-11 sm:min-h-10 px-3.5 py-2 rounded-lg bg-white text-sm text-slate-800 border transition-colors focus:outline-none focus:ring-2 '
                . ($hasError
                    ? 'border-rose-500 focus:border-rose-600 focus:ring-rose-500/20'
                    : 'border-[#DCE0EC] focus:border-brand-navy focus:ring-brand-navy/15'),
        ]) }}
    >
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) $currentValue === (string) $optionValue)>
                {{ $optionLabel }}
            </option>
        @endforeach

        {{ $slot }}
    </select>

    @error($name)
        <p class="text-xs font-semibold text-rose-700" role="alert">{{ $message }}</p>
    @enderror
</div>
