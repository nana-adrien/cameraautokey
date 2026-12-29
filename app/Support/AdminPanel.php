<?php

namespace App\Support;

use Illuminate\Http\Request;

/** Adresse de l'administration : /admin sur le site de la boutique, ou son propre sous-domaine (ADMIN_DOMAIN). */
class AdminPanel
{
    public static function domain(): ?string
    {
        $domain = preg_replace('#^https?://|/.*$#', '', strtolower(trim((string) config('app.admin_domain'))));

        return $domain !== '' && ! in_array($domain, [Garage::shopHost(), Garage::domain()], true) ? $domain : null;
    }

    /** Adresse de base tirée de la configuration, jamais de la requête (liens envoyés par e-mail). */
    public static function baseUrl(): string
    {
        $shopUrl = rtrim((string) config('app.url'), '/');

        return self::domain() === null ? $shopUrl : parse_url($shopUrl, PHP_URL_SCHEME).'://'.self::domain();
    }

    public static function concerns(Request $request): bool
    {
        return $request->getHost() === self::domain() || $request->is('admin', 'admin/*');
    }
}
