<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('olympiad_group_documents', function (Blueprint $table) {
            $table->id();

            $table->enum('status', ['pending_olympiad_manager', 'approved', 'rejected']);

            $table->boolean('olympiad_manager_approved')->nullable()->default(false);
            $table->text('olympiad_manager_reject_reason')->nullable();
            $table->timestamp('olympiad_manager_reviewed_at')->nullable();

            $table->foreignId('olympiad_group_id')->constrained('olympiad_groups')->cascadeOnDelete();
            $table->foreignId('document_id')->constrained('documents')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('olympiad_group_documents');
    }
};
