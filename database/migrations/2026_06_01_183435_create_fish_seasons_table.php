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
        Schema::create('fish_seasons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fish_id')->constrained()->cascadeOnDelete();
            $table->string('date_range');
            $table->string('active_date_range');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fish_seasons');
    }
};
