<?php

use App\Http\Controllers\Web\Admin\Education\AdminEducationDirectionController;
use App\Http\Controllers\Web\Admin\Education\AdminEducationSchoolController;
use App\Http\Controllers\Web\Admin\Olympiad\AdminOlympiadController;
use App\Http\Controllers\Web\Admin\Olympiad\AdminOlympiadDirectionController;
use App\Http\Controllers\Web\Admin\User\AdminUserController;
use App\Http\Controllers\Web\Auth\LoginController;
use App\Http\Controllers\Web\Auth\RegisterController;
use App\Http\Controllers\Web\Olympiad\Management\EducationManagerController;
use App\Http\Controllers\Web\Olympiad\Management\OlympiadManagerController;
use App\Http\Controllers\Web\Olympiad\OlympiadApplicationController;
use App\Http\Controllers\Web\Olympiad\OlympiadController;
use App\Http\Controllers\Web\Olympiad\OlympiadDocumentController;
use App\Http\Controllers\Web\Olympiad\OlympiadNewController;
use App\Http\Controllers\Web\Olympiad\OlympiadResultController;
use App\Http\Controllers\Web\Profile\ProfileController;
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
    Route::delete('/destroy', 'destroy')->name('destroy')->middleware(['is_auth']); // Выход из учетной записи пользователя
});

