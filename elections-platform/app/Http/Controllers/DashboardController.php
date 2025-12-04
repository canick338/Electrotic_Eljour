<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Achievement;
use App\Models\Absence;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    // App/Http/Controllers/DashboardController.php
    public function index(Request $request)
    {
        $user = Auth::user();

        // Параметры фильтра
        $from = $request->input('date_from');
        $to   = $request->input('date_to');

        // Базовый запрос оценок
        $gradesQuery = $user->grades()->orderByDesc('date');

        if ($from) {
            $gradesQuery->whereDate('date', '>=', $from);
        }
        if ($to) {
            $gradesQuery->whereDate('date', '<=', $to);
        }

        $grades    = $gradesQuery->get();
        $absences  = $user->absences()->get();
        $achievements = $user->achievements()->get();

        // Рейтинг группы остаётся без изменений
        $groupRanking = Achievement::query()
            ->select('user_id')
            ->selectRaw('SUM(points) as total_points')
            ->groupBy('user_id')
            ->orderByDesc('total_points')
            ->get();

        return view('dashboard', compact(
            'grades', 'absences', 'achievements', 'groupRanking', 'from', 'to'
        ));
    }
}
