<?php

use App\Http\Controllers\Web\Auth\LoginController;
use App\Http\Controllers\Web\Olympiad\Management\EducationManagerController;
use App\Http\Controllers\Web\Olympiad\Management\OlympiadApplicationDocumentController;
use App\Http\Controllers\Web\Olympiad\Management\OlympiadManagerController;
use App\Http\Controllers\Web\Olympiad\OlympiadApplicationController;
use App\Http\Controllers\Web\Olympiad\OlympiadController;
use App\Http\Controllers\Web\Olympiad\OlympiadDocumentController;
use App\Http\Controllers\Web\Olympiad\OlympiadNewController;
use App\Http\Controllers\Web\Verify\EmailVerificationNotificationController;
use App\Http\Controllers\Web\Verify\EmailVerificationPromptController;
use App\Http\Controllers\Web\Verify\VerifyEmailController;
use Illuminate\Support\Facades\Route;

// Переход на главную страницу
Route::get('/', function () {
    return redirect()->route('olympiads.index');
})->name('index');

// Вход в систему
Route::controller(LoginController::class)->prefix('/login')->name('login.')->group(function () {
    Route::get('/', 'create')->name('create'); // Страница для входа в систему
    Route::post('/store', 'store')->name('store'); // Маршрут для входа в систему
    Route::delete('/destroy', 'destroy')->name('destroy')->middleware(['is_auth', 'verified']); // Выход из учетной записи пользователя
});

// Олимпиады
Route::controller(OlympiadController::class)->prefix('/olympiads')->name('olympiads.')->group(function () {
    Route::get('/', 'index')->name('index'); // Главная страница
    Route::get('/{olympiad}/show', 'show')->name('show'); // Просмотр информации

    // Заявка на олимпиаду
    Route::middleware(['is_auth', 'is_participant', 'verified'])->controller(OlympiadApplicationController::class)->prefix('/{olympiad}/orders')->name('orders.')->group(function () {
        Route::get('/create', 'create')->name('create'); // Страница регистрации пользователя на олимпиаду
        Route::post('/store', 'store')->name('store'); // Маршрут для регистрации участника на
    });

    // Новости олимпиады
    Route::controller(OlympiadNewController::class)->prefix('/{olympiad}/news/{new}')->name('news.')->group(function () {
        Route::get('/show', 'show')->name('show'); // Просмотр конкретной олимпиады
        Route::post('/store', 'store')->name('store')->middleware(['is_olympiad_manager']);
        Route::patch('/update', 'update')->name('update')->middleware(['is_olympiad_manager']);
        Route::delete('/destroy', 'destroy')->name('destroy')->middleware(['is_olympiad_manager']);
    });
});

// Верификация email пользователя
Route::prefix('/email')->name('verification.')->middleware(['is_auth'])->group(function () {
    Route::get('/verify/{id}/{hash}', VerifyEmailController::class)->middleware(['signed'])->name('verify');
    Route::get('/verify', EmailVerificationPromptController::class)->name('notice');
    Route::post('/verification-notification', EmailVerificationNotificationController::class)->name('send');
});

// Защищенные маршруты
Route::middleware(['is_auth', 'verified'])->group(function () {
    // Заявки конкретного пользователя
    Route::middleware(['is_participant'])->controller(OlympiadDocumentController::class)->prefix('/olympiad-applications')->name('participant.olympiad-applications.')->group(function () {
        Route::get('/', 'show')->name('show'); // Просмотр всех заявок пользователя
        Route::post('/{application}/update', 'update')->name('update'); // Обновление документов для пользователей
        Route::delete('/{application}/{document_id}/destroy', 'destroy')->name('destroy'); // Удаление документа
    });

    // Управление заявками пользователей
    Route::prefix('olympiads/{olympiad}')->name('olympiad.applications.')->group(function () {
        // Управление заявками для руководителя от учебного заведения
        Route::middleware(['is_education_manager'])->controller(EducationManagerController::class)->prefix('/education-manager/participant-applications')->name('education-manager.')->group(function () {
            Route::get('/', 'show')->name('show'); // Просмотр всех заявок пользователей по конкретной олимпиале
            Route::put('/{application}/update', 'update')->name('update'); // Обновление данных конкретной заявки олимпиады
        });
    });

    // Маршруты для ответственного за олимпиаду
    Route::middleware(['is_olympiad_manager'])->group(function () {

        // Управление заявками для ответсвенного за олимпиаду
        Route::controller(OlympiadManagerController::class)->prefix('olympiads/{olympiad}/olympiad-manager/participant-applications')->name('olympiad.applications.olympiad-manager.')->group(function () {
            Route::get('/', 'show')->name('show'); // Просмотр всех заявок пользователей
            Route::patch('/{application}/update', 'update')->name('update');
            Route::patch('/{group}/update', 'updateBulk')->name('updateBulk'); // Принятие или отклонение для всех заявок каждой группы
        });

        // Управление документами
        Route::controller(OlympiadApplicationDocumentController::class)->prefix('/olympiad-application-documents')->name('olympiad-manager.olympiad-application-documents.')->group(function () {
            Route::patch('/{document}', 'update')->name('update'); // Обновление статуса для конкретной заявки
        });
    });

    // Административная панель
    Route::middleware(['is_admin'])->prefix('/admin')->name('admin.')->group(function () {

    });
});
