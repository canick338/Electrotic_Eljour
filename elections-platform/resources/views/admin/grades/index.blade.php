@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Управление оценками</h2>
            <a href="{{ route('admin.grades.create') }}" class="btn btn-primary">
                Добавить оценку
            </a>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Список оценок</h5>
                <form method="GET" class="d-flex gap-2">
                    <select name="group" class="form-select" onchange="this.form.submit()">
                        <option value="">Все группы</option>
                        @foreach($groups as $group)
                            <option value="{{ $group->id }}" {{ request('group') == $group->id ? 'selected' : '' }}>
                                {{ $group->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                    <tr>
                        <th>Ученик</th>
                        <th>Группа</th>
                        <th>Предмет</th>
                        <th>Оценка</th>
                        <th>Дата</th>
                        <th>Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($grades as $grade)
                        <tr>
                            <td>{{ $grade->user->name }}</td>
                            <td>
                                {{ optional($grade->user->group)->name
                                   ?? 'Группа не указана'
                                }}
                            </td>

                            <td>{{ $grade->subject }}</td>
                            <td>{{ $grade->value === 'absence' ? 'Пропуск' : $grade->value }}</td>
                            <td>{{ $grade->created_at->format('d.m.Y') }}</td>
                            <td>
                                <a href="{{ route('admin.grades.edit', $grade) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.grades.destroy', $grade) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                {{ $grades->links() }}
            </div>
        </div>
    </div>
@endsection
