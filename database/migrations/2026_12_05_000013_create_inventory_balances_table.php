<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inventory_balances', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('warehouse_id')
                ->constrained('warehouses')
                ->restrictOnDelete();
            $table->foreignId('bin_id')
                ->constrained('bins')
                ->restrictOnDelete();
            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();
            $table->foreignId('batch_id')
                ->nullable()
                ->constrained('product_batches')
                ->restrictOnDelete();
            $table->unsignedBigInteger('batch_key')
                ->storedAs('COALESCE(batch_id, 0)');
            $table->decimal('qty_on_hand', 15, 4)->default(0);
            $table->decimal('qty_allocated', 15, 4)->default(0);
            $table->decimal('qty_quarantine', 15, 4)->default(0);
            $table->timestamps();

            $table->unique(['warehouse_id', 'bin_id', 'product_id', 'batch_key'], 'inventory_balances_unique_slot');
            $table->index(['warehouse_id', 'product_id', 'qty_on_hand'], 'inventory_balances_wh_prod_qty_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_balances');
    }
};
