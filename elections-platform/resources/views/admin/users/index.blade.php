@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Управление пользователями</h2>

        <!-- Поиск -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-2">
                    <div class="col-md-4">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Поиск по имени или email"
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">Найти</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Таблица пользователей -->
        <table class="table">
            <thead>
            <tr>
                <th>Имя</th>
                <th>Email</th>
                <th>Группа</th>
                <th>Статус</th>
                <th>Админ</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <form action="{{ route('admin.users.update-group', $user) }}" method="POST" class="d-inline">
                            @csrf
                            <select name="group_id"
                                    class="form-select form-select-sm"
                                    onchange="this.form.submit()">
                                <option value="">Без группы</option>
                                @foreach($groups as $group)
                                    <option value="{{ $group->id }}"
                                        {{ $user->group_id == $group->id ? 'selected' : '' }}>
                                        {{ $group->name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td>{{ $user->is_approved ? 'Подтвержден' : 'Ожидает' }}</td>
                    <td>{{ $user->is_admin ? 'Да' : 'Нет' }}</td>
                    <td>
                        @if(!$user->is_approved)
                            <form action="{{ route('admin.users.approve', $user) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Подтвердить</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <!-- Пагинация -->
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
@endsection
