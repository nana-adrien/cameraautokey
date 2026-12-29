@extends('layouts.admin')
@section('title', __('admin.dashboard.analytics_title'))

@php
    $formatDuration = function ($ms) {
        $seconds = (int) round((int) $ms / 1000);
        if ($seconds <= 0) return '—';
        if ($seconds < 60) return $seconds.' s';
        return intdiv($seconds, 60).' min'.($seconds % 60 ? ' '.($seconds % 60).' s' : '');
    };
    $number = fn ($value): string => number_format($value, 0, ',', ' ');
    $against = __('admin.analytics.against_previous');
    $noData = __('admin.analytics.empty_period_text');
    $pagePath = fn (string $path): string => $path === '/' ? __('admin.analytics.home') : '/'.ltrim($path, '/');
@endphp

@section('content')
<div class="page-head">
    <div>
        <h1>{{ __('admin.dashboard.analytics_title') }}</h1>
        <p class="muted" style="margin:4px 0 0">{{ __('admin.analytics.range', ['from' => $period->from->translatedFormat('j F Y'), 'to' => $period->to->translatedFormat('j F Y')]) }}</p>
    </div>
</div>

<div class="period card">
    <nav class="segments" aria-label="{{ __('admin.analytics.period') }}">
        @foreach (\App\Support\StatsPeriod::PRESETS as $preset)
            <a href="{{ route('admin.analytics', ['period' => $preset]) }}" @class(['active' => $period->key === $preset]) @if ($period->key === $preset) aria-current="true" @endif>{{ __('admin.analytics.presets.'.$preset) }}</a>
        @endforeach
        @foreach ($years as $year)
            <a href="{{ route('admin.analytics', ['period' => $year]) }}" @class(['active' => $period->key === (string) $year]) @if ($period->key === (string) $year) aria-current="true" @endif>{{ $year }}</a>
        @endforeach
    </nav>
    <form method="GET" class="period-dates">
        <label>{{ __('admin.orders.from') }} <input type="date" name="from" value="{{ $period->from->toDateString() }}" max="{{ today()->toDateString() }}" required></label>
        <label>{{ __('admin.orders.to') }} <input type="date" name="to" value="{{ $period->to->toDateString() }}" max="{{ today()->toDateString() }}" required></label>
        <button class="btn btn-dark btn-sm"><i class="fas fa-check" aria-hidden="true"></i> {{ __('admin.analytics.apply') }}</button>
    </form>
</div>

<h2 class="section-title">{{ __('admin.analytics.section_activity') }}</h2>
<div class="grid-eq">
    <x-chart id="orders" :title="__('admin.analytics.orders_received')" :points="$ordersChart" :total="$number($totals['orders'])" color="var(--viz-1)" :empty-title="__('admin.analytics.empty_orders')" :empty-text="$noData" />
    <x-chart id="revenue" :title="__('admin.analytics.revenue')" :points="$revenueChart" :total="\App\Support\Money::fcfa($totals['revenue'])" unit="FCFA" color="var(--viz-3)" :empty-title="__('admin.analytics.empty_revenue')" :empty-text="__('admin.analytics.empty_revenue_text')" />
    <x-donut id="statuses" :title="__('admin.dashboard.status_title')" :items="$statuses" :caption="__('admin.analytics.orders_unit')" :empty-title="__('admin.analytics.empty_orders')" :empty-text="$noData" />
    <x-donut id="needs" :title="__('admin.analytics.needs')" :items="$needs" :caption="__('admin.analytics.orders_unit')" :empty-title="__('admin.analytics.empty_orders')" :empty-text="$noData" />
</div>

<h2 class="section-title">{{ __('admin.analytics.section_audience') }}</h2>
<div class="stats">
    <x-kpi icon="users" :label="__('admin.analytics.visits')" :value="$number($totals['visits'])" :current="$totals['visits']" :previous="$previous['visits']" :against="$against">@if ($totals['visitors'] !== null){{ __('admin.analytics.distinct_visitors', ['count' => $number($totals['visitors'])]) }}@endif</x-kpi>
    <x-kpi icon="eye" :label="__('admin.analytics.page_views')" :value="$number($totals['page_views'])" :current="$totals['page_views']" :previous="$previous['page_views']" :against="$against" />
    <x-kpi icon="stopwatch" :label="__('admin.analytics.avg_time')" :value="$formatDuration($totals['average_ms'])" />
    <x-kpi icon="bullseye" :label="__('admin.analytics.conversion')" :value="$totals['conversion'].' %'">{{ __('admin.analytics.conversion_help') }}</x-kpi>
</div>

