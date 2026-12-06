<?php

declare(strict_types=1);

namespace App\Http\Requests\Outbound;

use App\DTOs\Outbound\PackOrderDTO;
use Illuminate\Foundation\Http\FormRequest;

class PackOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && ($user->can('packing.execute') || $user->can('outbound.dispatch'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'courier_name' => ['nullable', 'string', 'max:100'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function toDto(int $salesOrderId, int $packerId): PackOrderDTO
    {
        $validated = $this->validated();

        return new PackOrderDTO(
            salesOrderId: $salesOrderId,
            packerId: $packerId,
            courierName: $validated['courier_name'] ?? null,
            trackingNumber: $validated['tracking_number'] ?? null,
            notes: $validated['notes'] ?? null,
        );
    }
}
