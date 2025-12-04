@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="mb-4">Админ панель</h1>

        <!-- Статистика -->
        <div class="row mb-4 g-3">
            <div class="col-md-3">
                <div class="card text-center p-3 bg-primary text-white shadow-sm">
                    <h5>Пользователей</h5>
                    <p class="display-6 mb-0">{{ $users }}</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 bg-warning text-dark shadow-sm">
                    <h5>Ожидают проверки</h5>
                    <p class="display-6 mb-0">{{ $pending }}</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 bg-info text-white shadow-sm">
                    <h5>Всего групп</h5>
                    <p class="display-6 mb-0">{{ $totalGroups }}</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 bg-success text-white shadow-sm">
                    <h5>Предметы</h5>
                    <p class="display-6 mb-0">{{ $totalSubjects }}</p>
                </div>
            </div>
        </div>

        <!-- Основной контент -->
        <div class="card shadow">
            <div class="card-body">
                <!-- Навигация -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title mb-0">Управление системой</h5>
                    <div class="btn-group">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-cogs"></i> Действия
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('admin.subjects.index') }}">
                                        <i class="fas fa-book me-2"></i>Предметы
                                    </a></li>
                                <!-- Добавьте новый пункт здесь -->
                                <li><a class="dropdown-item" href="{{ route('admin.schedules.index') }}">
                                        <i class="fa-sharp fa-solid fa-sliders me-1"></i>Управление расписанием
                                    </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('admin.grades.index') }}">
                                        <i class="fas fa-file-excel me-2"></i>Управление оценками
                                    </a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.achievement-types.index') }}">
                                        <i class="fas fa-file-excel me-2"></i>Управление типами достижений
                                    </a></li>
                                <li>
                                <li><a class="dropdown-item" href="{{ route('admin.achievements.evaluate.index') }}">
                                        <i class="fas fa-check me-2"></i>Оценка достижений
                                    </a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Добавьте форму выбора группы -->
                <div class="mb-4">
                    <form action="{{ route('admin.grades.export.excel') }}" method="GET">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-4">
                                <select name="group" class="form-select" required>
                                    <option value="">Выберите группу для выгрузки оценок</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-file-excel me-2"></i>Экспорт в Excel
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="row g-4">
                    <!-- Левая колонка -->
                    <div class="col-lg-4">
                        <!-- Создание группы -->
                        <div class="card border-primary shadow-sm">
                            <div class="card-header bg-primary text-white d-flex align-items-center">
                                <i class="fas fa-users me-2"></i>
                                <span>Новая группа</span>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.groups.store') }}" method="POST">
                                    @csrf
                                    <div class="input-group">
                                        <input type="text" name="name" class="form-control" placeholder="Название группы" required>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Создание предмета -->
                        <div class="card border-info shadow-sm mt-4">
                            <div class="card-header bg-info text-white d-flex align-items-center">
                                <i class="fas fa-book me-2"></i>
                                <span>Новый предмет</span>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.subjects.store') }}" method="POST">
                                    @csrf
                                    <div class="input-group">
                                        <input type="text" name="name" class="form-control" placeholder="Название предмета" required>
                                        <button type="submit" class="btn btn-info text-white">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Создание типа достижения -->
                        <div class="card border-success shadow-sm mt-4">
                            <div class="card-header bg-success text-white d-flex align-items-center">
                                <i class="fas fa-award me-2"></i>
                                <span>Новый тип достижения</span>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.achievement-types.store') }}" method="POST">
                                    @csrf
                                    <div class="input-group">
                                        <input type="text"
                                               name="type"
                                               class="form-control @error('type') is-invalid @enderror"
                                               placeholder="Название типа"
                                               value="{{ old('type') }}"
                                               required>
                                        <button type="submit" class="btn btn-success text-white">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                    @error('type')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </form>
                            </div>
                        </div>
                    </div>




                    <!-- Центральная колонка -->
                    <div class="col-lg-4">
                        <!-- Список групп -->
                        <div class="card shadow-sm">
                            <div class="card-header d-flex align-items-center">
                                <i class="fas fa-list me-2"></i>
                                <span>Группы</span>
                                <span class="badge bg-primary ms-auto">{{ $groups->count() }}</span>
                            </div>
                            <div class="card-body p-0">
                                <div class="list-group list-group-flush">
                                    @foreach($groups as $group)
                                        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                            {{ $group->name }}
                                            <span class="badge bg-primary rounded-pill">{{ $group->users_count }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Быстрый доступ -->
                        <div class="card shadow-sm mt-4">
                            <div class="card-header d-flex align-items-center">
                                <i class="fas fa-bolt me-2"></i>
                                <span>Быстрые действия</span>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('admin.grades.create') }}"
                                       class="btn btn-outline-primary btn-sm text-start">
                                        <i class="fas fa-plus me-2"></i>Добавить оценку
                                    </a>
                                    <a href="{{ route('admin.users.index') }}"
                                       class="btn btn-outline-info btn-sm text-start">
                                        <i class="fas fa-user-check me-2"></i>Проверить пользователей
                                    </a>
                                    <a href="{{ route('admin.schedules.create') }}"
                                       class="btn btn-outline-primary btn-sm text-start">
                                        <i class="fas fa-calendar-plus me-2"></i>Добавить расписание
                                    </a>
                                    <a href="{{ route('admin.schedules.index') }}"
                                       class="btn btn-outline-secondary btn-sm text-start">
                                        <i class="fas fa-eye me-2"></i>Просмотреть расписания
                                    </a>
                                    @if(!empty($lastSchedule))
                                        <a href="{{ route('admin.schedules.edit', $lastSchedule->id) }}"
                                           class="btn btn-outline-warning btn-sm text-start">
                                            <i class="fas fa-edit me-2"></i>Редактировать последнее расписание
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Правая колонка -->
                    <div class="col-lg-4">
                        <!-- Топ достижений -->
                        <div class="card shadow-sm h-100">
                            <div class="card-header d-flex align-items-center">
                                <i class="fas fa-trophy me-2"></i>
                                <span>Топ достижений</span>
                            </div>
                            <div class="card-body">
                                <div class="list-group">
                                    @foreach($topAchievements as $achievement)
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">{{ $achievement->user->name }}</h6>
                                                <small class="text-muted">{{ $achievement->type }}</small>
                                            </div>
                                            <span class="badge bg-success">{{ $achievement->points }} баллов</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div> <!-- end правая колонка -->
                </div> <!-- end row -->
            </div> <!-- end card-body -->
        </div> <!-- end card -->
    </div> <!-- end container -->
@endsection
