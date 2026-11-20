@extends('layouts.admin')
@section('title', 'Tableau de bord')

@section('content')
<div class="page-head">
    <div><h1>Bonjour {{ auth()->user()->name }} 👋</h1><p class="muted" style="margin:4px 0 0">Le centre de contrôle de CAMER AUTO KEY : ce qui attend une action, puis l’activité.</p></div>
    <div class="quick-actions">
        @if ($features['recruitment'])
            <a href="{{ route('admin.job-offers.create') }}" class="btn btn-dark">＋ Publier une offre</a>
        @endif
        @if ($features['orders'])
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="btn btn-primary">Traiter les demandes</a>
        @endif
    </div>
</div>

{{-- À traiter --}}
<div class="stats">
    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" @class(['card stat stat-link', 'stat-alert' => $todo['orders_late'] || $todo['orders_emergency']])>
        <span class="ic" style="background:#fff4e0">⏳</span>
        <div>
            <div class="val">{{ $todo['orders_pending'] }}</div>
            <div class="lbl">Demandes en attente</div>
            @if ($todo['orders_emergency'] || $todo['orders_late'])
                <div class="stat-sub">
                    @if ($todo['orders_emergency'])<span class="pill pill-red">⚡ {{ $todo['orders_emergency'] }} urgence(s)</span>@endif
                    @if ($todo['orders_late'])<span class="pill pill-amber">{{ $todo['orders_late'] }} depuis +24 h</span>@endif
                </div>
            @endif
        </div>
    </a>
    <a href="{{ route('admin.messages.index') }}" @class(['card stat stat-link', 'stat-alert' => $todo['messages_unread']])>
        <span class="ic" style="background:#e6eeff">✉️</span>
        <div><div class="val">{{ $todo['messages_unread'] }}</div><div class="lbl">Messages non lus</div></div>
    </a>
    <a href="{{ route('admin.applications.index') }}" @class(['card stat stat-link', 'stat-alert' => $todo['applications_new']])>
        <span class="ic" style="background:#fdecec">📄</span>
        <div><div class="val">{{ $todo['applications_new'] }}</div><div class="lbl">Nouvelles candidatures</div></div>
    </a>
    <a href="{{ route('admin.job-offers.index') }}" class="card stat stat-link">
        <span class="ic" style="background:#e8f7ee">💼</span>
        <div><div class="val">{{ $todo['offers_open'] }}</div><div class="lbl">Offres d’emploi en ligne</div></div>
    </a>
</div>

<div class="grid-2">
    <div class="card" style="padding:0">
        <div class="card-title" style="padding:20px 20px 0">
            À traiter maintenant
            <span class="muted" style="font-size:.8rem;font-weight:600">{{ $inbox->count() }} élément(s)</span>
        </div>
        <div class="inbox">
            @forelse ($inbox as $item)
                <a href="{{ $item['url'] }}" class="inbox-row">
                    <span class="inbox-ic">{{ $item['icon'] }}</span>
                    <div class="inbox-body">
                        <div class="inbox-top">
                            <span class="pill pill-gray">{{ $item['kind'] }}</span>
                            @if ($item['flag'])<span class="pill {{ $item['flag'] === 'Urgence' ? 'pill-red' : 'pill-amber' }}">{{ $item['flag'] }}</span>@endif
                            <b class="inbox-title">{{ $item['title'] }}</b>
                        </div>
                        @if ($item['subtitle'] !== '')<div class="inbox-sub">{{ $item['subtitle'] }}</div>@endif
                    </div>
                    <span class="inbox-at" title="{{ $item['at']->format('d/m/Y H:i') }}">{{ $item['at']->diffForHumans(short: true) }}</span>
                </a>
            @empty
                <div class="inbox-empty">✔ Rien en attente : toutes les demandes, messages et candidatures ont été traités.</div>
            @endforelse
        </div>
    </div>

    <div class="card">
        <div class="card-title">
            Recrutement
            @if ($recruitment)<a href="{{ route('admin.job-offers.index') }}" class="btn btn-light btn-sm">Gérer</a>@endif
        </div>
        @if ($recruitment)
            @if ($recruitment['closing_soon'] || $recruitment['expired_published'] || $recruitment['drafts'])
                <div class="recruit-alerts">
                    @if ($recruitment['closing_soon'])<span class="pill pill-amber">{{ $recruitment['closing_soon'] }} offre(s) clôturent sous 7 jours</span>@endif
                    @if ($recruitment['expired_published'])<span class="pill pill-red">{{ $recruitment['expired_published'] }} offre(s) expirée(s)</span>@endif
                    @if ($recruitment['drafts'])<span class="pill pill-gray">{{ $recruitment['drafts'] }} brouillon(s)</span>@endif
                </div>
            @endif
            <div class="offer-list">
                @forelse ($recruitment['offers'] as $offer)
                    <a href="{{ route('admin.applications.index', ['offre' => $offer->id]) }}" class="offer-row">
                        <div class="offer-main">
                            <b>{{ $offer->title }}</b>
                            <div class="muted" style="font-size:.78rem">{{ $offer->companyLabel() }} · {{ $offer->closes_at ? 'jusqu’au '.$offer->closes_at->format('d/m') : 'sans date limite' }}</div>
                        </div>
                        <div class="offer-count">
                            <b>{{ $offer->applications_count }}</b>
                            @if ($offer->new_applications_count)<span class="pill pill-red">+{{ $offer->new_applications_count }}</span>@endif
                        </div>
                    </a>
                @empty
                    <p class="muted" style="margin:0 0 12px">Aucune offre en ligne : les candidats ne peuvent pas postuler.</p>
                @endforelse
            </div>
            <a href="{{ route('admin.job-offers.create') }}" class="btn btn-light btn-sm" style="margin-top:12px">＋ Nouvelle offre</a>
        @else
            <p class="muted" style="margin:0">L’espace recrutement n’est pas encore activé sur cette version.</p>
        @endif
    </div>
