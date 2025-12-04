@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4">Оценка достижений</h2>

        <ul class="nav nav-tabs mb-3">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#pending">
                    Ожидают ({{ $pending->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#evaluated">
                    Оценённые ({{ $evaluated->count() }})
                </button>
            </li>
        </ul>

        <div class="tab-content">
            {{-- Ожидают --}}
            <div class="tab-pane fade show active" id="pending">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>Пользователь</th>
                        <th>Тип</th>
                        <th>Заголовок</th>
                        <th>Описание</th>  <!-- добавили здесь -->
                        <th>Файл</th>
                        <th>Баллы</th>
                        <th>Действие</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($pending as $a)
                        <tr>
                            <td>{{ $a->user->name }}</td>
                            <td>{{ $a->achievementType->name }}</td>
                            <td>{{ $a->title }}</td>
                            <td>{{ Str::limit($a->description, 100) }}</td>  <!-- выводим описание -->
                            <td>
                                @if($a->file_path)
                                    <a
                                        href="{{ route('achievements.downloadFile', $a) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        <i class="fas fa-download"></i> Скачать
                                    </a>
                                @endif

                            </td>
                            <td>{{ $a->points }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.achievements.evaluate.store', $a) }}">
                                    @csrf
                                    <input type="number" name="score" min="0"
                                           class="form-control form-control-sm"
                                           value="{{ old('score', $a->points) }}"
                                           style="width:80px; display:inline-block;">
                                    <button class="btn btn-sm btn-success">Оценить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Нет достижений для оценки</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Оценённые --}}
            <div class="tab-pane fade" id="evaluated">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>Пользователь</th>
                        <th>Тип</th>
                        <th>Заголовок</th>
                        <th>Описание</th>  <!-- и здесь -->
                        <th>Файл</th>
                        <th>Баллы</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($evaluated as $a)
                        <tr>
                            <td>{{ $a->user->name }}</td>
                            <td>{{ $a->achievementType->name }}</td>
                            <td>{{ $a->title }}</td>
                            <td>{{ Str::limit($a->description, 100) }}</td>  <!-- вывод описания -->
                            <td>
                                @if($a->file_path)
                                    <a
                                        href="{{ route('achievements.downloadFile', $a) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        <i class="fas fa-download"></i> Скачать
                                    </a>
                                @endif
                            </td>
                            <td>{{ $a->points }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Нет оценённых достижений</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
