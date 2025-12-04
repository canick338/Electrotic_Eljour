@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Редактировать запись расписания</h1>
            <div class="btn-group">
                <a href="{{ route('admin.schedules.index') }}"
                   class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-2"></i>К расписанию
                </a>
                <a href="{{ route('admin.schedules.index') }}"
                   class="btn btn-outline-info btn-sm">
                    <i class="fas fa-eye me-2"></i>Просмотреть все
                </a>
                <form action="{{ route('admin.schedules.destroy', $schedule) }}"
                      method="POST"
                      onsubmit="return confirm('Вы уверены, что хотите удалить эту запись?')"
                      class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-trash me-2"></i>Удалить
                    </button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.schedules.update', $schedule) }}"
                      method="POST" class="row g-4">
                    @csrf
                    @method('PUT')

                    <div class="col-md-6">
                        <label for="group_id" class="form-label">Группа</label>
                        <select name="group_id" id="group_id"
                                class="form-select @error('group_id') is-invalid @enderror" required>
                            <option value="" disabled>Выберите группу</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}"
                                    {{ old('group_id', $schedule->group_id) == $group->id ? 'selected' : '' }}>
                                    {{ $group->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('group_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="day" class="form-label">День недели</label>
                        <select name="day" id="day"
                                class="form-select @error('day') is-invalid @enderror" required>
                            <option value="" disabled>Выберите день</option>
                            @foreach(['Понедельник','Вторник','Среда','Четверг','Пятница','Суббота','Воскресенье'] as $weekday)
                                <option value="{{ $weekday }}"
                                    {{ old('day', $schedule->day) == $weekday ? 'selected' : '' }}>
                                    {{ $weekday }}
                                </option>
                            @endforeach
                        </select>
                        @error('day')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="time" class="form-label">Время</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-clock"></i></span>
                            <input type="time" name="time" id="time"
                                   class="form-control @error('time') is-invalid @enderror"
                                   value="{{ old('time', $schedule->time) }}" required>
                            @error('time')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="subject_id" class="form-label">Предмет</label>
                        <select name="subject_id" id="subject_id"
                                class="form-select @error('subject_id') is-invalid @enderror" required>
                            <option value="" disabled>Выберите предмет</option>
                            @foreach($subjects as $id => $name)
                                <option value="{{ $id }}"
                                    {{ old('subject_id', $schedule->subject_id) == $id ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                        @error('subject_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-2"></i>Сохранить
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