</div>

{{-- Activité --}}
<div class="stats">
    <div class="card stat"><span class="ic" style="background:#fdecec">🧾</span><div><div class="val">{{ $activity['orders_month'] }}</div><div class="lbl">Demandes ce mois · {{ $activity['orders_total'] }} au total</div></div></div>
    <div class="card stat"><span class="ic" style="background:#efe6ff">🔧</span><div><div class="val">{{ $todo['orders_in_progress'] }}</div><div class="lbl">Interventions attribuées ou en cours</div></div></div>
    <div class="card stat"><span class="ic" style="background:#e8f7ee">💶</span><div><div class="val">{{ \App\Support\Money::fcfa($activity['revenue_month']) }}</div><div class="lbl">CA ce mois · {{ \App\Support\Money::fcfa($activity['revenue']) }} au total</div></div></div>
    <a href="{{ route('admin.analytics') }}" class="card stat stat-link"><span class="ic" style="background:#e6eeff">📈</span><div><div class="val" style="font-size:1.2rem">Statistiques visiteurs</div><div class="lbl">Pays, pages vues, abandons du formulaire</div></div></a>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-title">Demandes reçues (14 derniers jours)</div>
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
        <div class="card-title">Répartition par statut</div>
        @php
            $colors = ['pending' => 'var(--amber)', 'assigned' => 'var(--blue)', 'in_progress' => '#8b5cf6', 'completed' => 'var(--green)', 'cancelled' => '#a0a8ba'];
            $total = max(1, $activity['orders_total']);
        @endphp
        <div class="status-list">
            @foreach (\App\Models\Order::STATUSES as $key => $label)
                @php $n = $statusCounts[$key] ?? 0; @endphp
                <a href="{{ route('admin.orders.index', ['status' => $key]) }}" class="row">
                    <span>{{ $label }}</span><b>{{ $n }}</b>
                    <div class="track"><div class="fill" style="width: {{ $n / $total * 100 }}%; background: {{ $colors[$key] }}"></div></div>
                </a>
            @endforeach
        </div>
    </div>
</div>

{{-- État du site --}}
<div class="card health">
    <div class="card-title" style="margin:0">État du site</div>
    <div class="health-items">
        <span>✈️ Notifications Telegram :
            @if ($telegram['locked'])<span class="pill pill-amber">démo, envois suspendus</span>
            @elseif ($telegram['configured'])<span class="pill pill-green">actives</span>
            @else<span class="pill pill-red">non configurées</span>@endif
        </span>
        <span>🔒 Modules en démo :
            @if ($lockedFeatures->isEmpty())<span class="pill pill-green">aucun, site complet</span>
            @else<span class="pill pill-amber" title="{{ $lockedFeatures->implode(', ') }}">{{ $lockedFeatures->count() }} verrouillé(s)</span>@endif
        </span>
    </div>
    @if (! $telegram['configured'] && ! $telegram['locked'])
        <p class="tg-help">Renseignez <code>TELEGRAM_BOT_TOKEN</code> et <code>TELEGRAM_CHAT_ID</code> dans l’environnement du serveur, puis redéployez, pour recevoir chaque demande, message et candidature sur Telegram.</p>
    @endif
</div>
@endsection
