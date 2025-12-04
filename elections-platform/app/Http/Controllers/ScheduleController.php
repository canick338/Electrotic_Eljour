<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Schedule;
use App\Models\Subject;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function __construct()
    {
        // Все методы — только для вошедших в систему
        $this->middleware(['auth', 'verified']);

        // Методы admin* — только для админа
        $this->middleware('admin')
            ->only(['adminIndex', 'create', 'store']);
    }

    /** Для студентов/пользователей */
    // в App\Http\Controllers\ScheduleController
    public function index(Request $request)
    {
        $query = Schedule::with(['group', 'subject']); // Добавляем загрузку предметов

        if ($groupId = $request->input('group')) {
            $query->where('group_id', $groupId);
        }
        if ($day = $request->input('day')) {
            $query->where('day', $day);
        }
        if ($search = $request->input('search')) {
            $query->whereHas('subject', function($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%');
            });
        }

        $schedules = $query->orderBy('day')
            ->orderBy('time')
            ->paginate(12);

        $groups = Group::orderBy('name')->get();
        $grouped = $schedules->groupBy('day');

        return view('schedule.index', compact('schedules', 'groups', 'grouped'));
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Запись удалена');
    }


    /** Для админов: список с пагинацией */
    public function adminIndex()
    {
        $schedules = Schedule::with(['group', 'subject'])
            ->whereHas('subject') // Исключаем записи без предмета
            ->orderBy('day')
            ->orderBy('time')
            ->paginate(15);

        return view('admin.schedules.index', compact('schedules'));
    }


    // В контроллер
    public function edit(Schedule $schedule)
    {
        $groups   = Group::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->pluck('name', 'id');

        return view('admin.schedules.edit', compact('schedule', 'groups', 'subjects'));
    }


    public function update(Request $request, Schedule $schedule)
    {
        $data = $request->validate([
            'group_id'   => 'required|exists:groups,id',
            'day'        => 'required|string|max:16',
            'time'       => 'required|date_format:H:i',
            'subject_id' => 'required|exists:subjects,id', // Правильное имя поля
        ]);
        $schedule->update($data);
        return redirect()->route('admin.schedules.index')->with('success', 'Изменения сохранены');
    }

    public function create()
    {
        $groups = Group::all();
        $subjects = Subject::pluck('name', 'id'); // Получаем id и name

        return view('admin.schedules.create', compact('groups', 'subjects'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'group_id'   => 'required|exists:groups,id',
            'day'        => 'required|string|max:16',
            'time'       => 'required|date_format:H:i',
            'subject_id' => 'required|exists:subjects,id', // Правильное имя поля
        ]);

        Schedule::create($data);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Расписание добавлено');
    }
}
