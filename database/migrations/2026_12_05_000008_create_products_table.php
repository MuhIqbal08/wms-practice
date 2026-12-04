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
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('sku', 50)->unique();
            $table->string('barcode', 80)->unique()->nullable();
            $table->string('name', 200);
            $table->string('category', 100)->nullable();
            $table->string('base_uom', 20);
            $table->string('rotation_method', 10)->default('FEFO');
            $table->boolean('requires_batch')->default(false);
            $table->boolean('requires_expiry')->default(false);
            $table->boolean('requires_serial')->default(false);
            $table->boolean('requires_qc')->default(false);
            $table->unsignedInteger('shelf_life_days')->nullable();
            $table->decimal('min_stock_alert', 15, 4)->default(0);
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['category', 'is_active']);
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
