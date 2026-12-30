<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsVisit;
use App\Models\Order;
use App\Services\VisitStatistics;
use App\Support\Garage;
use App\Support\OrderStatusChart;
use App\Support\StatsPeriod;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    private const COUNTRIES = [
        'CM' => 'Cameroun', 'FR' => 'France', 'US' => 'États-Unis', 'GB' => 'Royaume-Uni',
        'CA' => 'Canada', 'BE' => 'Belgique', 'CH' => 'Suisse', 'DE' => 'Allemagne',
        'ES' => 'Espagne', 'IT' => 'Italie', 'NG' => 'Nigeria', 'GA' => 'Gabon',
        'TD' => 'Tchad', 'CF' => 'Centrafrique', 'GQ' => 'Guinée équatoriale', 'CG' => 'Congo',
        'CD' => 'RD Congo', 'CI' => 'Côte d’Ivoire', 'SN' => 'Sénégal', 'ML' => 'Mali',
        'BF' => 'Burkina Faso', 'BJ' => 'Bénin', 'TG' => 'Togo', 'GH' => 'Ghana',
        'ZA' => 'Afrique du Sud', 'MA' => 'Maroc', 'DZ' => 'Algérie', 'TN' => 'Tunisie',
        'EG' => 'Égypte', 'TR' => 'Turquie', 'CN' => 'Chine', 'IN' => 'Inde',
        'BR' => 'Brésil', 'AU' => 'Australie', 'NL' => 'Pays-Bas', 'PT' => 'Portugal',
        'LU' => 'Luxembourg', 'IE' => 'Irlande', 'SE' => 'Suède', 'NO' => 'Norvège',
        'DK' => 'Danemark', 'FI' => 'Finlande', 'PL' => 'Pologne', 'RO' => 'Roumanie',
        'RU' => 'Russie', 'UA' => 'Ukraine', 'JP' => 'Japon', 'KR' => 'Corée du Sud',
        'SG' => 'Singapour', 'AE' => 'Émirats arabes unis', 'SA' => 'Arabie saoudite',
        'QA' => 'Qatar', 'IL' => 'Israël', 'MX' => 'Mexique', 'AR' => 'Argentine',
        'CL' => 'Chili', 'CO' => 'Colombie', 'PE' => 'Pérou',
    ];

    /** Navigateurs suivis, dans un ordre fixe : chacun garde sa couleur d'une période à l'autre. */
    private const BROWSERS = ['Chrome', 'Safari', 'Firefox', 'Edge', 'Opera'];

    public function __invoke(Request $request): View
    {
        $firstDay = collect([VisitStatistics::firstDay(), Order::min('created_at')])->filter()
            ->map(fn ($date): CarbonImmutable => CarbonImmutable::parse($date)->startOfDay())->min() ?? CarbonImmutable::today();
        $period = StatsPeriod::fromRequest($request, $firstDay);
        $statistics = new VisitStatistics($period);
        $before = new VisitStatistics($period->previous());

        $pages = $statistics->pages();
        $funnel = $statistics->funnel();
        $visits = $statistics->visitsPerDay();
        $orders = $this->ordersPerDay($period);
        $revenue = $this->revenuePerDay($period);
        $conversion = fn (array $funnel): int => $funnel['started'] > 0 ? (int) round($funnel['submitted'] / $funnel['started'] * 100) : 0;

        return view('admin.analytics.index', [
            'period' => $period,
            'years' => $firstDay->year < now()->year ? range(now()->year, $firstDay->year) : [],
            'firstDay' => $firstDay,
            'totals' => [
                'visits' => $visits->sum(),
                'visitors' => $statistics->visitorsCount(),
                'page_views' => $pages->sum('views'),
                'average_ms' => (int) ($pages->sum('duration_ms') / max(1, $pages->sum('timed'))),
                'conversion' => $conversion($funnel),
                'orders' => $orders->sum(),
                'revenue' => $revenue->sum(),
            ],
            'previous' => [
                'visits' => $before->visitsCount(),
                'page_views' => $before->pages()->sum('views'),
                'orders' => $this->ordersPerDay($period->previous())->sum(),
                'revenue' => $this->revenuePerDay($period->previous())->sum(),
            ],
            'visitsChart' => $period->series($visits),
            'ordersChart' => $period->series($orders),
            'revenueChart' => $period->series($revenue),
            'funnel' => $funnel,
            'pages' => $pages->take(10),
            'countries' => $statistics->breakdown('country')->except('')->take(10)->mapWithKeys(fn (int $total, string $code): array => [$this->countryName($code) => $total]),
            'sources' => $this->sources($statistics->breakdown('source')),
            'devices' => $this->devices($statistics->breakdown('device')),
            'browsers' => $this->browsers($statistics->breakdown('browser')),
            'statuses' => OrderStatusChart::items($this->orders($period)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status')),
            'needs' => $this->needs($this->orders($period)->selectRaw('need, COUNT(*) as total')->groupBy('need')->pluck('total', 'need')),
            'sessions' => AnalyticsVisit::confirmed()->whereBetween('started_at', [$period->from, $period->to])
                ->withCount('pageViews')
                ->withSum('pageViews', 'duration_ms')
                ->withCount(['events as form_start_count' => fn ($q) => $q->where('name', 'form_start')])
                ->latest('started_at')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    private function orders(StatsPeriod $period): Builder
    {
        return Order::whereBetween('created_at', [$period->from, $period->to]);
    }

    /** @return Collection<string, int> */
    private function ordersPerDay(StatsPeriod $period): Collection
    {
        return $this->orders($period)->selectRaw('DATE(created_at) as day, COUNT(*) as total')->groupBy('day')->pluck('total', 'day')->map(fn ($total): int => (int) $total);
    }

    /** @return Collection<string, int> */
    private function revenuePerDay(StatsPeriod $period): Collection
    {
        return Order::where('status', 'completed')->whereBetween('completed_at', [$period->from, $period->to])
            ->selectRaw('DATE(completed_at) as day, SUM(estimated_price) as total')->groupBy('day')->pluck('total', 'day')->map(fn ($total): int => (int) $total);
    }

    /**
     * Provenance des visites, les adresses d'un même service étant réunies.
     *
     * @param  Collection<string, int>  $hosts
     * @return Collection<string, int>
     */
    private function sources(Collection $hosts): Collection
    {
        $ownHosts = array_filter([parse_url((string) config('app.url'), PHP_URL_HOST), Garage::domain()]);

        return $hosts->groupBy(fn (int $total, string $host): string => match (true) {
            $host === '' => __('admin.analytics.source_direct'),
            in_array(preg_replace('/^www\./', '', $host), $ownHosts, true) => __('admin.analytics.source_own'),
            (bool) preg_match('/(^|\.)google\./', $host) => 'Google',
            (bool) preg_match('/(^|\.)(facebook|fb)\.com$/', $host) => 'Facebook',
            str_ends_with($host, 'instagram.com') => 'Instagram',
            str_ends_with($host, 'tiktok.com') => 'TikTok',
            (bool) preg_match('/(whatsapp\.com|^wa\.me)$/', $host) => 'WhatsApp',
            default => preg_replace('/^www\./', '', $host),
        })->map->sum()->sortDesc()->take(8);
    }

    /**
     * @param  Collection<string, int>  $totals
     * @return list<array{label: string, value: int, color: string}>
     */
    private function devices(Collection $totals): array
    {
        return $this->slices($totals, ['mobile' => __('admin.analytics.device_mobile'), 'desktop' => __('admin.analytics.device_desktop'), 'tablet' => __('admin.analytics.device_tablet')]);
    }

    /**
     * @param  Collection<string, int>  $totals
     * @return list<array{label: string, value: int, color: string}>
     */
    private function browsers(Collection $totals): array
    {
        return $this->slices($totals, array_combine(self::BROWSERS, self::BROWSERS));
    }

    /**
     * @param  Collection<string, int>  $totals
     * @return list<array{label: string, value: int, color: string}>
     */
    private function needs(Collection $totals): array
    {
        return $this->slices($totals, collect((array) __('pricing.needs'))->map(fn (array $need): string => $need['label'])->all());
    }

    /**
     * Parts d'un diagramme circulaire : couleurs dans un ordre fixe, le reste dans « Autres ».
     *
     * @param  Collection<string, int>  $totals
     * @param  array<string, string>  $labels
     * @return list<array{label: string, value: int, color: string}>
     */
    private function slices(Collection $totals, array $labels): array
    {
        $slices = [];

        foreach (array_keys($labels) as $index => $key) {
            $slices[] = ['label' => $labels[$key], 'value' => (int) ($totals[$key] ?? 0), 'color' => 'var(--viz-'.($index + 1).')'];
        }

        $slices[] = ['label' => __('admin.analytics.others'), 'value' => (int) $totals->except(array_keys($labels))->sum(), 'color' => 'var(--viz-other)'];

        return array_values(array_filter($slices, fn (array $slice): bool => $slice['value'] > 0));
    }

    private function countryName(?string $code): string
    {
        if (! $code) {
            return __('admin.analytics.unknown_country');
        }

        // Nom du pays dans la langue de l'interface (extension intl), sinon la liste française.
        if (class_exists(\Locale::class)) {
            $name = \Locale::getDisplayRegion('-'.$code, app()->getLocale());

            if ($name !== '' && $name !== $code) {
                return $name;
            }
        }

        return self::COUNTRIES[$code] ?? $code;
    }
}
