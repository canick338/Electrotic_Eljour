@extends('layouts.app')

@section('content')
    <div class="container py-5">

        <h1 class="text-center mb-5">Моё портфолио</h1>

        <div class="row mb-4">
            <div class="col-md-6 offset-md-3">
                <form method="GET" action="{{ route('profile.edit') }}" class="d-flex">
                    <select name="type" class="form-select me-2">
                        <option value="">Все типы</option>
                        @foreach($types as $id => $typeName)
                            <option value="{{ $typeName }}" @selected(request('type') == $typeName)>
                                {{ $typeName }}
                            </option>
                        @endforeach
                    </select>
                    <button class="btn btn-outline-primary">Фильтровать</button>
                </form>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-4 g-4 mb-5">
            <div class="col">
                <div class="card text-center shadow-sm h-100">
                    <div class="card-body">
                        <i class="fas fa-award fa-2x text-success mb-2"></i>
                        <h6>Всего достижений</h6>
                        <p class="display-6 mb-0">{{ $achievements->count() }}</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center shadow-sm h-100">
                    <div class="card-body">
                        <i class="fas fa-file-download fa-2x text-info mb-2"></i>
                        <h6>Всего файлов</h6>
                        <p class="display-6 mb-0">{{ $achievements->sum('download_count') }}</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center shadow-sm h-100">
                    <div class="card-body">
                        <i class="fas fa-calendar-alt fa-2x text-muted mb-2"></i>
                        <h6>Последнее обновление</h6>
                        <p class="mb-0">{{ optional($achievements->first())->created_at?->format('d.m.Y') ?? '-' }}</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center shadow-sm h-100">
                    <div class="card-body">
                        <i class="fas fa-list fa-2x text-secondary mb-2"></i>
                        <h6>Типов достижений</h6>
                        <p class="display-6 mb-0">{{ $types->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-5">
            @forelse($achievements as $ach)
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        @if($ach->file_path)
                            <img src="{{ asset('storage/'.$ach->file_path) }}"
                                 class="card-img-top object-fit-cover"
                                 style="height:200px;"
                                 alt="{{ $ach->title }}">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $ach->title }}</h5>
                            <p class="card-text text-truncate mb-2">{{ Str::limit($ach->description, 100) }}</p>
                            <div class="mt-auto">
                                <small class="text-muted">
                                    Тип: {{ $ach->achievementType?->type ?? '–' }}
                                </small><br>
                                <small class="text-muted">Дата: {{ $ach->created_at->format('d.m.Y') }}</small>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
                            <a href="{{ asset('storage/'.$ach->file_path) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download me-1"></i>Скачать
                            </a>
                            <span class="badge bg-info">
                                <i class="fas fa-download me-1"></i>{{ $ach->download_count }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col">
                    <p class="text-center text-muted">У вас ещё нет загруженных достижений.</p>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center">
            {{ $achievements->withQueryString()->links() }}
        </div>

        <div class="card shadow-sm mt-5">
            <div class="card-body">
                <h5 class="card-title">Загрузить новое достижение</h5>
                <form action="{{ route('achievements.upload') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="row g-3">
                    @csrf
                    <div class="col-md-4">
                        <input type="text" name="title" class="form-control" placeholder="Название" required>
                    </div>
                    <div class="col-md-4">
                        <select name="achievement_type_id" class="form-select" required>
                            <option value="">Выберите тип</option>
                            @foreach($types as $id => $typeName)
                                <option value="{{ $id }}">{{ $typeName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="file" name="file" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <textarea name="description" class="form-control" rows="2" placeholder="Описание (опционально)"></textarea>
                    </div>
                    <div class="col-12 d-grid">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-upload me-2"></i>Загрузить достижение
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
