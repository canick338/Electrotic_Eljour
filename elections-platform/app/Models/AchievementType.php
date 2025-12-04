<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/AchievementType.php
class AchievementType extends Model
{
    protected $fillable = ['type', 'description'];

    public function achievements()
    {
        return $this->hasMany(Achievement::class);
    }
}
