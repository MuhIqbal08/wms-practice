<?php

declare(strict_types=1);

namespace App\Http\Requests\Master;

use App\DTOs\Master\CreateSupplierDTO;
use Illuminate\Foundation\Http\FormRequest;

class StoreSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && ($user->can('product.create') || $user->can('warehouse.create'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:30', 'unique:suppliers,code'],
            'name' => ['required', 'string', 'max:150'],
            'contact_person' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:80'],
        ];
    }

    public function toDto(): CreateSupplierDTO
    {
        $validated = $this->validated();

        return new CreateSupplierDTO(
            code: strtoupper(trim((string) $validated['code'])),
            name: trim((string) $validated['name']),
            contactPerson: $validated['contact_person'] ?? null,
            phone: $validated['phone'] ?? null,
            email: $validated['email'] ?? null,
            address: $validated['address'] ?? null,
            city: $validated['city'] ?? null,
        );
    }
}
