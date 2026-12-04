<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\AdjustmentReason;
use App\Enums\AdjustmentStatus;
use App\Enums\InboundStatus;
use App\Enums\MovementType;
use App\Enums\OpnameStatus;
use App\Enums\OutboundStatus;
use App\Enums\PickListStatus;
use App\Enums\QcStatus;
use App\Enums\RoleName;
use App\Enums\RotationMethod;
use App\Enums\TransferStatus;
use App\Enums\TransferType;
use App\Enums\ZoneType;
use App\Exceptions\BinFrozenException;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidStateTransitionException;
use App\Exceptions\QuarantineStockException;
use App\Exceptions\SegregationOfDutiesException;
use App\Exceptions\UnauthorizedWarehouseAccessException;
use App\Exceptions\WarehouseAccessDeniedException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class DomainEnumsAndExceptionsTest extends TestCase
{
    #[Test]
    public function all_enums_provide_non_empty_labels_and_colors(): void
    {
        $enumClasses = [
            RoleName::class,
            ZoneType::class,
            RotationMethod::class,
            MovementType::class,
            InboundStatus::class,
            QcStatus::class,
            OutboundStatus::class,
            PickListStatus::class,
            TransferType::class,
            TransferStatus::class,
            OpnameStatus::class,
            AdjustmentReason::class,
            AdjustmentStatus::class,
        ];

        foreach ($enumClasses as $enumClass) {
            foreach ($enumClass::cases() as $case) {
                $this->assertNotEmpty($case->label(), "{$enumClass}::{$case->name} must have a label");
                $this->assertNotEmpty($case->color(), "{$enumClass}::{$case->name} must have a color");
            }
        }
    }

    #[Test]
    public function inbound_status_enforces_valid_state_transitions(): void
    {
        $this->assertTrue(InboundStatus::DRAFT->canTransitionTo(InboundStatus::SCHEDULED));
        $this->assertTrue(InboundStatus::DRAFT->canTransitionTo(InboundStatus::CANCELLED));
        $this->assertFalse(InboundStatus::DRAFT->canTransitionTo(InboundStatus::COMPLETED));
        $this->assertFalse(InboundStatus::COMPLETED->canTransitionTo(InboundStatus::DRAFT));

        $this->assertSame(
            InboundStatus::SCHEDULED,
            InboundStatus::DRAFT->transitionTo(InboundStatus::SCHEDULED, 'INB-202612-0001'),
        );

        $this->expectException(InvalidStateTransitionException::class);
        $this->expectExceptionMessage('INB-202612-0001');
        InboundStatus::DRAFT->transitionTo(InboundStatus::COMPLETED, 'INB-202612-0001');
    }

    #[Test]
    public function outbound_status_enforces_valid_state_transitions(): void
    {
        $this->assertTrue(OutboundStatus::DRAFT->canTransitionTo(OutboundStatus::ALLOCATED));
        $this->assertTrue(OutboundStatus::ALLOCATED->canTransitionTo(OutboundStatus::PICKING));
        $this->assertTrue(OutboundStatus::PICKING->canTransitionTo(OutboundStatus::PICKED));
        $this->assertTrue(OutboundStatus::PICKED->canTransitionTo(OutboundStatus::PACKING));
        $this->assertTrue(OutboundStatus::PACKING->canTransitionTo(OutboundStatus::PACKED));
        $this->assertTrue(OutboundStatus::PACKED->canTransitionTo(OutboundStatus::SHIPPED));
        $this->assertFalse(OutboundStatus::SHIPPED->canTransitionTo(OutboundStatus::CANCELLED));

        $this->expectException(InvalidStateTransitionException::class);
        OutboundStatus::DRAFT->transitionTo(OutboundStatus::SHIPPED, 'OUT-202612-0001');
    }

    #[Test]
    public function adjustment_status_enforces_valid_state_transitions(): void
    {
        $this->assertTrue(AdjustmentStatus::PENDING_APPROVAL->canTransitionTo(AdjustmentStatus::APPROVED));
        $this->assertTrue(AdjustmentStatus::PENDING_APPROVAL->canTransitionTo(AdjustmentStatus::REJECTED));
        $this->assertFalse(AdjustmentStatus::APPROVED->canTransitionTo(AdjustmentStatus::REJECTED));

        $this->expectException(InvalidStateTransitionException::class);
        AdjustmentStatus::REJECTED->transitionTo(AdjustmentStatus::APPROVED, 'ADJ-202612-0001');
    }

    #[Test]
    public function role_name_provides_default_permissions_with_segregation_of_duties(): void
    {
        $icPermissions = RoleName::INVENTORY_CONTROLLER->defaultPermissions();
        $managerPermissions = RoleName::WAREHOUSE_MANAGER->defaultPermissions();

        $this->assertContains('adjustment.create', $icPermissions);
        $this->assertNotContains('adjustment.approve', $icPermissions);

        $this->assertContains('adjustment.approve', $managerPermissions);
        $this->assertNotContains('adjustment.create', $managerPermissions);
    }

    #[Test]
    public function domain_exceptions_format_descriptive_messages(): void
    {
        $stockException = InsufficientStockException::forProduct('SKU-001', 10.0, 4.5, 'Z1-A01-B01');
        $this->assertStringContainsString('SKU-001', $stockException->getMessage());
        $this->assertStringContainsString('Z1-A01-B01', $stockException->getMessage());

        $quarantineException = QuarantineStockException::cannotAllocate('SKU-002', 5.0);
        $this->assertStringContainsString('SKU-002', $quarantineException->getMessage());

        $warehouseException = UnauthorizedWarehouseAccessException::forWarehouse(7, 2, 'WH-JKT-01');
        $this->assertStringContainsString('WH-JKT-01', $warehouseException->getMessage());

        $deniedException = new WarehouseAccessDeniedException;
        $this->assertInstanceOf(UnauthorizedWarehouseAccessException::class, $deniedException);

        $sodException = SegregationOfDutiesException::sameActor('ADJ-202612-0001', 5);
        $this->assertStringContainsString('ADJ-202612-0001', $sodException->getMessage());

        $binException = BinFrozenException::forBin('Z1-A01-B02');
        $this->assertStringContainsString('Z1-A01-B02', $binException->getMessage());
    }
}
