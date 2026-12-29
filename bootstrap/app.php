<?php

use App\Http\Middleware\EnsureFeatureIsUnlocked;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\RedirectToCompanyDomain;
use App\Http\Middleware\SeoRobotsHeader;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\TrackVisit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Connexion vérifiée avant de chercher la fiche demandée : un inconnu ne peut pas deviner celles qui existent.
        $middleware->prependToPriorityList(before: SubstituteBindings::class, prepend: EnsureUserIsAdmin::class);

        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'feature' => EnsureFeatureIsUnlocked::class,
        ]);
        // Derrière le proxy HTTPS de Vercel : URLs en https et liens signés valides.
        $middleware->trustProxies(at: '*');
        // Référencement : noindex hors production (voir config/seo.php).
        $middleware->web(append: [
            RedirectToCompanyDomain::class,
            SetLocale::class,
            SeoRobotsHeader::class,
            TrackVisit::class,
        ]);
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
