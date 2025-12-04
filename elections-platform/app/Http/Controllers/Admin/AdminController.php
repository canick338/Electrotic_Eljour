<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Group;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $users = User::count();                   // быстрое получение числа записей :contentReference[oaicite:2]{index=2}

        $pending = User::where('is_approved', false)->count();

        $totalGroups = Group::count();

        $totalSubjects = Subject::count();

        $groups = Group::withCount('users')->get();

        $chartGroups = Group::withCount('users')->get();

        $topAchievements = Achievement::with('user')
            ->orderBy('points', 'desc')
            ->limit(5)
            ->get();

        $lastSchedule = Schedule::latest()->first();

        return view('admin.dashboard', compact(
            'users',
            'pending',
            'totalGroups',
            'totalSubjects',
            'groups',
            'chartGroups',
            'topAchievements',
            'lastSchedule'
        ));
    }


    public function storeGroup(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:groups'
        ]);

        Group::create($validated);

        return redirect()->back()
            ->with('success', 'Группа успешно создана');
    }
}
