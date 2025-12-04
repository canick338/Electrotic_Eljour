<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/2025_04_25_094625_create_achievement_types_table.php
    public function up()
    {
        Schema::create('achievement_types', function (Blueprint $table) {
            $table->id();
            $table->string('type')->unique(); // Измените name на type
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('achievement_types');
    }
};
