<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public const THEMES = ['light', 'dark'];

    public function __invoke(Request $request): RedirectResponse
    {
        $next = $request->cookie('theme') === 'dark' ? 'light' : 'dark';

        return redirect()->back()->withCookie(cookie()->forever('theme', $next));
    }
}
