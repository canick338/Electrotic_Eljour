@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Редактирование расписания #{{ $schedule->id }}</h1>
            <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>Назад
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.schedules.update', $schedule) }}" method="POST" class="row g-4">
                    @csrf
                    @method('PUT')

                    @include('admin.schedules._form', ['schedule' => $schedule])

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Сохранить
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
