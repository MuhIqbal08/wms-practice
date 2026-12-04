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
        Schema::create('stock_movements', function (Blueprint $table): void {
            $table->id();
            $table->string('movement_number', 40)->unique();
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
            $table->string('movement_type', 30);
            $table->decimal('qty_before', 15, 4);
            $table->decimal('qty_change', 15, 4);
            $table->decimal('qty_after', 15, 4);
            $table->string('reference_type', 60);
            $table->unsignedBigInteger('reference_id');
            $table->string('notes', 255)->nullable();
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['warehouse_id', 'product_id', 'created_at'], 'stock_movements_card_idx');
            $table->index(['reference_type', 'reference_id'], 'stock_movements_reference_idx');
            $table->index(['bin_id', 'created_at'], 'stock_movements_bin_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
