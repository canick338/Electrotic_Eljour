<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/2025_04_25_100219_update_achievements_table.php
    public function up()
    {
        Schema::table('achievements', function (Blueprint $table) {
            $table->foreignId('achievement_type_id')
                ->constrained()
                ->onDelete('cascade');
        });
    }
};
