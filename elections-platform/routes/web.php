<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\Admin\AchievementTypeController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Базовые маршруты для залогиненных пользователей
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Профиль
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Расписание (студентам)
    Route::get('/schedule', [ScheduleController::class, 'index'])
        ->name('schedule.index');

    // Достижения
    Route::post('/achievements/upload', [ProfileController::class, 'uploadAchievement'])
        ->name('achievements.upload')
        ->middleware('auth');
    Route::get('/achievements/download', [AchievementController::class, 'download'])
        ->name('achievements.download');
    Route::get(
        '/achievements/{achievement}/download',
        [ProfileController::class, 'downloadFile']
    )->name('achievements.downloadFile');
});

// Админка
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Главная админ-панели
        Route::get('/', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // Новый маршрут: создание типа достижения
        Route::post('achievement-types', [AchievementTypeController::class, 'store'])
            ->name('achievement-types.store');

        Route::prefix('achievement-types')
            ->name('achievement-types.')
            ->group(function() {
                Route::get('/', [AchievementTypeController::class, 'index'])
                    ->name('index');
                Route::post('/', [AchievementTypeController::class, 'store'])
                    ->name('store');
                Route::get('{type}/edit', [AchievementTypeController::class, 'edit'])
                    ->name('edit');
                Route::put('{type}', [AchievementTypeController::class, 'update'])
                    ->name('update');
                Route::delete('{type}', [AchievementTypeController::class, 'destroy'])
                    ->name('destroy');
            });



        // Форма оценки конкретного достижения
        Route::get(
            'achievements/{achievement}/evaluate',
            [AchievementController::class, 'evaluate']
        )
            ->name('achievements.evaluate');

        // Обработка отправки формы оценки
        Route::post(
            'achievements/{achievement}/evaluate',
            [AchievementController::class, 'storeEvaluation']
        )
            ->name('achievements.evaluate.store');


        // CRUD расписаний
        Route::resource('schedules', ScheduleController::class)
            ->except(['show'])
            ->names([
                'index'   => 'schedules.index',
                'create'  => 'schedules.create',
                'store'   => 'schedules.store',
                'edit'    => 'schedules.edit',
                'update'  => 'schedules.update',
                'destroy' => 'schedules.destroy',
            ]);

        // CRUD предметов
        Route::get('subjects', [SubjectController::class, 'index'])
            ->name('subjects.index');
        Route::get('subjects/create', [SubjectController::class, 'create'])
            ->name('subjects.create');
        Route::post('subjects', [SubjectController::class, 'store'])
            ->name('subjects.store');

        // Достижения в админке
        Route::get('achievements', [AchievementController::class, 'index'])
            ->name('achievements.index');
        Route::get('achievements/create', [AchievementController::class, 'create'])
            ->name('achievements.create');

        // CRUD оценок
        Route::resource('grades', GradeController::class)
            ->only(['index','create','store','edit','update','destroy'])
            ->names('grades');

        // Экспорт оценок
        Route::get('grades/export/excel', [GradeController::class, 'exportExcel'])
            ->name('grades.export.excel');
        Route::get('grades/export/pdf', [GradeController::class, 'exportPdf'])
            ->name('grades.export.pdf');

        Route::get('achievements/evaluate', [AchievementController::class, 'evaluateIndex'])
            ->name('achievements.evaluate.index');

        // Пользователи и группы
        Route::get('users', [UserController::class, 'index'])
            ->name('users.index');
        Route::post('users/{user}/approve', [UserController::class, 'approve'])
            ->name('users.approve');
        Route::post('users/{user}/update-group', [UserController::class, 'updateGroup'])
            ->name('users.update-group');
        Route::post('groups', [AdminController::class, 'storeGroup'])
            ->name('groups.store');
    });

// Авто-маршруты для аутентификации
require __DIR__.'/auth.php';
