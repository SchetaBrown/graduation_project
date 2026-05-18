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
        Schema::create('olympiad_participant_type', function (Blueprint $table) {
            $table->foreignId('olympiad_id')->constrained()->cascadeOnDelete();
            $table->foreignId('participant_type_id')->constrained()->cascadeOnDelete();
            $table->primary(['olympiad_id', 'participant_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('olympiad_participant_type');
    }
};
