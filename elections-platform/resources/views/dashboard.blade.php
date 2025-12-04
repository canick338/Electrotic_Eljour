@extends('layouts.app')

@section('content')
    <div class="container py-4">

        {{-- 1. Фильтр по дате оценок --}}
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form method="GET" action="{{ route('dashboard') }}" class="row gx-3 gy-2 align-items-end">
                    <div class="col-sm-3">
                        <label for="date_from" class="form-label">Оценки с</label>
                        <input type="date" name="date_from" id="date_from"
                               value="{{ request('date_from') }}"
                               class="form-control">
                    </div>
                    <div class="col-sm-3">
                        <label for="date_to" class="form-label">По</label>
                        <input type="date" name="date_to" id="date_to"
                               value="{{ request('date_to') }}"
                               class="form-control">
                    </div>
                    <div class="col-sm-3 d-grid">
                        <button type="submit" class="btn btn-primary">Применить</button>
                    </div>
                    <div class="col-sm-3 d-grid">
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Сбросить фильтр</a>
                    </div>
                </form>
            </div>
        </div>

        {{-- 2. Статистика --}}
        <div class="row row-cols-1 row-cols-md-4 g-4 mb-5">
            <div class="col">
                <div class="card text-center h-100 shadow-sm">
                    <div class="card-body py-4">
                        <i class="fas fa-graduation-cap fa-2x mb-2 text-primary"></i>
                        <h6 class="card-title">Оценки</h6>
                        <p class="display-6 mb-0">{{ $grades->count() }}</p>
                        <small class="text-muted">Всего</small>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center h-100 shadow-sm">
                    <div class="card-body py-4">
                        <i class="fas fa-user-times fa-2x mb-2 text-warning"></i>
                        <h6 class="card-title">Пропуски</h6>
                        <p class="display-6 mb-0">
                            {{ $grades->filter(fn($g) => $g->value === 'absence')->count() }}
                        </p>
                        <small class="text-muted">Всего</small>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center h-100 shadow-sm">
                    <div class="card-body py-4">
                        <i class="fas fa-trophy fa-2x mb-2 text-success"></i>
                        <h6 class="card-title">Достижения</h6>
                        <p class="display-6 mb-0">{{ $achievements->count() }}</p>
                        <small class="text-muted">Всего</small>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center h-100 shadow-sm">
                    <div class="card-body py-4">
                        <i class="fas fa-star fa-2x mb-2 text-info"></i>
                        <h6 class="card-title">Баллы</h6>
                        <p class="display-6 mb-0">{{ $achievements->sum('points') }}</p>
                        <small class="text-muted">Общий</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row gy-4">
            {{-- 3. Секция: Оценки --}}
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white border-0 d-flex align-items-center">
                        <i class="fas fa-list-ol me-2 text-primary"></i>
                        <h5 class="mb-0">Мои оценки</h5>
                    </div>
                    <div class="card-body">
                        @if($grades->isEmpty())
                            <p class="text-center text-muted mb-0">Нет оценок за выбранный период.</p>
                        @else
                            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                                @foreach($grades as $grade)
                                    <div class="col">
                                        <div class="card h-100 border-0 shadow-sm">
                                            <div class="card-body text-center">
                                                <h6 class="card-subtitle mb-2 text-muted">{{ $grade->created_at->format('d.m.Y') }}</h6>
                                                {{-- Вывод пропуска или оценки --}}
                                                @if($grade->value === 'absence')
                                                    <h4 class="display-6 text-warning">Пропуск</h4>
                                                    <p class="mb-1 text-warning">{{ __('Пропуск занятий') }}</p>
                                                @else
                                                    <h4 class="display-6">{{ $grade->value }}</h4>
                                                    <p class="mb-1">{{ $grade->subject }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 4. Секция: Пропуски --}}
            <div class="col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 d-flex align-items-center">
                            <i class="fas fa-calendar-times me-2 text-warning"></i>Пропуски занятий
                        </h5>
                        @php
                            $missed = $grades->filter(fn($g) => $g->value === 'absence');
                        @endphp
                        <span class="badge bg-warning text-dark">{{ $missed->count() }}</span>
                    </div>
                    <div class="card-body">
                        @if($missed->isEmpty())
                            <div class="text-center text-muted py-5">Нет пропусков</div>
                        @else
                            <div class="row row-cols-1 g-3 p-3 text-center">
                                @foreach($missed as $grade)
                                    <div class="col">
                                        <div class="p-3 border rounded shadow-sm">
                                            <div class="fw-semibold mb-1">{{ $grade->created_at->format('d.m.Y') }}</div>
                                            <div class="text-warning fw-bold">Пропуск занятий</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 5. Секция: Достижения --}}
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0"><i class="fas fa-award me-2 text-success"></i>Мои достижения</h5>
                    </div>
                    <div class="card-body">
                        @forelse($achievements as $ach)
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div>
                                    <strong>{{ $ach->title }}</strong><br>
                                    <small class="text-muted">{{ $ach->created_at->format('d.m.Y') }}</small>
                                </div>
                                <span class="badge bg-success">{{ $ach->points }} баллов</span>
                                @if($ach->file_path)
                                    <a href="{{ route('achievements.downloadFile', $ach) }}" class="btn btn-sm btn-outline-secondary ms-3">
                                        <i class="fas fa-download"></i>
                                    </a>
                                @endif
                            </div>
                        @empty
                            <p class="text-center text-muted mb-0">Достижений нет</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- 6. Секция: Рейтинг группы --}}
            <div class="col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0"><i class="fas fa-users me-2 text-info"></i>Рейтинг группы</h5>
                    </div>
                    <div class="card-body p-0">
                        <ol class="list-group list-group-numbered">
                            @forelse($groupRanking as $rank)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Пользователь #{{ $rank->user_id }}
                                    <span class="badge bg-info">{{ $rank->total_points }}</span>
                                </li>
                            @empty
                                <li class="list-group-item text-center text-muted">Нет данных</li>
                            @endforelse
                        </ol>
                    </div>
                </div>
            </div>

        </div>

        {{-- 7. Кнопка перехода в портфолио --}}
        <div class="text-center mt-5">
            <a href="{{ route('profile.edit') }}" class="btn btn-lg btn-outline-primary px-5">
                <i class="fas fa-user-circle me-2"></i>Моё портфолио
            </a>
        </div>

    </div>
@endsection
