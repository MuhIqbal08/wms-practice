<?php

declare(strict_types=1);

namespace App\Http\Requests\Inbound;

use App\DTOs\Inbound\CreatePurchaseOrderDTO;
use Illuminate\Foundation\Http\FormRequest;

class StorePurchaseOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('inbound.create') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'expected_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.ordered_qty' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_cost' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function toDto(int $warehouseId, int $actorId): CreatePurchaseOrderDTO
    {
        $validated = $this->validated();

        $items = [];
        foreach ($validated['items'] as $item) {
            $items[] = [
                'product_id' => (int) $item['product_id'],
                'ordered_qty' => (float) $item['ordered_qty'],
                'unit_cost' => (float) ($item['unit_cost'] ?? 0),
            ];
        }

        return new CreatePurchaseOrderDTO(
            warehouseId: $warehouseId,
            supplierId: (int) $validated['supplier_id'],
            expectedDate: $validated['expected_date'] ?? null,
            notes: $validated['notes'] ?? null,
            createdBy: $actorId,
            items: $items,
        );
    }
}
