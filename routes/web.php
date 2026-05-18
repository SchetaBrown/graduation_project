<?php

use App\Http\Controllers\Web\Auth\LoginController;
use App\Http\Controllers\Web\Olympiad\Management\EducationManagerController;
use App\Http\Controllers\Web\Olympiad\Management\OlympiadManagerController;
use App\Http\Controllers\Web\Olympiad\OlympiadApplicationController;
use App\Http\Controllers\Web\Olympiad\OlympiadController;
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
    Route::middleware(['is_participant'])->controller(OlympiadApplicationController::class)->prefix('/olympiad-applications')->name('participant.olympiad-applications.')->group(function () {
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

        // Управление заявками для ответсвенного за олимпиаду
        Route::middleware(['is_olympiad_manager'])->controller(OlympiadManagerController::class)->prefix('/olympiad-manager/participant-applications')->name('olympiad-manager.')->group(function () {
            Route::get('/', 'show')->name('show'); // Просмотр всех заявок пользователей
            Route::put('/{application}/update', 'update')->name('update'); // Обновление данных о конкретной заявке
        });
    });

    // Административная панель
    Route::middleware(['is_admin'])->prefix('/admin')->name('admin.')->group(function () {

    });
});
