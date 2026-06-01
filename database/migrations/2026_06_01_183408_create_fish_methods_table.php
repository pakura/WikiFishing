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
        Schema::create('fish_methods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fish_id')->constrained()->cascadeOnDelete();
            $table->foreignId('method_id')->constrained()->cascadeOnDelete();

            $table->primary([
                'fish_id',
                'method_id'
            ]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fish_methods');
    }
};
