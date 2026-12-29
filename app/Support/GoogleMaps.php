<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/**
 * Lieux Google Maps : comprend ce qu'on y copie (lien « Partager », adresse de la page,
 * code d'intégration ou simple nom de lieu) et fabrique les adresses affichées sur le site.
 */
class GoogleMaps
{
    private const SHORT_HOSTS = ['maps.app.goo.gl', 'goo.gl'];

    private const NUMBER = '-?\d+(?:\.\d+)?';

    /**
     * Adresses Google d'une entreprise, prêtes à afficher. « street » est nul tant
     * qu'aucun lien Street View n'a été enregistré.
     *
     * @param  'shop'|'garage'  $place
     * @return array{map: ?string, directions: ?string, url: ?string, street: ?string}
     */
    public static function forPlace(string $place): array
    {
        $values = Setting::all_values();
        $target = $values["{$place}_map_query"] ?: trim($values["{$place}_lat"].','.$values["{$place}_lng"], ',');
        $query = rawurlencode($target);

        return [
            'map' => $target === '' ? null : 'https://maps.google.com/maps?q='.$query.'&hl=fr&z=17&output=embed',
            'directions' => $target === '' ? null : 'https://www.google.com/maps/dir/?api=1&destination='.$query,
            'url' => $values["{$place}_maps_url"] ?: null,
            'street' => $values["{$place}_street_url"] ?: null,
        ];
    }

    /**
     * Retrouve un lieu : position précise si le lien la contient, sinon nom à chercher.
     *
     * @return array{lat: ?string, lng: ?string, query: ?string, url: string}|null null si le lien n'est pas exploitable
     */
    public static function findPlace(string $input): ?array
    {
        $input = self::unwrapIframe($input);

        if (! preg_match('#^[a-z][a-z0-9+.-]*:#i', $input) && ! str_contains($input, '://')) {
            return self::place(null, null, $input);
        }

        $link = self::expand($input);

        if ($link === null) {
            return null;
        }

        $number = self::NUMBER;
        $path = rawurldecode((string) parse_url($link, PHP_URL_PATH));
        parse_str((string) parse_url($link, PHP_URL_QUERY), $parameters);
        $search = $parameters['q'] ?? $parameters['query'] ?? $parameters['destination'] ?? null;
        $search = is_string($search) ? trim($search) : '';

        // Repère du lieu lui-même, puis centre d'une carte intégrée.
        if (preg_match("/!3d($number)!4d($number)/", rawurldecode($link), $m)) {
            return self::place($m[1], $m[2], null, $input);
        }

        if (str_starts_with($path, '/maps/embed') && preg_match("/!2d($number)!3d($number)/", (string) ($parameters['pb'] ?? ''), $m)) {
            return self::place($m[2], $m[1], null);
        }

        if (preg_match("/^(?:loc:)?($number),\s*($number)$/", $search, $m)) {
            return self::place($m[1], $m[2], null, $input);
        }

        if ($search !== '') {
            return self::place(null, null, $search, $input);
        }

        if (preg_match('#/maps/(?:place|search)/([^/@]+)#', $path, $m)) {
            return self::place(null, null, trim(str_replace('+', ' ', $m[1])), $input);
        }

        if (preg_match("#/@($number),($number)#", $path, $m)) {
            return self::place($m[1], $m[2], null, $input);
        }

        return null;
    }

    /** Adresse d'intégration d'une vue Street View, ou null si le lien n'en montre pas une. */
    public static function streetViewUrl(string $input): ?string
    {
        $link = self::expand(self::unwrapIframe($input));

        if ($link === null) {
            return null;
        }

        // Code « Intégrer une carte » d'une vue 360°, ou adresse déjà enregistrée.
        if (preg_match('#^https://www\.google\.com/maps/embed\?pb=!4v\S+$#', $link)
            || preg_match('#^https://maps\.google\.com/maps\?layer=c&\S+&output=svembed$#', $link)) {
            return $link;
        }

        $number = self::NUMBER;

        // Lien de la page : …/maps/@4.0485,9.695,3a,75y,326h,90t/…
        if (! preg_match("#/maps/\S*@($number),($number),3a,([^/?]*)#", rawurldecode($link), $m)) {
            return null;
        }

        preg_match("/(?:^|,)($number)h/", $m[3], $heading);
        preg_match("/(?:^|,)($number)t/", $m[3], $tilt);

        // Google note l'horizon 90t ; l'adresse d'intégration attend 0 (négatif = vers le haut).
        return "https://maps.google.com/maps?layer=c&cbll={$m[1]},{$m[2]}"
            .'&cbp=12,'.fmod((float) ($heading[1] ?? 0) + 360, 360).',0,0,'.(90 - (float) ($tilt[1] ?? 90))
            .'&hl=fr&output=svembed';
    }

    /** @return array{lat: ?string, lng: ?string, query: ?string, url: string} */
    private static function place(?string $lat, ?string $lng, ?string $query, ?string $url = null): array
    {
        return [
            'lat' => $lat,
            'lng' => $lng,
            'query' => $query,
            'url' => $url ?? 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($query ?? "$lat,$lng"),
        ];
    }

    private static function unwrapIframe(string $input): string
    {
        return preg_match('/<iframe[^>]*\ssrc=["\']([^"\']+)["\']/i', $input, $m)
            ? html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5)
            : trim($input);
    }

    /**
     * Suit les liens courts « Partager » (maps.app.goo.gl) jusqu'à l'adresse complète.
     * Le serveur n'interroge que les liens courts de Google : toute autre adresse est refusée.
     */
    private static function expand(string $link): ?string
    {
        for ($hop = 0; $hop < 5; $hop++) {
            $host = strtolower((string) parse_url($link, PHP_URL_HOST));

            if (parse_url($link, PHP_URL_SCHEME) !== 'https') {
                return null;
            }

            if ($host === 'consent.google.com') {
                // Depuis l'Europe, Google intercale une page de consentement.
                parse_str((string) parse_url($link, PHP_URL_QUERY), $parameters);
                $link = is_string($parameters['continue'] ?? null) ? $parameters['continue'] : '';

                continue;
            }

            if (! in_array($host, self::SHORT_HOSTS, true)) {
                return preg_match('/^(?:(?:www|maps)\.)?google\.(?:com|fr|cm)$/', $host) ? $link : null;
            }

            try {
                $link = Http::timeout(6)->withoutRedirecting()->get($link)->header('Location');
            } catch (ConnectionException) {
                return null;
            }
        }

        return null;
    }
}
