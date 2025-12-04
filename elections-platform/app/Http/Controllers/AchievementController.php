<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Achievement;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AchievementController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'points' => 'required|integer|min:0',
            'file'   => 'nullable|file|mimes:pdf,jpg,png',
        ]);

        $path = $request->file('file')?->store('achievements', 'public');

        Achievement::create([
            'user_id'   => Auth::id(),
            'title'     => $request->title,
            'points'    => $request->points,
            'file_path' => $path,
        ]);

        return back();
    }

    public function evaluateIndex()
    {
        $all = Achievement::with('user', 'achievementType')
            ->orderByDesc('created_at')->get();

        $pending   = $all->filter(fn($a) => is_null($a->evaluated_at));
        $evaluated = $all->filter(fn($a) => !is_null($a->evaluated_at));

        return view('admin.achievements.evaluate', compact('pending','evaluated'));
    }


    public function storeEvaluation(Request $request, Achievement $achievement)
    {
        $data = $request->validate([
            'score' => 'required|integer|min:0',
        ]);

        $achievement->points = $data['score'];
        $achievement->evaluated_at = now();
        $achievement->save();

        return redirect()->route('admin.achievements.evaluate.index')
            ->with('success', 'Достижение оценено');
    }



    public function download(): StreamedResponse
    {
        $achievements = Achievement::where('user_id', Auth::id())->get();
        $csv = implode("\n", $achievements->map(fn($a) => "{$a->title},{$a->points},{$a->file_path}")->toArray());
        $filename = 'achievements_'.date('Ymd').'.csv';

        return response()->streamDownload(
            fn() => print($csv),
            $filename,
            ['Content-Type' => 'text/csv']
        );
    }
}
