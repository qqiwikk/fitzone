<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FeedbackController;
use App\Http\Controllers\Api\MaintextController;
use App\Http\Controllers\Api\PhotoController;
use App\Http\Controllers\Api\ProfileController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::get('/', fn () => response()->json([
        'name' => config('app.name').' API',
        'api' => url('/api'),
        'site' => url('/'),
        'frontend' => config('app.frontend_url'),
    ]))->name('index');

    Route::get('/home', [MaintextController::class, 'index'])->name('home');

    Route::controller(PhotoController::class)->prefix('photos')->name('photos.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/categories', 'categories')->name('categories');
        Route::get('/{photo}', 'show')->whereNumber('photo')->name('show');
    });

    Route::get('/feedback/subjects', [FeedbackController::class, 'subjects'])->name('feedback.subjects');
    Route::post('/feedback', [FeedbackController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('feedback.store');

    Route::middleware('throttle:5,1')->name('auth.')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->name('register');
        Route::post('/login', [AuthController::class, 'login'])->name('login');
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

        Route::controller(ProfileController::class)->prefix('me')->name('me.')->group(function () {
            Route::get('/', 'show')->name('show');
            Route::get('/feedback', 'feedback')->name('feedback');
            Route::get('/photos', 'photos')->name('photos');
        });

        Route::post('/photos', [PhotoController::class, 'store'])->name('photos.store');
        Route::delete('/photos/{photo}', [PhotoController::class, 'destroy'])
            ->whereNumber('photo')
            ->name('photos.destroy');

        Route::middleware('admin')->controller(AdminController::class)->prefix('admin')->name('admin.')->group(function () {
            Route::get('/stats', 'stats')->name('stats');
            Route::get('/feedback', 'feedback')->name('feedback.index');
            Route::patch('/feedback/{message}', 'updateFeedback')->whereNumber('message')->name('feedback.update');
            Route::delete('/feedback/{message}', 'destroyFeedback')->whereNumber('message')->name('feedback.destroy');
            Route::get('/photos', 'photos')->name('photos.index');
            Route::delete('/photos/{photo}', 'destroyPhoto')->whereNumber('photo')->name('photos.destroy');
        });
    });

    Route::fallback(fn () => response()->json(['message' => 'Маршрут не найден.'], 404));
});
