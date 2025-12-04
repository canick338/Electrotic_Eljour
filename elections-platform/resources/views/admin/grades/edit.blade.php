@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">
                    {{ isset($grade->id) ? 'Редактирование оценки' : 'Добавление оценки' }}
                </h4>

                <form action="{{ isset($grade->id) ? route('admin.grades.update', $grade) : route('admin.grades.store') }}" method="POST">
                    @csrf
                    @if(isset($grade->id))
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Ученик</label>
                        <select name="user_id" class="form-select" required>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ old('user_id', $grade->user_id ?? '') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} (Группа: {{ $user->group->name ?? 'не указана' }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Предмет</label>
                        <input type="text"
                               name="subject"
                               class="form-control @error('subject') is-invalid @enderror"
                               value="{{ old('subject', $grade->subject ?? '') }}"
                               required>
                        @error('subject')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Статус</label>
                        <select name="value" class="form-select @error('value') is-invalid @enderror" required>
                            @foreach([2, 3, 4, 5, 'absence'] as $value)
                                @php
                                    $displayValue = $value === 'absence' ? 'Не присутствовал' : $value;
                                    $selected = (string) old('value', $grade->value ?? '') === (string) $value;
                                @endphp
                                <option value="{{ $value }}" {{ $selected ? 'selected' : '' }}>
                                    {{ $displayValue }}
                                </option>
                            @endforeach
                        </select>
                        @error('value')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <button type="submit" class="btn btn-primary">
                            {{ isset($grade->id) ? 'Обновить' : 'Создать' }}
                        </button>
                        <a href="{{ route('admin.grades.index') }}" class="btn btn-link">Отмена</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