<div class="grid-2">
    <x-chart id="visits" :title="__('admin.analytics.visits')" :points="$visitsChart" :total="$number($totals['visits'])" :empty-title="__('admin.analytics.no_visits')" :empty-text="$noData" />
    <section class="card viz">
        <div class="card-title"><span>{{ __('admin.analytics.funnel') }}</span></div>
        @if ($funnel['started'] > 0)
            <div class="funnel">
                @foreach (['started', 'location', 'review', 'submitted'] as $step)
                    <div class="funnel-step">
                        <div class="funnel-head"><span>{{ __('admin.analytics.funnel_step_'.($step === 'submitted' ? 'sent' : $step)) }}</span><b>{{ $number($funnel[$step]) }}</b></div>
                        <div class="funnel-track"><div class="funnel-fill" style="width: {{ min(100, round($funnel[$step] / $funnel['started'] * 100, 1)) }}%"></div></div>
                    </div>
                @endforeach
            </div>
            <div class="funnel-foot"><span>{{ __('admin.analytics.funnel_abandoned', ['count' => $funnel['abandoned']]) }}</span></div>
        @else
            <x-empty icon="filter" :title="__('admin.analytics.empty_funnel')" :text="__('admin.analytics.empty_funnel_text')" />
        @endif
    </section>
</div>

<div class="grid-eq">
    <x-donut id="devices" :title="__('admin.analytics.devices')" :items="$devices" :caption="__('admin.analytics.visits_unit')" :empty-title="__('admin.analytics.no_visits')" :empty-text="$noData" />
    <x-donut id="browsers" :title="__('admin.analytics.browsers')" :items="$browsers" :caption="__('admin.analytics.visits_unit')" :empty-title="__('admin.analytics.no_visits')" :empty-text="$noData" />
    <x-ranking :title="__('admin.analytics.sources')" :items="$sources" icon="share-alt" :empty-title="__('admin.analytics.no_visits')" :empty-text="$noData" />
    <x-ranking :title="__('admin.analytics.countries')" :items="$countries" icon="globe-africa" :empty-title="__('admin.analytics.empty_countries')" :empty-text="__('admin.analytics.countries_note')" />
</div>

<section class="card flush">
    <div class="card-title">{{ __('admin.analytics.top_pages') }}</div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>{{ __('admin.analytics.page') }}</th><th class="num">{{ __('admin.analytics.page_views') }}</th><th class="num">{{ __('admin.analytics.avg_time') }}</th></tr></thead>
            <tbody>
            @forelse ($pages as $page)
                <tr><td>{{ $pagePath($page['path']) }}</td><td class="num"><b>{{ $number($page['views']) }}</b></td><td class="num muted">{{ $formatDuration($page['average_ms']) }}</td></tr>
            @empty
                <x-empty-row cols="3" :filters="[]" icon="file" :title="__('admin.analytics.no_pages')" :text="$noData" />
            @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="card flush">
    <div class="card-title">{{ __('admin.analytics.sessions') }}</div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>{{ __('admin.orders.date') }}</th><th>{{ __('admin.analytics.visitor') }}</th><th>{{ __('admin.analytics.country') }}</th><th class="num">{{ __('admin.analytics.pages') }}</th><th class="num">{{ __('admin.analytics.time') }}</th><th>{{ __('admin.analytics.form') }}</th><th>{{ __('admin.orders.status') }}</th></tr></thead>
            <tbody>
            @forelse ($sessions as $visit)
                <tr>
                    <td class="muted">{{ $visit->started_at->format('d/m/Y H:i') }}</td>
                    <td><code>{{ substr($visit->uuid, 0, 8) }}</code></td>
                    <td>{{ $visit->country_code ?: '—' }}</td>
                    <td class="num">{{ $visit->page_views_count }}</td>
                    <td class="num">{{ $formatDuration($visit->page_views_sum_duration_ms) }}</td>
                    <td>{{ $visit->last_step ? __('admin.analytics.step', ['step' => $visit->last_step]) : '—' }}</td>
                    <td>
                        @if ($visit->converted)
                            <span class="pill pill-green">{{ __('admin.analytics.submitted') }}</span>
                        @elseif ($visit->form_start_count > 0 && $visit->last_seen_at->lt(now()->subMinutes(30)))
                            <span class="pill pill-red">{{ __('admin.analytics.abandon') }}</span>
                        @elseif ($visit->form_start_count > 0)
                            <span class="pill pill-amber">{{ __('admin.analytics.in_progress') }}</span>
                        @else
                            <span class="pill pill-gray">{{ __('admin.analytics.browsing') }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <x-empty-row cols="7" :filters="[]" icon="user-clock" :title="__('admin.analytics.no_sessions')" :text="__('admin.analytics.no_sessions_text')" />
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $sessions->links() }}
</section>
@endsection

@push('scripts')<script src="{{ asset('js/charts.js') }}?v=1"></script>@endpush
