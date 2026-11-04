<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'name' => config('app.name').' API',
    'api' => url('/api'),
    'frontend' => config('app.frontend_url'),
]));
