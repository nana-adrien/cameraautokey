<?php

namespace Tests\Feature;

use App\Models\AnalyticsEvent;
use App\Models\AnalyticsPageView;
use App\Models\AnalyticsVisit;
use App\Models\User;
use App\Services\VisitStatistics;
use App\Support\StatsPeriod;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class VisitStatisticsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-29 15:00:00');
        CarbonImmutable::setTestNow('2026-12-29 15:00:00');
    }

    public function test_deleting_old_visits_keeps_their_totals(): void
    {
        $this->visit('2024-03-10 10:00', ['device' => 'mobile'], submitted: true);
        $this->visit('2024-03-10 18:00', ['device' => 'desktop']);
        $this->visit('2026-12-20 09:00', ['device' => 'mobile']);
        $before = $this->figures();

        $this->artisan('analytics:prune')->assertSuccessful();

        $this->assertDatabaseCount('analytics_visits', 1);
        $this->assertDatabaseCount('analytics_page_views', 1);
        $this->assertSame($before, $this->figures());
        $this->assertSame(['mobile' => 2, 'desktop' => 1], $before['devices']);
        $this->assertSame(1, $before['funnel']['submitted']);
    }

    public function test_visits_without_a_real_browser_are_never_counted(): void
    {
        $this->visit('2024-03-10 10:00');
        $human = $this->figures();

        $this->visit('2024-03-10 11:00', ['confirmed_at' => null, 'user_agent' => 'Robot-Discret']);
        $this->visit('2024-03-11 11:00', ['confirmed_at' => null]);

        $this->assertSame($human, $this->figures());
        $this->actingAs(User::factory()->create(['is_admin' => true]))->get(route('admin.analytics', ['period' => '2024']))
            ->assertOk()->assertViewHas('sessions', fn ($sessions): bool => $sessions->total() === 1);

        $this->artisan('analytics:prune')->assertSuccessful();
        $this->assertDatabaseCount('analytics_visits', 0);
        $this->assertSame($human, $this->figures());
    }

    public function test_deleting_twice_does_not_count_visits_twice(): void
    {
        $this->visit('2024-03-10 10:00');

        $this->artisan('analytics:prune')->assertSuccessful();
        $this->artisan('analytics:prune')->assertSuccessful();

        $this->assertSame(1, $this->statistics()->visitsCount());
    }

    /** @param  array<string, string>  $query */
    #[DataProvider('periods')]
    public function test_period_is_read_from_the_address(array $query, string $from, string $to, string $unit): void
    {
        $period = StatsPeriod::fromRequest(Request::create('/', 'GET', $query), CarbonImmutable::parse('2019-05-02'));

        $this->assertSame([$from, $to, $unit], [$period->from->toDateString(), $period->to->toDateString(), $period->unit()]);
    }

    /** @return array<string, array{array<string, mixed>, string, string, string}> */
    public static function periods(): array
    {
        return [
            'par défaut' => [[], '2026-11-30', '2026-12-29', 'day'],
            'douze mois' => [['period' => '12m'], '2026-01-01', '2026-12-29', 'month'],
            'année entière' => [['period' => '2025'], '2025-01-01', '2025-12-31', 'month'],
            'depuis le début' => [['period' => 'all'], '2019-05-02', '2026-12-29', 'year'],
            'dates libres' => [['from' => '2024-02-01', 'to' => '2024-02-10'], '2024-02-01', '2024-02-10', 'day'],
            'dates inversées' => [['from' => '2024-02-10', 'to' => '2024-02-01'], '2024-02-01', '2024-02-01', 'day'],
            'fin dans le futur' => [['from' => '2026-12-01', 'to' => '2030-01-01'], '2026-12-01', '2026-12-29', 'day'],
            'valeurs incorrectes' => [['period' => ['x'], 'from' => 'hier'], '2026-11-30', '2026-12-29', 'day'],
        ];
    }

    public function test_page_shows_a_past_year_and_a_message_when_the_period_is_empty(): void
    {
        $this->visit('2024-03-10 10:00');
        $this->artisan('analytics:prune');
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->get(route('admin.analytics', ['period' => '2024']))->assertOk()
            ->assertSee('period=2025')
            ->assertSee('mars 2024')
            ->assertDontSee('Aucune visite enregistrée');
        $this->get(route('admin.analytics', ['period' => '2025']))->assertOk()->assertSee('Aucune visite enregistrée');
    }

    /** @return array<string, mixed> */
    private function figures(): array
    {
        $statistics = $this->statistics();

        return [
            'visits' => $statistics->visitsPerDay()->sortKeys()->all(),
            'devices' => $statistics->breakdown('device')->all(),
            'pages' => $statistics->pages()->all(),
            'funnel' => $statistics->funnel(),
        ];
    }

    private function statistics(): VisitStatistics
    {
        return new VisitStatistics(new StatsPeriod(CarbonImmutable::parse('2024-01-01'), CarbonImmutable::now()->endOfDay(), 'custom'));
    }

    /** @param  array<string, string>  $attributes */
    private function visit(string $at, array $attributes = [], bool $submitted = false): void
    {
        $visit = AnalyticsVisit::create($attributes + ['uuid' => (string) Str::uuid(), 'device' => 'desktop', 'started_at' => $at, 'last_seen_at' => $at, 'confirmed_at' => $at]);
        AnalyticsPageView::create(['visit_id' => $visit->id, 'path' => '/', 'duration_ms' => 4000, 'viewed_at' => $at]);

        foreach ($submitted ? ['form_start', 'form_submit'] : [] as $name) {
            AnalyticsEvent::create(['visit_id' => $visit->id, 'name' => $name, 'occurred_at' => $at]);
        }
    }
}
