<?php

namespace App\Http\Middleware;

use App\Support\AdminPanel;
use App\Support\Garage;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Une seule adresse par page : sans « www », en HTTPS si APP_URL l'est, et sur
 * le domaine de l'entreprise concernée (ou de l'administration). Les autres hôtes (local, aperçus) ne sont pas touchés.
 */
class RedirectToCompanyDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $target = preg_replace('/^www\./', '', $host);
        $garage = Garage::domain();
        $admin = AdminPanel::domain();

        if (! $request->isMethodSafe() || ! in_array($target, array_filter([Garage::shopHost(), $garage, $admin]), true)) {
            return $next($request);
        }

        // Contact et recrutement : seules pages communes aux deux entreprises.
        if (($garage !== null || $target === $admin) && $request->routeIs('careers.*', 'contact')) {
            $target = $garage !== null && Garage::concerns($request) ? $garage : Garage::shopHost();
        }

        $forceHttps = str_starts_with((string) config('app.url'), 'https://');

        if ($host === $target && ($request->isSecure() || ! $forceHttps)) {
            return $next($request);
        }

        $port = $forceHttps || in_array($request->getPort(), [80, 443], true) ? '' : ':'.$request->getPort();

        return redirect()->away(
            ($forceHttps ? 'https' : $request->getScheme()).'://'.$target.$port.$request->getRequestUri(),
            301,
        );
    }
}
