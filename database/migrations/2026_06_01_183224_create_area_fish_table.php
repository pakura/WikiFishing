<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('area_fish', function (Blueprint $table) {
            $table->id();

            $table->foreignId('area_id')->constrained('areas')->cascadeOnDelete();
            $table->foreignId('fish_id')->constrained('fish')->cascadeOnDelete();

            $table->enum('abundance', [
                'rare',
                'common',
                'abundant'
            ])->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(['area_id', 'fish_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('area_fish');
    }
};
