@props([
    'striped' => true,
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl shadow-[0_4px_20px_-2px_rgba(30,36,104,0.05)] border border-border-subtle overflow-hidden']) }}>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            @isset($head)
                <thead class="bg-table-header text-brand-navy text-[13px] font-bold">
                    {{ $head }}
                </thead>
            @endisset

            <tbody class="divide-y divide-[#F1F3F9] text-[13px] text-slate-700 {{ $striped ? '[&>tr]:bg-white [&>tr:nth-child(even)]:bg-table-row-alt' : '[&>tr]:bg-white' }} [&>tr]:hover:bg-[#F3F5FC] [&>tr]:transition-colors">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @isset($pagination)
        <div class="px-5 py-3.5 border-t border-border-subtle bg-white">
            {{ $pagination }}
        </div>
    @endisset
</div>
