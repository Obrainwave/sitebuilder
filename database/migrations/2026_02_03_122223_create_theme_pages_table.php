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
        Schema::create('theme_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('theme_id')->constrained()->onDelete('cascade');
            $table->string('slug'); // home, about, services, contact
            $table->string('title');
            $table->boolean('menu_visible')->default(true);
            $table->integer('default_order')->default(0);
            $table->string('page_type')->default('page'); // page, blog, etc.
            $table->timestamps();
            
            $table->unique(['theme_id', 'slug']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('theme_pages');
    }
};
