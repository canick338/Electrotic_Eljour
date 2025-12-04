<?php

namespace App\Http\Controllers\Admin;

use App\Exports\GradesExport;
use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class GradeController extends Controller
{
    public function index()
    {
        $grades = Grade::with(['user', 'user.group'])
            ->when(request('group'), function($query) {
                $query->whereHas('user', function($q) {
                    $q->where('group_id', request('group'));
                });
            })
            ->paginate(10);

        $groups = Group::all();

        return view('admin.grades.index', compact('grades', 'groups'));
    }

    public function create()
    {
        $users = User::with('group')->get();
        $grade = new Grade(); // Создаем пустой объект оценки
        return view('admin.grades.edit', compact('users', 'grade'));
    }

    public function exportExcel(Request $request)
    {
        $group_id = $request->get('group');

        return Excel::download(new GradesExport($group_id),
            'grades_' . now()->format('Ymd_His') . '.xlsx'
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'value' => 'required|in:2,3,4,5,absence'
        ]);

        Grade::create($data);
        return redirect()->route('admin.grades.index');
    }

    public function edit(Grade $grade)
    {
        $users = User::with('group')->get();
        return view('admin.grades.edit', compact('grade', 'users'));
    }

    public function update(Request $request, Grade $grade)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'value' => 'required|in:2,3,4,5,absence'
        ]);

        $grade->update($data);
        return redirect()->route('admin.grades.index');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('admin.grades.index');
    }
}
