<?php

declare(strict_types=1);

namespace App\Enums;

enum RoleName: string
{
    case SUPER_ADMIN = 'SUPER_ADMIN';
    case WAREHOUSE_MANAGER = 'WAREHOUSE_MANAGER';
    case INVENTORY_CONTROLLER = 'INVENTORY_CONTROLLER';
    case INBOUND_ADMIN = 'INBOUND_ADMIN';
    case OUTBOUND_ADMIN = 'OUTBOUND_ADMIN';
    case QC_INSPECTOR = 'QC_INSPECTOR';
    case WAREHOUSE_OPERATOR = 'WAREHOUSE_OPERATOR';

    public function label(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'Super Admin',
            self::WAREHOUSE_MANAGER => 'Warehouse Manager',
            self::INVENTORY_CONTROLLER => 'Inventory Controller',
            self::INBOUND_ADMIN => 'Inbound Admin',
            self::OUTBOUND_ADMIN => 'Outbound Admin',
            self::QC_INSPECTOR => 'QC Inspector',
            self::WAREHOUSE_OPERATOR => 'Warehouse Operator',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'bg-purple-100 text-purple-700',
            self::WAREHOUSE_MANAGER => 'bg-blue-100 text-blue-700',
            self::INVENTORY_CONTROLLER => 'bg-teal-100 text-teal-700',
            self::INBOUND_ADMIN => 'bg-amber-100 text-amber-800',
            self::OUTBOUND_ADMIN => 'bg-orange-100 text-orange-700',
            self::QC_INSPECTOR => 'bg-rose-100 text-rose-700',
            self::WAREHOUSE_OPERATOR => 'bg-slate-100 text-slate-700',
        };
    }

    /**
     * Default granular permissions per role aligned with PRD Segregation of Duties.
     *
     * @return list<string>
     */
    public function defaultPermissions(): array
    {
        return match ($this) {
            self::SUPER_ADMIN => [
                'warehouse.view', 'warehouse.create', 'warehouse.update', 'warehouse.delete',
                'location.view', 'location.create', 'location.update', 'location.delete',
                'product.view', 'product.create', 'product.update', 'product.delete',
                'user.view', 'user.create', 'user.update', 'user.delete',
                'inventory.ledger.view', 'audit.view',
            ],
            self::WAREHOUSE_MANAGER => [
                'warehouse.view', 'location.view', 'product.view', 'product.create', 'product.update',
                'user.view',
                'inbound.view', 'qc.view', 'putaway.view',
                'inventory.balance.view', 'inventory.ledger.view',
                'transfer.view', 'transfer.approve',
                'opname.view', 'opname.approve',
                'adjustment.view', 'adjustment.approve', 'adjustment.reject',
                'outbound.view', 'outbound.dispatch.approve', 'picking.view', 'packing.view',
                'report.view', 'audit.view',
            ],
            self::INVENTORY_CONTROLLER => [
                'warehouse.view', 'location.view', 'product.view', 'product.create', 'product.update',
                'inbound.view', 'qc.view', 'putaway.view',
                'inventory.balance.view', 'inventory.ledger.view',
                'transfer.view', 'transfer.create',
                'opname.view', 'opname.create', 'opname.review',
                'adjustment.view', 'adjustment.create',
                'outbound.view', 'report.view',
            ],
            self::INBOUND_ADMIN => [
                'warehouse.view', 'location.view', 'product.view',
                'inbound.view', 'inbound.create', 'inbound.update', 'inbound.receive',
                'qc.view', 'putaway.view',
                'inventory.balance.view', 'inventory.ledger.view',
            ],
            self::OUTBOUND_ADMIN => [
                'warehouse.view', 'location.view', 'product.view',
                'inventory.balance.view', 'inventory.ledger.view',
                'outbound.view', 'outbound.create', 'outbound.update', 'outbound.allocate', 'outbound.dispatch',
                'picking.view', 'packing.view',
            ],
            self::QC_INSPECTOR => [
                'warehouse.view', 'location.view', 'product.view',
                'inbound.view', 'qc.view', 'qc.execute',
                'inventory.balance.view', 'inventory.ledger.view',
            ],
            self::WAREHOUSE_OPERATOR => [
                'warehouse.view', 'location.view', 'product.view',
                'inbound.view', 'putaway.view', 'putaway.execute',
                'inventory.balance.view',
                'transfer.view', 'transfer.execute',
                'opname.view', 'opname.count',
                'outbound.view', 'picking.view', 'picking.execute', 'packing.view', 'packing.execute',
            ],
        };
    }
}
