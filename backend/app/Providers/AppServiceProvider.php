<?php

namespace App\Providers;

use App\Http\Controllers\Web\ThemeController;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Paginator::defaultView('pagination.fitzone');

        View::composer('layouts.app', function ($view) {
            $theme = request()->cookie('theme');

            $view->with('theme', in_array($theme, ThemeController::THEMES, true) ? $theme : 'light');
        });
    }
}
