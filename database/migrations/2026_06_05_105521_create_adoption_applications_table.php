<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adoption_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('animal_id')->constrained()->cascadeOnDelete();

            // Step 1: Personal Info
            $table->string('applicant_name');
            $table->string('applicant_email');
            $table->string('applicant_phone', 20);
            $table->text('applicant_address');
            $table->string('applicant_city')->nullable();
            $table->string('applicant_province')->nullable();

            // Step 2: Home Info
            $table->enum('home_type', ['house', 'apartment', 'boarding', 'other']);
            $table->boolean('has_yard')->default(false);
            $table->boolean('has_other_pets')->default(false);
            $table->text('other_pets_description')->nullable();
            $table->boolean('pet_friendly_environment')->default(false);
            $table->text('environment_description')->nullable();

            // Step 3: Commitment
            $table->text('adoption_reason');
            $table->boolean('agreed_to_terms')->default(false);
            $table->boolean('agreed_to_followup')->default(false);

            // Status
            $table->enum('status', ['pending', 'reviewing', 'approved', 'rejected', 'cancelled'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['animal_id', 'status']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adoption_applications');
    }
};
