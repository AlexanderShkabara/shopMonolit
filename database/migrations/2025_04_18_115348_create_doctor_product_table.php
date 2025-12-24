<?php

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
        Schema::create('doctor_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->index()->nullable()
                ->constrained('doctors')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('product_id')->index()->nullable()
                ->constrained('products')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_products');
    }
};
