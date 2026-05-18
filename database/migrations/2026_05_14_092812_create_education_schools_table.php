<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('education_schools', function (Blueprint $table) {
            $table->id();

            $table->string('full_name');
            $table->string('short_name');
            $table->string('director_full_name');
            $table->string('inn')->unique();
            $table->text('address');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('education_schools');
    }
};
