<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('olympiad_application_documents', function (Blueprint $table) {
            $table->id();

            $table->enum('education_manager_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('education_manager_reject_reason')->nullable();
            $table->timestamp('education_manager_reviewed_at')->nullable();

            $table->enum('olympiad_manager_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('olympiad_manager_reject_reason')->nullable();
            $table->timestamp('olympiad_manager_reviewed_at')->nullable();

            $table->foreignId('olympiad_application_id')->constrained('olympiad_applications')->cascadeOnDelete();
            $table->foreignId('document_id')->constrained('documents')->cascadeOnDelete();

            $table->unique(['olympiad_application_id', 'document_id'], 'app_doc_unique');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('olympiad_application_documents');
    }
};
