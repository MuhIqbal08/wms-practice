@php
    $items = [
        ['sku' => 'MED-PARA-500', 'name' => 'Paracetamol 500mg Tablet', 'batch' => 'LOT-MED-PARA-500-A', 'exp' => '2027-02-05', 'qty' => 100, 'uom' => 'PCS'],
        ['sku' => 'MED-AMOX-500', 'name' => 'Amoxicillin 500mg Capsule', 'batch' => 'LOT-MED-AMOX-500-A', 'exp' => '2027-01-20', 'qty' => 50, 'uom' => 'PCS'],
        ['sku' => 'PKG-BOX-M', 'name' => 'Corrugated Shipping Box Medium', 'batch' => 'NON-BATCH', 'exp' => '-', 'qty' => 20, 'uom' => 'PCS'],
    ];
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Jalan - DO-202612-0001 | Enterprise WMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900 p-4 sm:p-8 print:bg-white print:p-0">
    {{-- Print Controls (Hidden on Print) --}}
    <div class="max-w-4xl mx-auto mb-4 flex items-center justify-between print:hidden">
        <a href="{{ route('outbound.shipping.show', ['id' => 1]) }}" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-xs font-bold uppercase tracking-wider text-slate-700 hover:bg-slate-50">
            Back to DO Detail
        </a>
        <button type="button" onclick="window.print()" class="px-5 py-2 rounded-lg bg-brand-navy text-white text-xs font-bold uppercase tracking-wider hover:bg-brand-navy-hover">
            Print Surat Jalan
        </button>
    </div>

    {{-- Printable Document --}}
    <div class="max-w-4xl mx-auto bg-white border border-slate-300 rounded-xl p-8 space-y-6 print:border-0 print:rounded-none print:p-0">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b-2 border-brand-navy pb-5">
            <div>
                <div class="text-xl font-extrabold uppercase tracking-wide text-brand-navy">SURAT JALAN / DELIVERY ORDER</div>
                <div class="text-xs text-slate-600 mt-1">Enterprise WMS Logistics | WH-JKT-01 (Jakarta Central Distribution Hub)</div>
            </div>
            <div class="text-right">
                <div class="font-mono text-base font-extrabold text-brand-navy">DO-202612-0001</div>
                <div class="font-mono text-xs text-slate-600">Ref SO: SO-202612-0010</div>
                <div class="font-mono text-xs text-slate-600">Date: 2026-12-05</div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs">
            <div class="space-y-1">
                <div class="font-bold uppercase tracking-wider text-slate-500">Ship To (Customer)</div>
                <div class="text-sm font-bold text-slate-900">RSUP Cipto Mangunkusumo</div>
                <div class="text-slate-700">Jl. Diponegoro No. 71, Jakarta Pusat</div>
                <div class="text-slate-600">Attn: Instalasi Farmasi (021-3193080)</div>
            </div>
            <div class="space-y-1">
                <div class="font-bold uppercase tracking-wider text-slate-500">Carrier &amp; Dispatch Info</div>
                <div class="text-sm font-bold text-slate-900">JNE Cargo</div>
                <div class="font-mono text-slate-700">Tracking: JNE-992817412</div>
                <div class="text-slate-600">Total Packages: 1 Koli (12.50 kg)</div>
            </div>
        </div>

        <table class="w-full text-left border-collapse border border-slate-300 text-xs">
            <thead class="bg-table-header text-brand-navy font-bold">
                <tr>
                    <th class="border border-slate-300 py-2.5 px-3">No</th>
                    <th class="border border-slate-300 py-2.5 px-3">SKU</th>
                    <th class="border border-slate-300 py-2.5 px-3">Product Description</th>
                    <th class="border border-slate-300 py-2.5 px-3">Batch / Expiry</th>
                    <th class="border border-slate-300 py-2.5 px-3 text-right">Qty</th>
                    <th class="border border-slate-300 py-2.5 px-3">UoM</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $idx => $item)
                    <tr>
                        <td class="border border-slate-300 py-2.5 px-3 text-center">{{ $idx + 1 }}</td>
                        <td class="border border-slate-300 py-2.5 px-3 font-mono font-bold">{{ $item['sku'] }}</td>
                        <td class="border border-slate-300 py-2.5 px-3 font-semibold">{{ $item['name'] }}</td>
                        <td class="border border-slate-300 py-2.5 px-3 font-mono">{{ $item['batch'] }} ({{ $item['exp'] }})</td>
                        <td class="border border-slate-300 py-2.5 px-3 text-right font-mono font-bold">{{ number_format($item['qty']) }}</td>
                        <td class="border border-slate-300 py-2.5 px-3 font-mono">{{ $item['uom'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="grid grid-cols-3 gap-6 pt-8 text-center text-xs">
            <div>
                <div class="font-bold text-slate-700">Prepared By (Warehouse)</div>
                <div class="h-16 border-b border-slate-400 mx-6"></div>
                <div class="mt-2 font-semibold text-slate-600">Dewi Lestari</div>
            </div>
            <div>
                <div class="font-bold text-slate-700">Driver / Courier</div>
                <div class="h-16 border-b border-slate-400 mx-6"></div>
                <div class="mt-2 font-semibold text-slate-600">Signature &amp; Name</div>
            </div>
            <div>
                <div class="font-bold text-slate-700">Received By (Customer)</div>
                <div class="h-16 border-b border-slate-400 mx-6"></div>
                <div class="mt-2 font-semibold text-slate-600">Stamp &amp; Signature</div>
            </div>
        </div>
    </div>
</body>
</html>
