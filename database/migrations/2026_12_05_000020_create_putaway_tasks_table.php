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
        Schema::create('putaway_tasks', function (Blueprint $table): void {
            $table->id();
            $table->string('task_number', 40)->unique();
            $table->foreignId('warehouse_id')
                ->constrained('warehouses')
                ->restrictOnDelete();
            $table->foreignId('goods_receipt_item_id')
                ->constrained('goods_receipt_items')
                ->cascadeOnDelete();
            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();
            $table->foreignId('batch_id')
                ->nullable()
                ->constrained('product_batches')
                ->restrictOnDelete();
            $table->foreignId('source_bin_id')
                ->constrained('bins')
                ->restrictOnDelete();
            $table->foreignId('destination_bin_id')
                ->nullable()
                ->constrained('bins')
                ->restrictOnDelete();
            $table->decimal('qty_to_putaway', 15, 4);
            $table->decimal('qty_putaway', 15, 4)->default(0);
            $table->string('status', 30)->default('PENDING');
            $table->foreignId('assigned_to')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();
            $table->foreignId('completed_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['warehouse_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('putaway_tasks');
    }
};
