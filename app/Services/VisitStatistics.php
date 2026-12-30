<?php

namespace App\Services;

use App\Models\AnalyticsEvent;
use App\Models\AnalyticsPageView;
use App\Models\AnalyticsVisit;
use App\Support\StatsPeriod;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Chiffres de fréquentation d'une période : visites encore détaillées et totaux
 * archivés des visites effacées, pour des statistiques sur plusieurs années.
 * Les visites non confirmées par un navigateur (robots) ne sont jamais comptées.
 */
class VisitStatistics
{
    /** Colonnes de la visite dont la répartition est conservée. */
    private const DIMENSIONS = ['device' => 'device', 'browser' => 'browser', 'country' => 'country_code', 'source' => 'referrer_host'];

    public function __construct(private readonly StatsPeriod $period) {}

    public static function firstDay(): ?CarbonImmutable
    {
        $first = DB::table('analytics_daily')->min('day') ?? AnalyticsVisit::confirmed()->min('started_at');

        return $first ? CarbonImmutable::parse($first)->startOfDay() : null;
    }

    /** @return Collection<string, int> */
    public function visitsPerDay(): Collection
    {
        $live = $this->visits()->selectRaw('DATE(started_at) as day, COUNT(*) as total')->groupBy('day')->pluck('total', 'day');
        $archived = $this->archive('visits')->pluck('total', 'day')
            ->mapWithKeys(fn ($total, string $day): array => [substr($day, 0, 10) => $total]);

        return $this->merge($live, $archived);
    }

    public function visitsCount(): int
    {
        return $this->visits()->count() + (int) $this->archive('visits')->sum('total');
    }

    /** Visiteurs différents, connus seulement pour les visites encore détaillées. */
    public function visitorsCount(): ?int
    {
        return $this->archive('visits')->exists() ? null : $this->visits()->distinct()->count('uuid');
    }

    /**
     * Pages vues, total et durée moyenne par page.
     *
     * @return Collection<int, array{path: string, views: int, average_ms: int}>
     */
    public function pages(): Collection
    {
        $rows = $this->pageViews()
            ->selectRaw('path as label, COUNT(*) as total, COALESCE(SUM(duration_ms), 0) as duration_ms, COUNT(duration_ms) as timed')
            ->groupBy('path')->toBase()->get()
            ->concat($this->archive('page')->selectRaw('label, SUM(total) as total, SUM(duration_ms) as duration_ms, SUM(timed) as timed')->groupBy('label')->get());

        return $rows->groupBy('label')->map(fn (Collection $group, string $path): array => [
            'path' => $path,
            'views' => (int) $group->sum('total'),
            'duration_ms' => (int) $group->sum('duration_ms'),
            'timed' => (int) $group->sum('timed'),
            'average_ms' => (int) ($group->sum('duration_ms') / max(1, $group->sum('timed'))),
        ])->sortByDesc('views')->values();
    }

    /**
     * Répartition des visites, du plus grand au plus petit total.
     *
     * @param  'device'|'browser'|'country'|'source'  $dimension
     * @return Collection<string, int>
     */
    public function breakdown(string $dimension): Collection
    {
        $column = self::DIMENSIONS[$dimension];
        $live = $this->visits()->selectRaw("COALESCE($column, '') as label, COUNT(*) as total")->groupBy('label')->pluck('total', 'label');

        return $this->merge($live, $this->archive($dimension)->selectRaw('label, SUM(total) as total')->groupBy('label')->pluck('total', 'label'))->sortDesc();
    }

    /**
     * Visites ayant commencé, avancé dans, envoyé ou abandonné le formulaire de demande.
     *
     * @return array{started: int, location: int, review: int, submitted: int, abandoned: int}
     */
    public function funnel(): array
    {
        $count = fn (Builder $events): int => $events->distinct()->count('visit_id');
        $archived = $this->archive('funnel')->selectRaw('label, SUM(total) as total')->groupBy('label')->pluck('total', 'label');
        $submitted = $count($this->events()->where('name', 'form_submit'));
        // Une visite commencée depuis moins de 30 minutes peut encore aboutir.
        $settled = $count($this->events()->where('name', 'form_start')->where('occurred_at', '<=', now()->subMinutes(30)));

        return [
            'started' => $count($this->events()->where('name', 'form_start')) + (int) ($archived['started'] ?? 0),
            'location' => $count($this->events()->where('name', 'form_step')->where('step', '>=', 2)) + (int) ($archived['location'] ?? 0),
            'review' => $count($this->events()->where('name', 'form_step')->where('step', '>=', 3)) + (int) ($archived['review'] ?? 0),
            'submitted' => $submitted + (int) ($archived['submitted'] ?? 0),
            'abandoned' => max(0, $settled - $submitted) + max(0, (int) ($archived['started'] ?? 0) - (int) ($archived['submitted'] ?? 0)),
        ];
    }

