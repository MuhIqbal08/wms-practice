<?php

declare(strict_types=1);

namespace App\Http\Requests\Outbound;

use App\DTOs\Outbound\CreateSalesOrderDTO;
use App\Models\Customer;
use Illuminate\Foundation\Http\FormRequest;

class StoreSalesOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('outbound.create') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'customer_name' => ['nullable', 'string', 'max:150'],
            'shipping_address' => ['required', 'string'],
            'requested_ship_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.requested_qty' => ['required', 'numeric', 'gt:0'],
        ];
    }

    public function toDto(int $warehouseId, int $actorId): CreateSalesOrderDTO
    {
        $validated = $this->validated();

        $customerId = isset($validated['customer_id']) && $validated['customer_id'] !== ''
            ? (int) $validated['customer_id']
            : null;

        $customerName = (string) ($validated['customer_name'] ?? '');
        if ($customerName === '' && $customerId !== null) {
            $customerName = (string) (Customer::query()->where('id', $customerId)->value('name') ?? 'Customer');
        }

        $items = [];
        foreach ($validated['items'] as $item) {
            $items[] = [
                'product_id' => (int) $item['product_id'],
                'requested_qty' => (float) $item['requested_qty'],
            ];
        }

        return new CreateSalesOrderDTO(
            warehouseId: $warehouseId,
            customerId: $customerId,
            customerName: $customerName !== '' ? $customerName : 'Walk-in Customer',
            shippingAddress: trim((string) $validated['shipping_address']),
            requestedShipDate: (string) $validated['requested_ship_date'],
            notes: $validated['notes'] ?? null,
            createdBy: $actorId,
            items: $items,
        );
    }
}
