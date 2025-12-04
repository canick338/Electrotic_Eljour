<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Achievement;
use App\Models\AchievementType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Writer;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        // Получение достижений с учетом фильтрации и пагинации
        $achievements = $user->achievements()
            ->when($request->type, fn($query, $typeName) =>
            $query->where('type', $typeName)
            )
            ->paginate(10);


        $subjectAverages = $user->grades()
            ->select('subject', DB::raw('AVG(value) as average'))
            ->groupBy('subject')
            ->pluck('average', 'subject');

        // Получение уникальных типов достижений
        $types = AchievementType::pluck('type', 'id');


        return view('profile.edit', [
            'user' => $user,
            'achievements' => $achievements,
            'subjectAverages' => $subjectAverages,
            'types' => $types,
        ]);
    }



    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function uploadAchievement(Request $request)
    {
        $request->validate([
            'title'               => 'required|string|max:255',
            'achievement_type_id' => 'required|exists:achievement_types,id',
            'file'                => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
            'description'         => 'nullable|string',
        ]);

        $path = $request->file('file')
            ->storeAs('achievements', Str::slug($request->title).'_'.time().'.'.$request->file->extension(), 'public');

        // Поле 'type' заполнится автоматически мутатором
        $request->user()->achievements()->create([
            'title'               => $request->title,
            'file_path'           => $path,
            'achievement_type_id' => $request->achievement_type_id,
            'description'         => $request->description,
            'points'              => 0,
        ]);

        return back()->with('success', 'Достижение успешно загружено!');
    }



    // ProfileController.php
    public function downloadFile(Achievement $achievement)
    {
        if (!Storage::disk('public')->exists($achievement->file_path)) {
            return back()->with('error', 'Файл не найден');
        }

        $achievement->increment('download_count');

        return Storage::disk('public')->download(
            $achievement->file_path,
            Str::slug($achievement->title).'.'.pathinfo($achievement->file_path, PATHINFO_EXTENSION)
        );
    }

    public function downloadAchievements()
    {
        $achievements = Auth::user()->achievements;

        $csv = Writer::createFromString('');
        $csv->insertOne(['Название', 'Баллы', 'Дата', 'Файл']);

        foreach ($achievements as $achievement) {
            $csv->insertOne([
                $achievement->title,
                $achievement->points,
                $achievement->created_at->format('d.m.Y'),
                Storage::url($achievement->file_path)
            ]);
        }

        return response((string)$csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="achievements.csv"'
        ]);
    }
}
