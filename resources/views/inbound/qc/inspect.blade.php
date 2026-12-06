<x-layouts.app title="Execute QC Inspection" activeMenu="inbound-qc">
    <x-slot:subtitle>{{ $qcInspection->qc_number }} | {{ $qcInspection->product->name }}</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('inbound.qc.index')">Back to QC Queue</x-button>
    </x-slot:actions>

    <form
        action="{{ route('inbound.qc.store', $qcInspection) }}"
        method="POST"
        x-data="{
            total: {{ (float) $qcInspection->inspected_qty }},
            passed: {{ (float) $qcInspection->inspected_qty }},
            rejected: 0,
            quarantine: 0
        }"
        class="space-y-6"
    >
        @csrf

        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs grid grid-cols-1 sm:grid-cols-3 gap-6 text-sm">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Staging / Quarantine Bin</div>
                <div class="font-mono font-bold text-brand-navy mt-1">{{ $qcInspection->goodsReceiptItem?->stagingBin?->code ?? '-' }}</div>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Batch &amp; Expiry</div>
                <div class="font-mono font-bold text-slate-800 mt-1">
                    {{ $qcInspection->batch?->batch_number ?? 'NON-BATCH' }}
                    @if ($qcInspection->batch?->expiry_date)
                        (Exp: {{ $qcInspection->batch->expiry_date->toDateString() }})
                    @endif
                </div>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Inspected Qty</div>
                <div class="font-mono text-lg font-extrabold text-brand-navy mt-0.5">{{ number_format((float) $qcInspection->inspected_qty, 0) }} {{ $qcInspection->product->base_uom }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-5">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy border-b border-border-subtle pb-3">
                Inspection Breakdown
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="qc-passed" class="block text-xs font-bold uppercase tracking-wider text-teal-800 mb-1.5">Passed Qty (Release to Put-away)</label>
                    <input id="qc-passed" name="passed_qty" type="number" step="0.0001" x-model.number="passed" class="w-full min-h-10 px-3.5 py-2 rounded-lg border border-[#DCE0EC] text-sm font-bold tabular-nums focus:border-brand-navy focus:outline-none" required>
                </div>
                <div>
                    <label for="qc-quarantine" class="block text-xs font-bold uppercase tracking-wider text-amber-800 mb-1.5">Hold / Quarantine Qty</label>
                    <input id="qc-quarantine" name="quarantine_qty" type="number" step="0.0001" x-model.number="quarantine" class="w-full min-h-10 px-3.5 py-2 rounded-lg border border-[#DCE0EC] text-sm font-bold tabular-nums focus:border-brand-navy focus:outline-none" required>
                </div>
                <div>
                    <label for="qc-rejected" class="block text-xs font-bold uppercase tracking-wider text-rose-700 mb-1.5">Rejected Qty (Damaged/Defective)</label>
                    <input id="qc-rejected" name="rejected_qty" type="number" step="0.0001" x-model.number="rejected" class="w-full min-h-10 px-3.5 py-2 rounded-lg border border-[#DCE0EC] text-sm font-bold tabular-nums focus:border-brand-navy focus:outline-none" required>
                </div>
            </div>

            <div class="p-3 rounded-xl bg-canvas-bg border border-border-subtle flex items-center justify-between text-xs">
                <span class="font-semibold text-slate-700">Allocated Total Check:</span>
                <span
                    class="font-mono font-bold"
                    :class="Math.abs((passed + quarantine + rejected) - total) < 0.001 ? 'text-teal-700' : 'text-rose-700'"
                    x-text="`${passed + quarantine + rejected} / ${total} {{ $qcInspection->product->base_uom }}`"
                ></span>
            </div>

            <x-form-input name="failure_reason" label="Failure / Rejection Notes (Required if Rejected > 0)" placeholder="Damaged outer blister packaging..." />
        </div>

        <div class="flex justify-end gap-3">
            <x-button variant="secondary" :href="route('inbound.qc.index')">Cancel</x-button>
            <x-button type="submit">Submit QC Decision</x-button>
        </div>
    </form>
</x-layouts.app>
