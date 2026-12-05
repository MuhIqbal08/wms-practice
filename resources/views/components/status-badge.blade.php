@props([
    'status',
])

@php
    if ($status instanceof \BackedEnum) {
        $label = method_exists($status, 'label') ? $status->label() : (string) $status->value;
        $colorClasses = method_exists($status, 'color') ? $status->color() : 'bg-slate-100 text-slate-700';
    } else {
        $raw = strtoupper((string) $status);
        $label = ucwords(strtolower(str_replace('_', ' ', $raw)));
        $colorClasses = match ($raw) {
            'DRAFT', 'PENDING' => 'bg-slate-100 text-slate-700 border-slate-200',
            'SCHEDULED', 'ALLOCATED', 'IN_TRANSIT', 'REVIEW' => 'bg-blue-50 text-blue-700 border-blue-200',
            'RECEIVING', 'PICKING', 'PACKING', 'COUNTING', 'IN_PROGRESS' => 'bg-amber-50 text-amber-800 border-amber-200',
            'QC_PENDING', 'PENDING_APPROVAL', 'QUARANTINE', 'PUTAWAY_PENDING' => 'bg-orange-50 text-orange-700 border-orange-200',
            'COMPLETED', 'APPROVED', 'SHIPPED', 'PASSED', 'PICKED', 'PACKED' => 'bg-teal-50 text-teal-700 border-teal-200',
            'CANCELLED', 'REJECTED' => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {$colorClasses}"]) }}>
    {{ $label }}
</span>
