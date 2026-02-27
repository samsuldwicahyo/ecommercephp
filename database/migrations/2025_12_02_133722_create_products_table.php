<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->nullable();
            $table->string('tags')->nullable();
            $table->text('description')->nullable();
            $table->json('images')->nullable();

            // ✅ Variant utama
            $table->string('variant')->nullable();

            // ✅ Variant value
            $table->string('variant_value')->nullable();

            $table->integer('stock')->default(0);

            // Pricing
            $table->integer('base_price')->nullable();
            $table->integer('discount_price')->nullable();

            // JSON Variants
            $table->json('variants')->nullable();

            // ✅ NEW: Fragrance Notes (Unsur Aroma)
            $table->text('top_notes')->nullable();
            $table->text('middle_notes')->nullable();
            $table->text('base_notes')->nullable();

            // Organize
            $table->string('vendor')->nullable();
            $table->string('category')->nullable();
            $table->string('collection')->nullable();
            $table->string('status')->default('Published');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
