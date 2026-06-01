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
        Schema::create('fish', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('scientific_name')->nullable();
            $table->string('georgian_name')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('max_weight_kg', 8, 2)->nullable();
            $table->decimal('max_length_cm', 8, 2)->nullable();
            $table->integer('lifespan_years')->nullable();
            $table->enum('water_type', [
                'fresh',
                'brackish',
                'salt',
                'multi'
            ])->nullable();
            $table->string('family')->nullable();      // Salmonidae
            $table->string('genus')->nullable();       // Salmo
            $table->enum('iucn_status', [
                'EX',
                'EW',
                'CR',
                'EN',
                'VU',
                'NT',
                'LC',
                'DD',
                'NE',
            ])->nullable();
            $table->text('spawning_period')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fish');
    }
};
