<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('olympiad_applications', function (Blueprint $table) {
            $table->id();

            $table->float('qualification_score')->default(0);

            $table->string('participant_full_name');
            $table->tinyInteger('participant_course');

            $table->enum('status', ['pending_education_manager', 'pending_olympiad_manager', 'approved', 'rejected', 'in_contest', 'out_of_contest'])->default('pending_education_manager');
            $table->enum('contest_status', ['in_contest', 'out_of_contest'])->default('in_contest');

            $table->boolean('education_manager_approved')->nullable();
            $table->text('education_manager_reject_reason')->nullable();
            $table->timestamp('education_manager_reviewed_at')->nullable();

            $table->boolean('olympiad_manager_approved')->nullable();
            $table->text('olympiad_manager_reject_reason')->nullable();
            $table->timestamp('olympiad_manager_reviewed_at')->nullable();

            $table->foreignId('participant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('olympiad_id')->constrained()->cascadeOnDelete();
            $table->foreignId('education_manager_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('olympiad_group_id')
                ->nullable()
                ->constrained('olympiad_groups')
                ->nullOnDelete();
            $table->foreignId('participant_education_school_id')
                ->nullable()
                ->constrained('education_schools')
                ->nullOnDelete();
            $table->foreignId('participant_education_direction_id')
                ->nullable()
                ->constrained('education_directions')
                ->nullOnDelete();

            $table->index('status');
            $table->index('contest_status');
            $table->index(['education_manager_id', 'status']);
            $table->index(['olympiad_id', 'status']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('olympiad_applications');
    }
};
