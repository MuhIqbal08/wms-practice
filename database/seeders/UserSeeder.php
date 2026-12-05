<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $warehouses = Warehouse::query()->orderBy('id')->get();

        $users = [
            [
                'employee_code' => 'EMP-001',
                'name' => 'System Super Admin',
                'email' => 'superadmin@wms.test',
                'role' => RoleName::SUPER_ADMIN,
                'all_warehouses' => true,
            ],
            [
                'employee_code' => 'EMP-002',
                'name' => 'Budi Santoso (Warehouse Manager)',
                'email' => 'manager@wms.test',
                'role' => RoleName::WAREHOUSE_MANAGER,
                'all_warehouses' => true,
            ],
            [
                'employee_code' => 'EMP-003',
                'name' => 'Siti Rahma (Inventory Controller)',
                'email' => 'ic@wms.test',
                'role' => RoleName::INVENTORY_CONTROLLER,
                'all_warehouses' => true,
            ],
            [
                'employee_code' => 'EMP-004',
                'name' => 'Andi Wijaya (Inbound Admin)',
                'email' => 'inbound@wms.test',
                'role' => RoleName::INBOUND_ADMIN,
                'all_warehouses' => false,
            ],
            [
                'employee_code' => 'EMP-005',
                'name' => 'Dewi Lestari (Outbound Admin)',
                'email' => 'outbound@wms.test',
                'role' => RoleName::OUTBOUND_ADMIN,
                'all_warehouses' => false,
            ],
            [
                'employee_code' => 'EMP-006',
                'name' => 'Rudi Hartono (QC Inspector)',
                'email' => 'qc@wms.test',
                'role' => RoleName::QC_INSPECTOR,
                'all_warehouses' => false,
            ],
            [
                'employee_code' => 'EMP-007',
                'name' => 'Agus Pratama (Warehouse Operator)',
                'email' => 'operator@wms.test',
                'role' => RoleName::WAREHOUSE_OPERATOR,
                'all_warehouses' => false,
            ],
        ];

        foreach ($users as $userData) {
            $user = User::query()->firstOrCreate(
                ['email' => $userData['email']],
                [
                    'employee_code' => $userData['employee_code'],
                    'name' => $userData['name'],
                    'password' => Hash::make('password'),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ],
            );

            $user->syncRoles([$userData['role']->value]);

            if ($warehouses->isNotEmpty()) {
                $assignedWarehouses = $userData['all_warehouses']
                    ? $warehouses
                    : $warehouses->take(1);

                $syncPayload = [];
                foreach ($assignedWarehouses as $index => $wh) {
                    $syncPayload[$wh->id] = ['is_default' => $index === 0];
                }
                $user->warehouses()->sync($syncPayload);
            }
        }
    }
}
