    @extends('layouts.app')

    @section('content')
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Список расписаний</h1>
                <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-calendar-plus me-2"></i>Добавить запись
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Группа</th>
                            <th>День</th>
                            <th>Время</th>
                            <th>Предмет</th>
                            <th class="text-end">Действия</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($schedules as $schedule)
                            <tr>
                                <td>{{ $schedule->id }}</td>
                                <td>{{ $schedule->group->name }}</td>
                                <td>{{ $schedule->day }}</td>
                                <td>{{ \Carbon\Carbon::parse($schedule->time)->format('H:i') }}</td>
                                <td>
                                    {{ $schedule->subject?->name ?? 'Не указан' }}
                                    @unless($schedule->subject)
                                        <small class="text-danger">(требуется исправление)</small>
                                    @endunless
                                </td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        {{-- Редактировать запись --}}
                                        <a href="{{ route('admin.schedules.edit', $schedule) }}"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Редактировать">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        {{-- Удалить запись --}}
                                        <form action="{{ route('admin.schedules.destroy', $schedule) }}"
                                              method="POST"
                                              onsubmit="return confirm('Удалить эту запись?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Удалить">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Расписания не найдены.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    {{ $schedules->links() }}
                </div>
            </div>
        </div>
    @endsection
