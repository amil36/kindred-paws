<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('type', ['dog', 'cat', 'other']);
            $table->string('breed');
            $table->enum('gender', ['male', 'female']);
            $table->enum('age_category', ['puppy', 'young', 'adult', 'senior']);
            $table->decimal('age_years', 4, 1)->nullable();
            $table->string('color')->nullable();
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->text('description')->nullable();
            $table->text('personality')->nullable();
            $table->text('story')->nullable();
            $table->boolean('vaccinated')->default(false);
            $table->boolean('sterilized')->default(false);
            $table->boolean('microchipped')->default(false);
            $table->boolean('child_friendly')->default(false);
            $table->boolean('pet_friendly')->default(false);
            $table->enum('status', ['available', 'pending', 'adopted'])->default('available');
            $table->enum('badge', ['new_arrival', 'urgent', 'none'])->default('none');
            $table->string('location')->nullable();
            $table->string('shelter_name')->nullable();
            $table->string('cover_image')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['type', 'status']);
            $table->index(['age_category', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};
