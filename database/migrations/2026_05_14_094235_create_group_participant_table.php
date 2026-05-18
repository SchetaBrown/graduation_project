<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('group_participant', function (Blueprint $table) {
            $table->foreignId('participant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('olympiad_group_id')->constrained()->cascadeOnDelete();
            $table->primary(['participant_id', 'olympiad_group_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('group_participant');
    }
};
