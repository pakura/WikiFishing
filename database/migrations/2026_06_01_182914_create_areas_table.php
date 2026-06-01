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
        Schema::create('areas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('region_id')->nullable();
            $table->unsignedBigInteger('district_id')->nullable();
            $table->string('name');
            $table->enum('type', [
                'river',
                'lake',
                'reservoir',
                'pond',
                'canal',
                'sea'
            ]);
            $table->text('description')->nullable();
            $table->integer('elevation')->nullable();
            $table->string('liter')->nullable();
            $table->string('depth')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_private')->default(false);
            $table->boolean('is_free')->default(true);
            $table->enum('fishing_access', [
                'allowed',
                'restricted',
                'prohibited'
            ])->default('allowed');
            $table->decimal('area_km2', 12, 2)->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->longText('polygon')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('areas');
    }
};
