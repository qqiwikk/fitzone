<?php

use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\GalleryController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\MembershipController;
use App\Http\Controllers\Web\ThemeController;
use App\Models\Photo;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::view('/about', 'pages.about')->name('about');
Route::view('/schedule', 'pages.schedule')->name('schedule');

Route::get('/prices', [MembershipController::class, 'index'])->name('prices');

Route::middleware('auth')->controller(MembershipController::class)->group(function () {
    Route::get('/prices/{plan}/buy', 'create')->name('memberships.create');
    Route::post('/prices/{plan}/buy', 'store')->name('memberships.store');
    Route::delete('/memberships/{membership}', 'destroy')->whereNumber('membership')->name('memberships.destroy');
});


Route::controller(GalleryController::class)->prefix('gallery')->name('gallery.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{photo}', 'show')->whereNumber('photo')->name('show');

    Route::middleware('auth')->group(function () {
        Route::middleware('can:create,'.Photo::class)->group(function () {
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
        });
        Route::delete('/{photo}', 'destroy')->whereNumber('photo')->name('destroy');
    });
});

Route::get('/contacts', [ContactController::class, 'create'])->name('contacts');
Route::post('/contacts', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contacts.store');

Route::post('/theme', ThemeController::class)->name('theme');

Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register')->middleware('throttle:5,1');
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'admin'])->controller(AdminController::class)->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::patch('/feedback/{message}', 'updateFeedback')->whereNumber('message')->name('feedback.update');
    Route::delete('/feedback/{message}', 'destroyFeedback')->whereNumber('message')->name('feedback.destroy');
    Route::get('/memberships', 'memberships')->name('memberships');
    Route::patch('/memberships/{membership}/pay', 'payMembership')->whereNumber('membership')->name('memberships.pay');
    Route::patch('/memberships/{membership}/cancel', 'cancelMembership')->whereNumber('membership')->name('memberships.cancel');
    Route::get('/photos', 'photos')->name('photos');
    Route::delete('/photos/{photo}', 'destroyPhoto')->whereNumber('photo')->name('photos.destroy');
});
