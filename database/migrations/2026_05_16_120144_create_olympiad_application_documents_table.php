<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('olympiad_application_documents', function (Blueprint $table) {
            $table->id();

            $table->enum('status', ['pending_education_manager', 'pending_olympiad_manager', 'approved', 'rejected', 'out_of_contest'])->nullable();

            $table->boolean('education_manager_approved')->nullable()->default(false);
            $table->text('education_manager_reject_reason')->nullable();
            $table->timestamp('education_manager_reviewed_at')->nullable();

            $table->boolean('olympiad_manager_approved')->nullable()->default(false);
            $table->text('olympiad_manager_reject_reason')->nullable();
            $table->timestamp('olympiad_manager_reviewed_at')->nullable();

            $table->foreignId('olympiad_application_id')->constrained('olympiad_applications')->cascadeOnDelete();
            $table->foreignId('sample_document_id')->constrained('documents')->cascadeOnDelete();
            $table->foreignId('update_document_id')
                ->nullable()
                ->constrained('documents')
                ->nullOnDelete();

            $table->unique(['olympiad_application_id', 'update_document_id'], 'app_doc_unique');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('olympiad_application_documents');
    }
};
