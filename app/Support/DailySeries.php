<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class DailySeries
{
    /**
     * Une valeur par jour depuis $from, à 0 pour les jours sans donnée.
     *
     * @param  iterable<string, int|string>  $totalsPerDay  date « Y-m-d » => total
     * @return Collection<int, array{label: string, value: int}>
     */
    public static function fill(CarbonInterface $from, int $days, iterable $totalsPerDay, string $labelFormat = 'd M'): Collection
    {
        $totals = collect($totalsPerDay);

        return collect(range(0, $days - 1))->map(function (int $i) use ($from, $totals, $labelFormat): array {
            $day = $from->copy()->addDays($i);

            return [
                'label' => $day->translatedFormat($labelFormat),
                'value' => (int) ($totals[$day->toDateString()] ?? 0),
            ];
        });
    }
}
