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
        Schema::create('olympiad_news', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->text('description');
            $table->string('slug')->unique();
            $table->dateTime('publish_date');
            $table->foreignId('olympiad_id')->constrained()->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('olympiad_news');
    }
};
