<?php

declare(strict_types=1);

namespace App\Http\Requests\Master;

use App\DTOs\Master\CreateWarehouseDTO;
use Illuminate\Foundation\Http\FormRequest;

class StoreWarehouseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('warehouse.create') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:20', 'unique:warehouses,code'],
            'name' => ['required', 'string', 'max:120'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:80'],
        ];
    }

    public function toDto(): CreateWarehouseDTO
    {
        $validated = $this->validated();

        return new CreateWarehouseDTO(
            code: strtoupper(trim((string) $validated['code'])),
            name: trim((string) $validated['name']),
            address: $validated['address'] ?? null,
            city: $validated['city'] ?? null,
        );
    }
}
