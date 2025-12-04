<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('achievements', function (Blueprint $table) {
            // Добавляем целочисленный столбец download_count, unsigned, по умолчанию 0
            $table->unsignedInteger('download_count')
                ->default(0)
                ->after('file_path');
        });
    }

    public function down()
    {
        Schema::table('achievements', function (Blueprint $table) {
            $table->dropColumn('download_count');
        });
    }
};
