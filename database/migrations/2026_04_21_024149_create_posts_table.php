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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('photo')->nullable();
            $table->text('caption'); 
            $table->enum('tagline', ['Senang', 'Sedih', 'Marah', 'Biasa']); 
            $table->enum('tag_kategori', ['#Belajar', '#Curhat', '#Prestasi', '#Lainnya']); 
            $table->integer('likes_count')->default(0); 
            $table->integer('repost_count')->default(0); 
            $table->string('tag_location')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
