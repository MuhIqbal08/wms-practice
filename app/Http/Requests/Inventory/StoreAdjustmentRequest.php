<?php

declare(strict_types=1);

namespace App\Http\Requests\Inventory;

use App\DTOs\Inventory\CreateStockAdjustmentDTO;
use App\Enums\AdjustmentReason;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAdjustmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('adjustment.create') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $warehouseId = (int) $this->session()->get('current_warehouse_id');

        return [
            'stock_opname_id' => ['nullable', 'integer', 'exists:stock_opnames,id'],
            'reason_code' => ['required', Rule::enum(AdjustmentReason::class)],
            'notes' => ['required', 'string', 'max:500'],
            'bin_id' => [
                'required',
                'integer',
                Rule::exists('bins', 'id')->where('warehouse_id', $warehouseId),
            ],
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'batch_id' => ['nullable', 'integer', 'exists:product_batches,id'],
            'qty_adjustment' => ['required', 'numeric', 'not_in:0'],
        ];
    }

    public function toDto(int $warehouseId, int $requestedBy): CreateStockAdjustmentDTO
    {
        $validated = $this->validated();

        return new CreateStockAdjustmentDTO(
            warehouseId: $warehouseId,
            stockOpnameId: isset($validated['stock_opname_id']) && $validated['stock_opname_id'] !== '' ? (int) $validated['stock_opname_id'] : null,
            reasonCode: AdjustmentReason::from((string) $validated['reason_code']),
            notes: trim((string) $validated['notes']),
            requestedBy: $requestedBy,
            items: [
                [
                    'bin_id' => (int) $validated['bin_id'],
                    'product_id' => (int) $validated['product_id'],
                    'batch_id' => isset($validated['batch_id']) && $validated['batch_id'] !== '' ? (int) $validated['batch_id'] : null,
                    'qty_adjustment' => (float) $validated['qty_adjustment'],
                ],
            ],
        );
    }
}
