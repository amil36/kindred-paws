<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('traits', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('icon')->nullable(); // material symbol name
            $table->timestamps();
        });

        Schema::create('animal_trait', function (Blueprint $table) {
            $table->id();
            $table->foreignId('animal_id')->constrained()->cascadeOnDelete();
            $table->foreignId('trait_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['animal_id', 'trait_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animal_trait');
        Schema::dropIfExists('traits');
    }
};
