@extends('layouts.admin')
@section('title', __('admin.layout.dashboard'))

@section('content')
<div class="page-head">
    <div><h1>{{ __('admin.dashboard.hello', ['name' => auth()->user()->name]) }}</h1><p class="muted" style="margin:4px 0 0">{{ __('admin.dashboard.intro') }}</p></div>
    <div class="quick-actions">
        @if ($features['recruitment'])
            <a data-drawer-link href="{{ route('admin.job-offers.create') }}" class="btn btn-dark">{{ __('admin.dashboard.publish_offer') }}</a>
        @endif
        @if ($features['orders'])
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="btn btn-primary">{{ __('admin.dashboard.process_orders') }}</a>
        @endif
    </div>
</div>

{{-- À traiter --}}
<div class="stats">
    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" @class(['card stat stat-link', 'stat-alert' => $todo['orders_late'] || $todo['orders_emergency']])>
        <span class="ic" style="background:var(--tint-amber)"><i class="fas fa-hourglass-half" aria-hidden="true"></i></span>
        <div>
            <div class="val">{{ $todo['orders_pending'] }}</div>
            <div class="lbl">{{ __('admin.dashboard.orders_pending') }}</div>
            @if ($todo['orders_emergency'] || $todo['orders_late'])
                <div class="stat-sub">
                    @if ($todo['orders_emergency'])<span class="pill pill-red"><i class="fas fa-bolt" aria-hidden="true"></i> {{ __('admin.dashboard.emergencies', ['count' => $todo['orders_emergency']]) }}</span>@endif
                    @if ($todo['orders_late'])<span class="pill pill-amber">{{ __('admin.dashboard.late', ['count' => $todo['orders_late']]) }}</span>@endif
                </div>
            @endif
        </div>
    </a>
    <a href="{{ route('admin.messages.index') }}" @class(['card stat stat-link', 'stat-alert' => $todo['messages_unread']])>
        <span class="ic" style="background:var(--tint-blue)"><i class="fas fa-envelope" aria-hidden="true"></i></span>
        <div><div class="val">{{ $todo['messages_unread'] }}</div><div class="lbl">{{ __('admin.dashboard.messages_unread') }}</div></div>
    </a>
    <a href="{{ route('admin.applications.index') }}" @class(['card stat stat-link', 'stat-alert' => $todo['applications_new']])>
        <span class="ic" style="background:var(--tint-red)"><i class="fas fa-file-alt" aria-hidden="true"></i></span>
        <div><div class="val">{{ $todo['applications_new'] }}</div><div class="lbl">{{ __('admin.dashboard.applications_new') }}</div></div>
    </a>
    <a href="{{ route('admin.job-offers.index') }}" class="card stat stat-link">
        <span class="ic" style="background:var(--tint-green)"><i class="fas fa-briefcase" aria-hidden="true"></i></span>
        <div><div class="val">{{ $todo['offers_open'] }}</div><div class="lbl">{{ __('admin.dashboard.offers_open') }}</div></div>
    </a>
</div>

<div class="grid-2">
    <div class="card" style="padding:0">
        <div class="card-title" style="padding:20px 20px 0">
            {{ __('admin.dashboard.inbox_title') }}
            <span class="muted" style="font-size:.8rem;font-weight:600">{{ __('admin.dashboard.inbox_count', ['count' => $inbox->count()]) }}</span>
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
                <div class="inbox-empty"><i class="fas fa-check-circle" aria-hidden="true"></i> {{ __('admin.dashboard.inbox_empty') }}</div>
            @endforelse
        </div>
    </div>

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
                    <p class="muted" style="margin:0 0 12px">{{ __('admin.dashboard.no_offers') }}</p>
                @endforelse
            </div>
            <a data-drawer-link href="{{ route('admin.job-offers.create') }}" class="btn btn-light btn-sm" style="margin-top:12px">{{ __('admin.dashboard.new_offer') }}</a>
        @else
            <p class="muted" style="margin:0">{{ __('admin.dashboard.recruitment_locked') }}</p>
        @endif
    </div>
</div>

{{-- Activité --}}
<div class="stats">
    <div class="card stat"><span class="ic" style="background:var(--tint-red)"><i class="fas fa-clipboard-list" aria-hidden="true"></i></span><div><div class="val">{{ $activity['orders_month'] }}</div><div class="lbl">{{ __('admin.dashboard.orders_month', ['total' => $activity['orders_total']]) }}</div></div></div>
    <div class="card stat"><span class="ic" style="background:var(--tint-violet)"><i class="fas fa-wrench" aria-hidden="true"></i></span><div><div class="val">{{ $todo['orders_in_progress'] }}</div><div class="lbl">{{ __('admin.dashboard.in_progress') }}</div></div></div>
    <div class="card stat"><span class="ic" style="background:var(--tint-green)"><i class="fas fa-coins" aria-hidden="true"></i></span><div><div class="val">{{ \App\Support\Money::fcfa($activity['revenue_month']) }}</div><div class="lbl">{{ __('admin.dashboard.revenue', ['total' => \App\Support\Money::fcfa($activity['revenue'])]) }}</div></div></div>
    <a href="{{ route('admin.analytics') }}" class="card stat stat-link"><span class="ic" style="background:var(--tint-blue)"><i class="fas fa-chart-line" aria-hidden="true"></i></span><div><div class="val" style="font-size:1.2rem">{{ __('admin.dashboard.analytics_title') }}</div><div class="lbl">{{ __('admin.dashboard.analytics_text') }}</div></div></a>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-title">{{ __('admin.dashboard.chart_title') }}</div>
        @php $max = max(1, $chart->max('value')); @endphp
        <div class="chart">
            @foreach ($chart as $point)
                <div class="col">
                    <div class="bar" style="height: {{ max(2, $point['value'] / $max * 85) }}%">@if ($point['value'])<span>{{ $point['value'] }}</span>@endif</div>
                    <div class="lbl">{{ $point['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="card">
        <div class="card-title">{{ __('admin.dashboard.status_title') }}</div>
        @php
            $colors = ['pending' => 'var(--amber)', 'assigned' => 'var(--blue)', 'in_progress' => '#8b5cf6', 'completed' => 'var(--green)', 'cancelled' => '#a0a8ba'];
            $total = max(1, $activity['orders_total']);
        @endphp
        <div class="status-list">
            @foreach (array_keys(\App\Models\Order::STATUSES) as $key)
                @php $n = $statusCounts[$key] ?? 0; @endphp
                <a href="{{ route('admin.orders.index', ['status' => $key]) }}" class="row">
                    <span>{{ __('common.orders.statuses.'.$key) }}</span><b>{{ $n }}</b>
                    <div class="track"><div class="fill" style="width: {{ $n / $total * 100 }}%; background: {{ $colors[$key] }}"></div></div>
                </a>
            @endforeach
        </div>
    </div>
</div>

{{-- État du site --}}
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
@endsection
