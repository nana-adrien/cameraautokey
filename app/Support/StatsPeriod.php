<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Période choisie sur la page des statistiques : raccourci, année entière ou dates libres.
 * Les points des graphiques sont regroupés par jour, par mois ou par année selon la durée.
 */
class StatsPeriod
{
    public const PRESETS = ['7', '30', '90', '12m', 'all'];

    private const MAX_DAILY = 92;

    private const MAX_MONTHLY = 1860;

    public function __construct(
        public readonly CarbonImmutable $from,
        public readonly CarbonImmutable $to,
        public readonly string $key,
    ) {}

    public static function fromRequest(Request $request, CarbonImmutable $firstDay): self
    {
        $today = CarbonImmutable::today();
        $from = self::parse($request->query('from'));
        $to = self::parse($request->query('to'));

        if ($from || $to) {
            $to = min($to ?? $today, $today);
            $from = min($from ?? $firstDay, $to);

            return new self($from, $to->endOfDay(), 'custom');
        }

        $period = $request->query('period');
        $period = is_string($period) ? $period : '30';

        if (preg_match('/^20\d{2}$/', $period) && (int) $period <= $today->year) {
            $start = $today->setDate((int) $period, 1, 1);

            return new self($start, min($start->endOfYear(), $today->endOfDay()), $period);
        }

        $start = match ($period) {
            '7' => $today->subDays(6),
            '90' => $today->subDays(89),
            '12m' => $today->startOfMonth()->subMonths(11),
            'all' => min($firstDay, $today),
            default => null,
        };

        return new self($start ?? $today->subDays(29), $today->endOfDay(), $start ? $period : '30');
    }

    /** Période de même durée, juste avant celle-ci (pour les évolutions). */
    public function previous(): self
    {
        return new self($this->from->subDays($this->days()), $this->from->subSecond(), 'previous');
    }

    public function days(): int
    {
        return (int) $this->from->startOfDay()->diffInDays($this->to->startOfDay()) + 1;
    }

    /** @return 'day'|'month'|'year' */
    public function unit(): string
    {
        return match (true) {
            $this->days() <= self::MAX_DAILY => 'day',
            $this->days() <= self::MAX_MONTHLY => 'month',
            default => 'year',
        };
    }

    /**
     * Totaux quotidiens regroupés pour un graphique, périodes sans donnée comprises.
     *
     * @param  Collection<string, int>  $perDay  Clé : date AAAA-MM-JJ.
     * @return Collection<int, array{label: string, full: string, value: int}>
     */
    public function series(Collection $perDay): Collection
    {
        [$key, $label, $full] = match ($this->unit()) {
            'day' => ['Y-m-d', 'j M', 'l j F Y'],
            'month' => ['Y-m', $this->from->isSameYear($this->to) ? 'M' : 'M y', 'F Y'],
            'year' => ['Y', 'Y', 'Y'],
        };
        $unit = $this->unit();
        $totals = $perDay->groupBy(fn (int $value, string $day): string => Carbon::parse($day)->format($key), true)->map->sum();
        $points = collect();

        for ($at = $this->from->startOf($unit); $at <= $this->to; $at = $at->add($unit, 1)) {
            $points->push([
                'label' => $at->translatedFormat($label),
                'full' => $at->translatedFormat($full),
                'value' => (int) ($totals[$at->format($key)] ?? 0),
            ]);
        }

        return $points;
    }

    private static function parse(mixed $date): ?CarbonImmutable
    {
        return is_string($date) && CarbonImmutable::canBeCreatedFromFormat($date, 'Y-m-d')
            ? CarbonImmutable::createFromFormat('!Y-m-d', $date)
            : null;
    }
}
