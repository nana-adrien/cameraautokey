<?php

namespace App\Support;

use DateTimeZone;
use Throwable;

/** Pays d'un visiteur estimé d'après le fuseau horaire de son appareil (« Africa/Douala » => « CM »). */
class TimezoneCountry
{
    public static function code(string $timezone): ?string
    {
        try {
            $country = (new DateTimeZone($timezone))->getLocation()['country_code'] ?? '';
        } catch (Throwable) {
            return null;
        }

        // Anciens noms encore envoyés par des navigateurs, par exemple « Asia/Calcutta ».
        if (! self::isCountry($country) && class_exists(\IntlTimeZone::class)) {
            $country = (string) \IntlTimeZone::getRegion($timezone);
        }

        return self::isCountry($country) ? $country : null;
    }

    private static function isCountry(string $code): bool
    {
        return preg_match('/^[A-Z]{2}$/', $code) === 1;
    }
}
