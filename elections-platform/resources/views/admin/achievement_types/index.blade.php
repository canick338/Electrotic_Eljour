<!-- resources/views/admin/achievement_types/index.blade.php -->
@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <h1 class="mb-4">Типы достижений</h1>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <strong>Существующие типы</strong>
                    </div>
                    <div class="card-body p-0">
                        <table class="table mb-0">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Название</th>
                                <th>Описание</th>
                                <th>Действия</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($types as $type)
                                <tr>
                                    <td>{{ $type->id }}</td>
                                    <td>{{ $type->type }}</td>
                                    <td>{{ Str::limit($type->description, 50) }}</td>
                                    <td>
                                        <a href="{{ route('admin.achievement-types.edit', $type) }}" class="btn btn-sm btn-primary">Редактировать</a>
                                        <form action="{{ route('admin.achievement-types.destroy', $type) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" onclick="return confirm('Удалить этот тип?')">Удалить</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            @if($types->isEmpty())
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Нет типов достижений</td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">
                        {{ $types->links() }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <strong>Новый тип</strong>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.achievement-types.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="type" class="form-label">Название</label>
                                <input type="text" name="type" id="type"
                                       class="form-control @error('type') is-invalid @enderror"
                                       value="{{ old('type') }}" required>
                                @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Описание (опционально)</label>
                                <textarea name="description" id="description" rows="3"
                                          class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-success">Добавить тип</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
