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
        Schema::create('olympiad_groups', function (Blueprint $table) {
            $table->id();

            $table->boolean('needs_hotel')->default(false);
            $table->date('check_in')->nullable();
            $table->date('check_out')->nullable();
            $table->enum('status', ['draft', 'confirmed', 'arrived', 'departed', 'cancelled'])->default('confirmed');

            $table->foreignId('olympiad_id')->constrained()->cascadeOnDelete();
            $table->foreignId('education_manager_id')->constrained()->cascadeOnDelete();
            $table->foreignId('consent_document_id')->nullable()->constrained('documents')->nullOnDelete();
            $table->foreignId('application_document_id')->nullable()->constrained('documents')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('olympiad_groups');
    }
};
