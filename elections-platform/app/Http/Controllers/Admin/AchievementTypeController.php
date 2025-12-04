<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AchievementType;

class AchievementTypeController extends Controller
{
    public function index(Request $request)
    {
        $types = AchievementType::orderBy('id', 'desc')
            ->paginate(15);

        return view('admin.achievement_types.index', compact('types'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type'        => 'required|string|unique:achievement_types,type',
            'description' => 'nullable|string',
        ]);

        AchievementType::create($data);

        return redirect()
            ->route('admin.achievement-types.index')
            ->with('success', 'Новый тип достижения добавлен');
    }

    public function edit(AchievementType $type)
    {
        return view('admin.achievement_types.edit', compact('type'));
    }

    public function update(Request $request, AchievementType $type)
    {
        $data = $request->validate([
            'type'        => 'required|string|unique:achievement_types,type,' . $type->id,
            'description' => 'nullable|string',
        ]);

        $type->update($data);

        return redirect()
            ->route('admin.achievement-types.index')
            ->with('success', 'Тип достижения обновлён');
    }

    public function destroy(AchievementType $type)
    {
        $type->delete();

        return redirect()
            ->route('admin.achievement-types.index')
            ->with('success', 'Тип достижения удалён');
    }
}
