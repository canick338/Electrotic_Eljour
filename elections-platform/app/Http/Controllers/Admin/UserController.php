<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('group')
            ->when(request('search'), function($query) {
                $query->where('name', 'like', '%'.request('search').'%')
                    ->orWhere('email', 'like', '%'.request('search').'%');
            })
            ->paginate(10);

        $groups = Group::all();
        return view('admin.users.index', compact('users', 'groups'));
    }

    public function approve(User $user)
    {
        $user->update(['is_approved' => true]);
        return back()->with('success', 'Пользователь подтвержден!');
    }

    public function updateGroup(Request $request, User $user)
    {
        $request->validate([
            'group_id' => 'nullable|exists:groups,id'
        ]);

        $user->update(['group_id' => $request->group_id]);

        return back()->with('success', 'Группа пользователя обновлена');
    }
}
