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
        Schema::create('olympiads', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->unsignedInteger('in_contest_limit');
            $table->unsignedInteger('out_contest_limit');
            $table->dateTime('reg_start');
            $table->dateTime('reg_end');
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->enum('status', ['register_open', 'register_closed', 'completed', 'will_be_available']);

            $table->text('declined_name')->nullable();

            $table->foreignId('olympiad_direction_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('olympiad_manager_id')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('olympiads');
    }
};
