@extends('layouts.admin')
@section('title', __('admin.layout.dashboard'))

@php $number = fn ($value): string => number_format($value, 0, ',', ' '); @endphp

@section('content')
<div class="page-head">
    <div><h1>{{ __('admin.dashboard.hello', ['name' => auth()->user()->name]) }}</h1><p class="muted" style="margin:4px 0 0">{{ ucfirst(now()->translatedFormat('l j F Y')) }} · {{ __('admin.dashboard.intro') }}</p></div>
    <div class="quick-actions">
        @if ($features['recruitment'])
            <a data-drawer-link href="{{ route('admin.job-offers.create') }}" class="btn btn-light"><i class="fas fa-plus" aria-hidden="true"></i> {{ __('admin.dashboard.publish_offer') }}</a>
        @endif
        @if ($features['orders'])
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="btn btn-primary"><i class="fas fa-clipboard-list" aria-hidden="true"></i> {{ __('admin.dashboard.process_orders') }}</a>
        @endif
    </div>
</div>

{{-- Chiffres clés --}}
<div class="stats">
    <x-kpi icon="clipboard-list" :url="route('admin.orders.index')" :label="__('admin.dashboard.kpi_orders')" :value="$number($activity['orders_month'])" :current="$activity['orders_month']" :previous="$activity['orders_before']" :against="__('admin.dashboard.against_month')">{{ __('admin.dashboard.kpi_total', ['total' => $number($activity['orders_total'])]) }}</x-kpi>
    <x-kpi icon="coins" :label="__('admin.dashboard.kpi_revenue')" :value="\App\Support\Money::fcfa($activity['revenue_month'])" :current="$activity['revenue_month']" :previous="$activity['revenue_before']" :against="__('admin.dashboard.against_month')">{{ __('admin.dashboard.kpi_total', ['total' => \App\Support\Money::fcfa($activity['revenue'])]) }}</x-kpi>
    <x-kpi icon="wrench" :label="__('admin.dashboard.in_progress')" :value="$number($todo['orders_in_progress'])" />
    <x-kpi icon="chart-line" :url="route('admin.analytics')" :label="__('admin.dashboard.kpi_visits')" :value="$number($activity['visits'])" :current="$activity['visits']" :previous="$activity['visits_before']" :against="__('admin.dashboard.against_30_days')">{{ __('admin.dashboard.kpi_visits_link') }}</x-kpi>
</div>

{{-- Diagrammes --}}
<div class="grid-2">
    <x-chart id="dashboard-orders" :title="__('admin.dashboard.chart_title')" :points="$chart" :total="$number($chart->sum('value'))" :empty-title="__('admin.dashboard.chart_empty')" :empty-text="__('admin.dashboard.chart_empty_text')" />
    <x-donut id="dashboard-statuses" :title="__('admin.dashboard.status_title')" :items="$statuses" :caption="__('admin.analytics.orders_unit')" :empty-title="__('admin.empty.orders')" :empty-text="__('admin.empty.orders_text')" />
</div>

