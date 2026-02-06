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
        Schema::table('form_submissions', function (Blueprint $table) {
            // Drop the existing foreign key constraint first
            $table->dropForeign(['form_id']);
            
            // Make form_id nullable (for page-embedded forms)
            $table->foreignId('form_id')->nullable()->change();
            
            // Re-add foreign key constraint as nullable
            $table->foreign('form_id')->references('id')->on('forms')->onDelete('cascade');
            
            // Add page_id to track which page the submission came from
            $table->foreignId('page_id')->nullable()->after('website_id')->constrained('theme_pages')->onDelete('cascade');
            
            // Add step to track which step of multi-step form (1 or 2)
            $table->integer('step')->nullable()->after('page_id');
            
            // Add submission_reference to link step 1 and step 2 submissions
            $table->string('submission_reference')->nullable()->after('step');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('form_submissions', function (Blueprint $table) {
            $table->dropForeign(['page_id']);
            $table->dropColumn(['page_id', 'step', 'submission_reference']);
            // Note: We don't revert form_id to non-nullable as it might break existing data
        });
    }
};
