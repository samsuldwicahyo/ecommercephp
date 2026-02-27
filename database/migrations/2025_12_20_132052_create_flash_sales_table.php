<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('flash_sales', function (Blueprint $table) {
        $table->id();
        $table->string('title')->default('Flash Sale!');
        $table->string('discount_text')->default('Get 25% off - Limited Time Offer');
        $table->dateTime('end_time');
        $table->string('image_1')->nullable(); // Tambahan Gambar 1
        $table->string('image_2')->nullable(); // Tambahan Gambar 2
        $table->string('button_link')->default('/shop');
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flash_sales');
    }
};
