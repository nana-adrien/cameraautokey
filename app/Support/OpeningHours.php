<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Carbon;

/**
 * Entreprise ouverte ou fermée en ce moment, d'après le texte des horaires saisi dans l'administration
 * (« Ouvert de 8h00 à 17h30 », « Du lundi au samedi, 8h-12h et 14h-18h »). Sans jours indiqués : tous les jours.
 */
class OpeningHours
{
    private const TIMEZONE = 'Africa/Douala';

    private const DAYS = ['lundi' => 1, 'mardi' => 2, 'mercredi' => 3, 'jeudi' => 4, 'vendredi' => 5, 'samedi' => 6, 'dimanche' => 7];

    /**
     * @param  array<int, array{0: int, 1: int}>  $ranges  Minutes depuis minuit : ouverture, fermeture.
     * @param  array<int, int>  $days  Jours ouverts, 1 = lundi.
     */
    private function __construct(private array $ranges, private array $days) {}

    /** @param 'shop'|'garage' $company */
    public static function for(string $company): ?self
    {
        return self::parse(Setting::get($company === 'garage' ? 'garage_hours' : 'opening_hours'));
    }

    /** Null quand le texte est ambigu : mieux vaut n'annoncer aucun état qu'un état faux. */
    public static function parse(string $text): ?self
    {
        $text = mb_strtolower($text);
        $time = '(\d{1,2})\s*[h:]\s*(\d{2})?';
        preg_match_all("/$time\s*(?:à|a|-|–|—)\s*$time/u", $text, $matches, PREG_SET_ORDER | PREG_UNMATCHED_AS_NULL);

        $ranges = [];
        $previousEnd = 0;

        foreach ($matches as $match) {
            $start = (int) $match[1] * 60 + (int) $match[2];
            $end = (int) $match[3] * 60 + (int) ($match[4] ?? 0);

            if ($start < $previousEnd || $end <= $start || $end > 1440) {
                return null;
            }

            $ranges[] = [$start, $end];
            $previousEnd = $end;
        }

        $days = self::parseDays($text);

        // Une heure hors plage (« samedi dès 9h ») : horaires trop particuliers pour être calculés.
        return $ranges === [] || $days === null || preg_match_all('/\d{1,2}\s*[h:]/u', $text) !== count($ranges) * 2
            ? null
            : new self($ranges, $days);
    }

    public function isOpen(): bool
    {
        $now = Carbon::now(self::TIMEZONE);
        $minute = $now->hour * 60 + $now->minute;

        return in_array($now->dayOfWeekIso, $this->days, true)
            && array_any($this->ranges, fn (array $range): bool => $minute >= $range[0] && $minute < $range[1]);
    }

    /** Secondes avant la prochaine ouverture ou fermeture : la page se met à jour sans être rechargée. */
    public function secondsUntilChange(): int
    {
        $now = Carbon::now(self::TIMEZONE);

        for ($offset = 0; $offset <= 7; $offset++) {
            $day = $now->copy()->startOfDay()->addDays($offset);

            if (! in_array($day->dayOfWeekIso, $this->days, true)) {
                continue;
            }

            foreach (array_merge(...$this->ranges) as $minute) {
                $change = $day->copy()->addMinutes($minute);

                if ($change->greaterThan($now)) {
                    return (int) ceil($now->diffInSeconds($change));
                }
            }
        }

        return 0;
    }

    /** Heures d'ouverture et de fermeture, dans la langue du site. */
    public function label(): string
    {
        $format = app()->getLocale() === 'fr' ? 'G\hi' : 'g:i a';
        $time = fn (int $minutes): string => Carbon::today('UTC')->addMinutes($minutes)->format($format);

        return implode(' / ', array_map(fn (array $range): string => $time($range[0]).' – '.$time($range[1]), $this->ranges));
    }

    /** @return array<int, int>|null */
    private static function parseDays(string $text): ?array
    {
        $names = implode('|', array_keys(self::DAYS));
        $count = preg_match_all("/\b($names)s?\b/u", $text);

        if ($count === 0) {
            return preg_match('/ferm|férié|week/u', $text) ? null : range(1, 7);
        }

        // Seule forme comprise : un intervalle de jours valable pour toutes les heures.
        if ($count !== 2 || ! preg_match("/\b($names)\s*(?:au|à|-|–|—)\s*($names)\b/u", $text, $match) || self::DAYS[$match[1]] > self::DAYS[$match[2]]) {
            return null;
        }

        return range(self::DAYS[$match[1]], self::DAYS[$match[2]]);
    }
}
