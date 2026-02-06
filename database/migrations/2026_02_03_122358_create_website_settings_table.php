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
        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('website_id')->unique()->constrained()->onDelete('cascade');
            $table->string('homepage_slug')->nullable(); // Which page is the homepage
            $table->string('language', 10)->default('en');
            $table->string('timezone')->default('UTC');
            $table->boolean('maintenance_mode')->default(false);
            $table->string('maintenance_password')->nullable();
            $table->json('ip_whitelist')->nullable();
            $table->json('general_settings')->nullable(); // Store additional settings as JSON
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('website_settings');
    }
};
