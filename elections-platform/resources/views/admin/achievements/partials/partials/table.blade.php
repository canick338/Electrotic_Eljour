@extends('layouts.app')

<table class="table table-hover align-middle">
    <thead class="table-light">
    <tr>
        <th>Пользователь</th>
        <th>Тип</th>
        <th>Заголовок</th>
        <th>Описание</th>
        <th>Файл</th>
        <th class="text-center">Баллы</th>
        <th class="text-center">Статус</th>
        @if($mode === 'pending')
            <th class="text-center">Действие</th>
        @endif
    </tr>
    </thead>
    <tbody>
    @forelse($achievements as $a)
        <tr>
            <td>{{ $a->user->name }}</td>
            <td><span class="badge bg-secondary">{{ $a->achievementType->name }}</span></td>
            <td>{{ $a->title }}</td>
            <td>{{ Str::limit($a->description, 80) }}</td>
            <td>
                @if($a->file_path)
                    <a href="{{ Storage::url($a->file_path) }}"
                       class="btn btn-sm btn-outline-primary" target="_blank">
                        <i class="fas fa-file-alt"></i>
                    </a>
                @else
                    —
                @endif
            </td>
            <td class="text-center">{{ $a->points }}</td>
            <td class="text-center">
                @if($mode === 'pending')
                    <span class="badge bg-warning text-dark">Новая</span>
                @else
                    <span class="badge bg-success">Оценено</span>
                @endif
            </td>

            @if($mode === 'pending')
                <td class="text-center">
                    <button class="btn btn-sm btn-success"
                            data-bs-toggle="modal"
                            data-bs-target="#modal-{{ $a->id }}">
                        <i class="fas fa-check"></i>
                    </button>

                    <div class="modal fade" id="modal-{{ $a->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST"
                                  action="{{ route('admin.achievements.evaluate.store', $a) }}"
                                  class="modal-content">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title">Оценка: {{ $a->title }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Баллы</label>
                                        <input type="number" name="score" min="0"
                                               class="form-control"
                                               value="{{ old('score', $a->points) }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Комментарий</label>
                                        <textarea name="comment" class="form-control" rows="3">
                        {{ old('comment') }}
                      </textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button"
                                            class="btn btn-outline-secondary"
                                            data-bs-dismiss="modal">Отмена</button>
                                    <button type="submit" class="btn btn-primary">Сохранить</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </td>
            @endif
        </tr>
    @empty
        <tr>
            <td colspan="{{ $mode==='pending' ? 8 : 7 }}"
                class="text-center py-4 text-muted">
                {{ $mode==='pending'
                   ? 'Нет достижений для оценки'
                   : 'Нет оценённых достижений'
                }}
            </td>
        </tr>
    @endforelse
    </tbody>
</table>