<div class="grid-2">
    {{-- À traiter --}}
    <section class="card flush">
        <div class="card-title">
            <span>{{ __('admin.dashboard.inbox_title') }}<small>{{ __('admin.dashboard.inbox_count', ['count' => $inbox->count()]) }}</small></span>
            @if ($todo['orders_emergency'] || $todo['orders_late'])
                <span class="stat-sub">
                    @if ($todo['orders_emergency'])<span class="pill pill-red"><i class="fas fa-bolt" aria-hidden="true"></i> {{ __('admin.dashboard.emergencies', ['count' => $todo['orders_emergency']]) }}</span>@endif
                    @if ($todo['orders_late'])<span class="pill pill-amber"><i class="fas fa-clock" aria-hidden="true"></i> {{ __('admin.dashboard.late', ['count' => $todo['orders_late']]) }}</span>@endif
                </span>
            @endif
        </div>
        <div class="todo">
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"><i class="fas fa-hourglass-half" aria-hidden="true"></i><b>{{ $todo['orders_pending'] }}</b><span>{{ __('admin.dashboard.orders_pending') }}</span></a>
            <a href="{{ route('admin.messages.index') }}"><i class="fas fa-envelope" aria-hidden="true"></i><b>{{ $todo['messages_unread'] }}</b><span>{{ __('admin.dashboard.messages_unread') }}</span></a>
            <a href="{{ route('admin.applications.index') }}"><i class="fas fa-file-alt" aria-hidden="true"></i><b>{{ $todo['applications_new'] }}</b><span>{{ __('admin.dashboard.applications_new') }}</span></a>
            <a href="{{ route('admin.job-offers.index') }}"><i class="fas fa-briefcase" aria-hidden="true"></i><b>{{ $todo['offers_open'] }}</b><span>{{ __('admin.dashboard.offers_open') }}</span></a>
        </div>
        <div class="inbox">
            @forelse ($inbox as $item)
                <a href="{{ $item['url'] }}" class="inbox-row">
                    <span class="inbox-ic"><i class="fas fa-{{ $item['icon'] }}" aria-hidden="true"></i></span>
                    <div class="inbox-body">
                        <div class="inbox-top">
                            <span class="pill pill-gray">{{ $item['kind'] }}</span>
                            @if ($item['flag'])<span class="pill {{ $item['flag'] === 'emergency' ? 'pill-red' : 'pill-amber' }}">{{ __('admin.dashboard.flag_'.$item['flag']) }}</span>@endif
                            <b class="inbox-title">{{ $item['title'] }}</b>
                        </div>
                        @if ($item['subtitle'] !== '')<div class="inbox-sub">{{ $item['subtitle'] }}</div>@endif
                    </div>
                    <span class="inbox-at" title="{{ $item['at']->format('d/m/Y H:i') }}">{{ $item['at']->diffForHumans(short: true) }}</span>
                </a>
            @empty
                <x-empty icon="check-circle" :title="__('admin.dashboard.inbox_empty')" />
            @endforelse
        </div>
    </section>

    <div class="stack">
    <div class="card">
        <div class="card-title">
            {{ __('admin.dashboard.recruitment') }}
            @if ($recruitment)<a href="{{ route('admin.job-offers.index') }}" class="btn btn-light btn-sm">{{ __('admin.dashboard.manage') }}</a>@endif
        </div>
        @if ($recruitment)
            @if ($recruitment['closing_soon'] || $recruitment['expired_published'] || $recruitment['drafts'])
                <div class="recruit-alerts">
                    @if ($recruitment['closing_soon'])<span class="pill pill-amber">{{ __('admin.dashboard.closing_soon', ['count' => $recruitment['closing_soon']]) }}</span>@endif
                    @if ($recruitment['expired_published'])<span class="pill pill-red">{{ __('admin.dashboard.expired', ['count' => $recruitment['expired_published']]) }}</span>@endif
                    @if ($recruitment['drafts'])<span class="pill pill-gray">{{ __('admin.dashboard.drafts', ['count' => $recruitment['drafts']]) }}</span>@endif
                </div>
            @endif
            <div class="offer-list">
                @forelse ($recruitment['offers'] as $offer)
                    <a href="{{ route('admin.applications.index', ['offre' => $offer->id]) }}" class="offer-row">
                        <div class="offer-main">
                            <b>{{ $offer->tr('title') }}</b>
                            <div class="muted" style="font-size:.78rem">{{ $offer->companyLabel() }} · {{ $offer->closes_at ? __('admin.dashboard.until', ['date' => $offer->closes_at->format('d/m')]) : __('admin.dashboard.no_deadline') }}</div>
                        </div>
                        <div class="offer-count">
                            <b>{{ $offer->applications_count }}</b>
                            @if ($offer->new_applications_count)<span class="pill pill-red">+{{ $offer->new_applications_count }}</span>@endif
                        </div>
                    </a>
                @empty
                    <x-empty icon="briefcase" :title="__('admin.dashboard.no_offers')" />
                @endforelse
            </div>
            <a data-drawer-link href="{{ route('admin.job-offers.create') }}" class="btn btn-light btn-sm" style="margin-top:12px"><i class="fas fa-plus" aria-hidden="true"></i> {{ __('admin.dashboard.new_offer') }}</a>
        @else
            <p class="muted" style="margin:0">{{ __('admin.dashboard.recruitment_locked') }}</p>
        @endif
    </div>
        <div class="card health">
            <div class="card-title" style="margin:0">{{ __('admin.dashboard.health') }}</div>
            <div class="health-items">
                <span><i class="fab fa-telegram-plane" aria-hidden="true"></i> {{ __('admin.dashboard.telegram') }}
                    @if ($telegram['locked'])<span class="pill pill-amber">{{ __('admin.dashboard.telegram_locked') }}</span>
                    @elseif ($telegram['configured'] && ! $telegram['enabled'])<span class="pill pill-gray">{{ __('admin.dashboard.telegram_off') }}</span>
                    @elseif ($telegram['configured'])<span class="pill pill-green">{{ __('admin.dashboard.telegram_active') }}</span>
                    @else<span class="pill pill-red">{{ __('admin.dashboard.telegram_missing') }}</span>@endif
                </span>
                <span><i class="fas fa-lock" aria-hidden="true"></i> {{ __('admin.dashboard.demo_modules') }}
                    @if ($lockedFeatures->isEmpty())<span class="pill pill-green">{{ __('admin.dashboard.demo_none') }}</span>
                    @else<span class="pill pill-amber" title="{{ $lockedFeatures->implode(', ') }}">{{ __('admin.dashboard.demo_locked', ['count' => $lockedFeatures->count()]) }}</span>@endif
                </span>
            </div>
            @if (! $telegram['configured'] && ! $telegram['locked'])
                <p class="tg-help">{{ __('admin.dashboard.telegram_help') }} @can('manage-configuration')<a href="{{ route('admin.settings.telegram.edit') }}"><u>{{ __('admin.dashboard.telegram_configure') }}</u></a>@endcan</p>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')<script src="{{ asset('js/charts.js') }}?v=2"></script>@endpush
