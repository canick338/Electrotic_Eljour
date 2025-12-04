@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <h1 class="mb-4">Расписание</h1>

        {{-- Фильтры --}}
        <form method="GET" action="{{ route('schedule.index') }}" class="row g-3 mb-4">
            <div class="col-md-4">
                <select name="group" class="form-select">
                    <option value="">Все группы</option>
                    @foreach($groups as $group)
                        <option value="{{ $group->id }}" {{ request('group') == $group->id ? 'selected' : '' }}>
                            {{ $group->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="day" class="form-select">
                    <option value="">Все дни</option>
                    @foreach(['Понедельник','Вторник','Среда','Четверг','Пятница','Суббота','Воскресенье'] as $weekday)
                        <option value="{{ $weekday }}" {{ request('day') == $weekday ? 'selected' : '' }}>
                            {{ $weekday }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control me-2" placeholder="Поиск по предмету">
                <button type="submit" class="btn btn-primary">Применить</button>
            </div>
        </form>

        @if($schedules->isEmpty())
            <div class="alert alert-info">Расписание еще не добавлено.</div>
        @else
            <div class="accordion" id="scheduleAccordion">
                @foreach($grouped as $day => $items)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading-{{ $day }}">
                            <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $day }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="collapse-{{ $day }}">
                                {{ $day }}
                            </button>
                        </h2>
                        <div id="collapse-{{ $day }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" aria-labelledby="heading-{{ $day }}" data-bs-parent="#scheduleAccordion">
                            <div class="accordion-body">
                                <div class="row g-3">
                                    @foreach($items as $item)
                                        <div class="col-md-6">
                                            <div class="card shadow-sm h-100">
                                                <div class="card-body d-flex align-items-center">
                                                    <span class="badge bg-primary fs-6 me-3" style="min-width: 60px; text-align: center;">
                                                        {{ \Carbon\Carbon::parse($item->time)->format('H:i') }}
                                                    </span>
                                                    <div>
                                                        <h5 class="card-title mb-1">
                                                            {{ $item->subject?->name ?? 'Не указан' }}
                                                            @unless($item->subject)
                                                                <small class="text-danger">(требуется исправление)</small>
                                                            @endunless
                                                        </h5>
                                                        <p class="card-text mb-0">
                                                            <small class="text-muted">Группа: {{ $item->group->name }}</small>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $schedules->appends(request()->query())->onEachSide(1)->links() }}
            </div>
        @endif
    </div>
@endsection
