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
        Schema::create('racks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('zone_id')
                ->constrained('zones')
                ->restrictOnDelete();
            $table->string('code', 30);
            $table->string('aisle', 20)->nullable();
            $table->timestamps();

            $table->unique(['zone_id', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('racks');
    }
};
