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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            
            // Foreign Keys
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            
            // Kolom Rating
            $table->unsignedTinyInteger('rating')->default(5)->comment('Rating 1-5');
            
            // Data Ulasan (Disesuaikan dengan Form: Title & Content)
            $table->string('title')->nullable(); // Untuk menyimpan "Add Review Title"
            $table->text('review')->nullable(); // Ini menyimpan "Add Detailed Review" (content)
            
            // Kolom Media (Untuk menyimpan path Foto/Video)
            $table->string('media')->nullable();
            
            // Status Moderasi
            $table->enum('status', ['Pending', 'Published', 'Rejected'])->default('Pending');
            
            // Indeks
            $table->index('status');
            $table->index('rating');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};