    /**
     * Efface les visites antérieures à la date après avoir gardé leurs totaux par jour.
     */
    public static function archiveBefore(CarbonInterface $before): int
    {
        return DB::transaction(function () use ($before): int {
            $visits = fn (): QueryBuilder => DB::table('analytics_visits')->whereNotNull('confirmed_at')->where('started_at', '<', $before);

            self::store('visits', $visits()->selectRaw("DATE(started_at) as day, '' as label, COUNT(*) as total")->groupBy('day'));

            foreach (self::DIMENSIONS as $metric => $column) {
                self::store($metric, $visits()->selectRaw("DATE(started_at) as day, COALESCE($column, '') as label, COUNT(*) as total")->groupBy('day', 'label'));
            }

            self::store('page', $visits()->join('analytics_page_views as p', 'p.visit_id', '=', 'analytics_visits.id')
                ->selectRaw('DATE(started_at) as day, p.path as label, COUNT(*) as total, COALESCE(SUM(p.duration_ms), 0) as duration_ms, COUNT(p.duration_ms) as timed')
                ->groupBy('day', 'label'));

            foreach (['started' => ['form_start', 0], 'location' => ['form_step', 2], 'review' => ['form_step', 3], 'submitted' => ['form_submit', 0]] as $label => [$name, $step]) {
                self::store('funnel', $visits()->join('analytics_events as e', 'e.visit_id', '=', 'analytics_visits.id')
                    ->where('e.name', $name)->when($step, fn (QueryBuilder $query) => $query->where('e.step', '>=', $step))
                    ->selectRaw("DATE(started_at) as day, '$label' as label, COUNT(DISTINCT e.visit_id) as total")->groupBy('day'));
            }

            return AnalyticsVisit::where('started_at', '<', $before)->delete();
        });
    }

    private static function store(string $metric, QueryBuilder $totals): void
    {
        // Deux adresses très longues peuvent partager le même début : leurs totaux s'ajoutent.
        foreach ($totals->get() as $row) {
            $key = ['day' => $row->day, 'metric' => $metric, 'label' => mb_substr($row->label, 0, 120)];
            DB::table('analytics_daily')->insertOrIgnore($key);
            DB::table('analytics_daily')->where($key)->incrementEach([
                'total' => (int) $row->total,
                'duration_ms' => (int) ($row->duration_ms ?? 0),
                'timed' => (int) ($row->timed ?? 0),
            ]);
        }
    }

    /**
     * @param  Collection<string, int>  $live
     * @param  Collection<string, int>  $archived
     * @return Collection<string, int>
     */
    private function merge(Collection $live, Collection $archived): Collection
    {
        return $live->keys()->concat($archived->keys())->unique()
            ->mapWithKeys(fn ($key): array => [(string) $key => (int) ($live[$key] ?? 0) + (int) ($archived[$key] ?? 0)]);
    }

    private function visits(): Builder
    {
        return AnalyticsVisit::confirmed()->whereBetween('started_at', [$this->period->from, $this->period->to]);
    }

    private function pageViews(): Builder
    {
        return AnalyticsPageView::whereRelation('visit', 'confirmed_at', '!=', null)->whereBetween('viewed_at', [$this->period->from, $this->period->to]);
    }

    private function events(): Builder
    {
        return AnalyticsEvent::whereBetween('occurred_at', [$this->period->from, $this->period->to]);
    }

    private function archive(string $metric): QueryBuilder
    {
        return DB::table('analytics_daily')->where('metric', $metric)
            ->whereBetween('day', [$this->period->from->toDateString(), $this->period->to->toDateString()]);
    }
}
