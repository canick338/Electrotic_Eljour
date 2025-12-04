<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Создаем записи в achievement_types для существующих типов
        $types = DB::table('achievements')
            ->select('type')
            ->distinct()
            ->get();

        foreach ($types as $type) {
            DB::table('achievement_types')->insert([
                'type' => $type->type,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        // Обновляем achievement_type_id в achievements
        $achievementTypes = DB::table('achievement_types')->get();

        foreach ($achievementTypes as $type) {
            DB::table('achievements')
                ->where('type', $type->type)
                ->update(['achievement_type_id' => $type->id]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
