<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();

            $table->string('path');
            $table->enum('status', ['uploaded', 'verified', 'rejected'])->default('uploaded');
            $table->enum('type', ['participant_application', 'participant_consent', 'manager_application', 'manager_consent', 'manager_participant_order', 'other']);

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->index(['user_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
