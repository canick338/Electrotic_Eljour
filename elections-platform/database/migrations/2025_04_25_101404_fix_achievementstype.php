<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Правильный SQL: берём at.type, а не at.name
        DB::statement("
            UPDATE achievements a
            JOIN achievement_types at ON a.achievement_type_id = at.id
            SET a.type = at.type
            WHERE (a.type IS NULL OR a.type = '')
        ");
    }

    public function down(): void
    {
        DB::statement("UPDATE achievements SET type = NULL");
    }
};
