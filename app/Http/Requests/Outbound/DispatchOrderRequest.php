<?php

declare(strict_types=1);

namespace App\Http\Requests\Outbound;

use App\DTOs\Outbound\DispatchOrderDTO;
use Illuminate\Foundation\Http\FormRequest;

class DispatchOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && ($user->can('outbound.dispatch') || $user->can('outbound.dispatch.approve'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'courier_name' => ['nullable', 'string', 'max:100'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function toDto(int $deliveryOrderId, int $dispatcherId): DispatchOrderDTO
    {
        $validated = $this->validated();

        return new DispatchOrderDTO(
            deliveryOrderId: $deliveryOrderId,
            dispatcherId: $dispatcherId,
            courierName: $validated['courier_name'] ?? null,
            trackingNumber: $validated['tracking_number'] ?? null,
        );
    }
}
