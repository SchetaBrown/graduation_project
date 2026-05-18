<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('education_school_education_direction', function (Blueprint $table) {
            $table->foreignId('education_school_id')
                ->constrained()
                ->name('es_edu_school_fk');

            $table->foreignId('education_direction_id')
                ->constrained()
                ->name('es_edu_dir_fk');

            $table->primary(['education_school_id', 'education_direction_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('education_school_education_direction');
    }
};
