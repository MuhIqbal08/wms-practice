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
        Schema::create('pick_list_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('pick_list_id')
                ->constrained('pick_lists')
                ->cascadeOnDelete();
            $table->foreignId('sales_order_item_id')
                ->constrained('sales_order_items')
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
            $table->decimal('qty_to_pick', 15, 4);
            $table->decimal('qty_picked', 15, 4)->default(0);
            $table->foreignId('picked_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();
            $table->timestamp('picked_at')->nullable();
            $table->timestamps();

            $table->index(['pick_list_id', 'bin_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pick_list_items');
    }
};
