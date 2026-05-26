<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('olympiad_employees', function (Blueprint $table) {
            $table->id();

            $table->enum('type', ['olympiad_manager', 'accompanying', 'new_editor', 'other']);
            $table->foreignId('olympiad_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('olympiad_employees');
    }
};