// Регистрация в системе
Route::controller(RegisterController::class)->prefix('/register')->name('register.')->group(function () {
    Route::get('/', 'create')->name('create'); // Страница для регистрации нового пользователя
    Route::post('/store-manager', 'storeManager')->name('store-manager'); // Регистрация руководителя
    Route::post('/store-participant', 'storeParticipant')->name('store-participant'); // Регитсрация участника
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
    // Профиль пользователя
    Route::controller(ProfileController::class)->prefix('/profile')->name('profile.')->group(function () {
        Route::get('/', 'index')->name('index'); // Страница для просмотра информации о пользователе
        Route::patch('/update-password', 'updatePassword')->name('update-password'); // Маршрут для обновления пароля
    });

    // Заявки конкретного пользователя
    Route::middleware(['is_participant'])->controller(OlympiadDocumentController::class)->prefix('/olympiad-applications')->name('participant.olympiad-applications.')->group(function () {
        Route::get('/', 'show')->name('show'); // Просмотр всех заявок пользователя
        Route::post('/{application}/update', 'update')->name('update'); // Обновление документов для пользователей
        Route::delete('/{application}/{document_id}/destroy', 'destroy')->name('destroy'); // Удаление документа
    });

    // Результаты олимпиады
    Route::controller(OlympiadResultController::class)->prefix('/olympiads/result/{olympiad}')->name('olympiads.result.')->group(function () {
        Route::get('/', 'index')->name('index'); // Просмотр результатов олимпиады
    });

    // Управление олимпиадой ответсвенным, сопровождающим, контентмейкером и т.д.
    Route::prefix('olympiads/{olympiad}/management')->name('olympiad.')->group(function () {
        // Просмотр общей информации об олимпиаде для сопровождающего, ответсвенного и администратора
        Route::get('/olympiad-manager/participant-applications/general-info', [OlympiadManagerController::class, 'showGeneralInfo'])->name('show-general-info');

        // Управление заявками для руководителя от учебного заведения
        Route::middleware(['is_education_manager'])->controller(EducationManagerController::class)->prefix('/education-manager/participant-applications')->name('applications.education-manager.')->group(function () {
            Route::get('/', 'show')->name('show'); // Просмотр всех заявок пользователей по конкретной олимпиале

            // Защита маршрутов, когда олимпиада открыта
            Route::middleware(['olympiad.open'])->group(function () {
                Route::put('/{application}/update', 'update')->name('update'); // Обновление данных конкретной заявки олимпиады
                Route::patch('/update-bulk', 'updateBulk')->name('update-bulk'); // Обновление выбранных заявок
                Route::patch('/{application}/update-contest-status', 'updateContestStatus')->name('update-contest-status'); // Обновление статуса участия для конкретной заявки
                Route::patch('/update-bulk-contest-status', 'updateBulkContestStatus')->name('update-bulk-contest-status'); // Обновление статуса нескольких заявок об участии в конкурсе
                Route::patch('/{group}/update-hotel', 'updateHotel')->name('update-hotel'); // Обновление данных об общежитии
                Route::patch('/{document}/update-document', 'updateDocument')->name('update-document'); // Обновление данных о документе (загрузка нового со сменой статуса)
            });
        });

        // Маршруты для ответственного за олимпиаду
        Route::middleware(['is_olympiad_manager', 'olympiad.open'])->group(function () {
            // Управление новостями
            Route::controller(OlympiadNewController::class)->prefix('/news')->name('new-management.')->group(function () {
                Route::get('/', 'index')->name('index'); // Просмотр всех олимпиад
                Route::post('/store', 'store')->name('store'); // Сохранение новости
                Route::patch('/{new}/update', 'update')->name('update'); // Обнолвение новости
                Route::delete('/{new}/destroy', 'destroy')->name('destroy'); // Удаление новости
            });

            // Управление заявками для ответсвенного за олимпиаду
            Route::controller(OlympiadManagerController::class)->prefix('/olympiad-manager/participant-applications')->name('olympiad-manager.applications.')->group(function () {
                Route::get('/', 'show')->name('show'); // Просмотр всех заявок пользователей
                Route::patch('/{application}/update', 'update')->name('update'); // Принятие или отклонеие конккретной заявки
                Route::patch('/{documentId}/update-document', 'updateDocument')->name('update-document'); // Обновление статуса документов
                Route::patch('/{group}/update-applications', 'updateBulk')->name('update-bulk'); // Принятие или отклонение для всех заявок каждой группы
                Route::patch('/{document}/update-manager-document', 'updateManagerDocument')->name('update-manager-document'); // Обновление статуса документа руководителя
            });

            // Редактирование результатов олимпиады
            Route::controller(OlympiadResultController::class)->prefix('/results')->name('results.')->group(function () {
                Route::get('/edit', 'edit')->name('edit'); // Страница для редактирования результатов участников
                Route::patch('/update', 'update')->name('update'); // Обновление результатов заявок пользователей на конкретую олимпиаду
            });
        });
    });

    // Административная панель
    Route::middleware(['is_admin'])->prefix('/admin')->name('admin.')->group(function () {
        // Главная
        Route::get('/', function () {
            return redirect()->route('admin.users.index');
        })->name('index');

        // Управление пользователями
        Route::controller(AdminUserController::class)->prefix('/users')->name('users.')->group(function () {
            Route::get('/', 'index')->name('index'); // Просмотр всех пользователей
            Route::get('/create', 'create')->name('create'); // Создание нового пользователя
            Route::post('/store', 'store')->name('store'); // Маршрут для создания нового пользователя
            Route::get('/{user}/edit', 'edit')->name('edit'); // Страница для редактирования данных пользователя
            Route::patch('/{user}/update', 'update')->name('update'); // Обновление данных пользователя
            Route::delete('/{user}/destroy', 'destroy')->name('destroy'); // Удаление нового пользователя
        });

        // Управление олимпиадами
        Route::controller(AdminOlympiadController::class)->prefix('/olympiads')->name('olympiads.')->group(function () {
            Route::get('/', 'index')->name('index'); // Просмотр всех пользователей
            Route::get('/create', 'create')->name('create'); // Создание нового пользователя
            Route::post('/store', 'store')->name('store'); // Маршрут для создания нового пользователя
            Route::get('/{olympiad}/edit', 'edit')->name('edit'); // Страница для редактирования данных пользователя
            Route::patch('/{olympiad}/update', 'update')->name('update'); // Обновление данных пользователя
            Route::delete('/{olympiad}/destroy', 'destroy')->name('destroy'); // Удаление нового пользователя
        });

        // Управление направлениями олимпиад
        Route::controller(AdminOlympiadDirectionController::class)->prefix('/olympiad-directions')->name('olympiad-directions.')->group(function () {
            Route::get('/', 'index')->name('index'); // Просмотр всех пользователей
            Route::post('/store', 'store')->name('store'); // Маршрут для создания нового пользователя
            Route::patch('/{direction}/update', 'update')->name('update'); // Обновление данных пользователя
            Route::delete('/{direction}/destroy', 'destroy')->name('destroy'); // Удаление нового пользователя
        });

        // Управление учебными заведениями
        Route::controller(AdminEducationSchoolController::class)->prefix('/education-schools')->name('education-schools.')->group(function () {
            Route::get('/', 'index')->name('index'); // Просмотр всех пользователей
            Route::get('/create', 'create')->name('create'); // Создание нового пользователя
            Route::post('/store', 'store')->name('store'); // Маршрут для создания нового пользователя
            Route::get('/{school}/edit', 'edit')->name('edit'); // Страница для редактирования данных пользователя
            Route::patch('/{school}/update', 'update')->name('update'); // Обновление данных пользователя
            Route::delete('/{school}/destroy', 'destroy')->name('destroy'); // Удаление нового пользователя
        });

        // Управление учебными направлениями
        Route::controller(AdminEducationDirectionController::class)->prefix('/education-directions')->name('education-directions.')->group(function () {
            Route::get('/', 'index')->name('index'); // Просмотр всех пользователей
            Route::post('/store', 'store')->name('store'); // Маршрут для создания нового пользователя
            Route::patch('/{direction}/update', 'update')->name('update'); // Обновление данных пользователя
            Route::delete('/{direction}/destroy', 'destroy')->name('destroy'); // Удаление нового пользователя
        });
    });
});
