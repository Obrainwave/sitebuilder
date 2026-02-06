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
        Schema::create('page_content', function (Blueprint $table) {
            $table->id();
            $table->foreignId('website_id')->constrained()->onDelete('cascade');
            $table->foreignId('theme_page_id')->constrained()->onDelete('cascade');
            $table->string('banner_image')->nullable();
            $table->text('banner_text')->nullable();
            $table->json('content_blocks')->nullable(); // Array of content blocks
            $table->integer('block_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            
            $table->unique(['website_id', 'theme_page_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_content');
    }
};
