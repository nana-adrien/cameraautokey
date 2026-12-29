<?php

namespace App\Support;

/** Lecture de ce qu'on copie depuis Google Maps (code d'intégration ou lien). */
class GoogleMaps
{
    /** Seules les adresses d'intégration de Google peuvent être affichées dans une iframe du site. */
    public const EMBED_PATTERN = '#^https://(www\.google\.com/maps/embed|maps\.google\.com/maps)\?\S+$#';

    /** Accepte le code <iframe …> complet ou directement son adresse. */
    public static function embedUrl(?string $input): ?string
    {
        $input = trim((string) $input);

        if (preg_match('/<iframe[^>]*\ssrc=["\']([^"\']+)["\']/i', $input, $matches)) {
            $input = html_entity_decode($matches[1], ENT_QUOTES | ENT_HTML5);
        }

        return $input === '' ? null : $input;
    }

    /**
     * Position et orientation contenues dans un lien Street View copié depuis la barre
     * d'adresse : …/maps/@4.0485,9.695,3a,75y,326h,90t/…
     *
     * @return array{lat: string, lng: string, heading: string, pitch: string}|null
     */
    public static function panorama(?string $url): ?array
    {
        if (! preg_match('#^https://www\.google\.[a-z.]+/maps/\S*@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?),3a,([^/?]*)#', (string) $url, $matches)) {
            return null;
        }

        preg_match('/(?:^|,)(-?\d+(?:\.\d+)?)h/', $matches[3], $heading);
        preg_match('/(?:^|,)(\d+(?:\.\d+)?)t/', $matches[3], $tilt);

        return [
            'lat' => $matches[1],
            'lng' => $matches[2],
            'heading' => (string) fmod((float) ($heading[1] ?? 0) + 360, 360),
            // Google note l'horizon 90t ; ici 0 = horizon, négatif = vers le haut.
            'pitch' => (string) (90 - (float) ($tilt[1] ?? 90)),
        ];
    }
}
