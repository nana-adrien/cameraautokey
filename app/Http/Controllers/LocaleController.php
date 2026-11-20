<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        abort_unless(in_array($locale, config('localization.supported'), true), 404);

        $request->session()->put('locale', $locale);
        app()->setLocale($locale);

        return redirect()
            ->back(fallback: route('home'))
            ->withCookie(cookie()->forever('locale', $locale));
    }
}
