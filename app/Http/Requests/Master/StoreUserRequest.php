<?php

declare(strict_types=1);

namespace App\Http\Requests\Master;

use App\DTOs\Master\CreateUserDTO;
use App\Enums\RoleName;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('user.create') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'employee_code' => ['required', 'string', 'max:30', 'unique:users,employee_code'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::enum(RoleName::class)],
            'warehouses' => ['required', 'array', 'min:1'],
            'warehouses.*' => ['integer', 'exists:warehouses,id'],
        ];
    }

    public function toDto(): CreateUserDTO
    {
        $validated = $this->validated();

        return new CreateUserDTO(
            employeeCode: strtoupper(trim((string) $validated['employee_code'])),
            name: trim((string) $validated['name']),
            email: strtolower(trim((string) $validated['email'])),
            password: (string) ($validated['password'] ?? 'password'),
            role: RoleName::from((string) $validated['role']),
            warehouseIds: array_map('intval', $validated['warehouses']),
        );
    }
}
