<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applique la langue du visiteur : session, cookie, puis langue du navigateur.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $this->detect($request);

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }

    private function detect(Request $request): string
    {
        $supported = config('localization.supported');

        foreach ([$request->session()->get('locale'), $request->cookie('locale')] as $candidate) {
            if (is_string($candidate) && in_array($candidate, $supported, true)) {
                return $candidate;
            }
        }

        return $request->getPreferredLanguage($supported) ?? config('localization.default');
    }
}
