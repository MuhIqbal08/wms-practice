<?php

declare(strict_types=1);

namespace App\Http\Requests\Inbound;

use App\DTOs\Inbound\ReceiveGoodsDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGoodsReceiptRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && ($user->can('inbound.receive') || $user->can('inbound.create'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $warehouseId = (int) $this->session()->get('current_warehouse_id');

        return [
            'purchase_order_id' => ['nullable', 'integer', 'exists:purchase_orders,id'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'staging_bin_id' => [
                'required',
                'integer',
                Rule::exists('bins', 'id')->where('warehouse_id', $warehouseId),
            ],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.purchase_order_item_id' => ['nullable', 'integer', 'exists:purchase_order_items,id'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.received_qty' => ['required', 'numeric', 'gt:0'],
            'items.*.batch_number' => ['nullable', 'string', 'max:80'],
            'items.*.manufactured_date' => ['nullable', 'date'],
            'items.*.expiry_date' => ['nullable', 'date'],
        ];
    }

    public function toDto(int $warehouseId, int $actorId): ReceiveGoodsDTO
    {
        $validated = $this->validated();

        $items = [];
        foreach ($validated['items'] as $item) {
            $items[] = [
                'purchase_order_item_id' => isset($item['purchase_order_item_id']) && $item['purchase_order_item_id'] !== ''
                    ? (int) $item['purchase_order_item_id']
                    : null,
                'product_id' => (int) $item['product_id'],
                'received_qty' => (float) $item['received_qty'],
                'batch_number' => $item['batch_number'] ?? null,
                'manufactured_date' => $item['manufactured_date'] ?? null,
                'expiry_date' => $item['expiry_date'] ?? null,
            ];
        }

        return new ReceiveGoodsDTO(
            warehouseId: $warehouseId,
            purchaseOrderId: isset($validated['purchase_order_id']) && $validated['purchase_order_id'] !== ''
                ? (int) $validated['purchase_order_id']
                : null,
            supplierId: (int) $validated['supplier_id'],
            stagingBinId: (int) $validated['staging_bin_id'],
            notes: $validated['notes'] ?? null,
            actorId: $actorId,
            items: $items,
        );
    }
}
