<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\AchievementType;

class Achievement extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'points',
        'file_path',
        'description',
        'achievement_type_id',
        // 'type' мы не указываем в fillable, он будет проставляться автоматически
    ];

    // Мутатор: когда присваиваем achievement_type_id, сразу же заполняем type
    public function setAchievementTypeIdAttribute($value)
    {
        // запоминаем FK
        $this->attributes['achievement_type_id'] = $value;

        // и вытягиваем name из AchievementType
        if ($value !== null) {
            $type = AchievementType::find($value);
            $this->attributes['type'] = $type ? $type->name : null;
        } else {
            $this->attributes['type'] = null;
        }
    }

    public function achievementType()
    {
        return $this->belongsTo(AchievementType::class, 'achievement_type_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
