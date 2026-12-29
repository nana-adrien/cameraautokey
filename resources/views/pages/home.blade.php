@extends('layouts.site')

@push('head')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.css">
@endpush

@php
    $tel = preg_replace('/\s+/', '', $settings['phone']);
    $step2Fields = ['customer_name', 'customer_phone', 'customer_email', 'address', 'district', 'city', 'notes'];
    $startStep = $errors->hasAny($step2Fields) ? 2 : 1;
    $v = fn ($name, $default = null) => old($name, $default);
    $keyIcons = [
        'simple' => '<svg viewBox="0 0 64 64" fill="none"><g transform="rotate(-26 32 32)" filter="url(#soft)"><path d="M26 27.5h30a4 4 0 0 1 4 4v2.5H51v5.5h-4v-5h-4v6.5h-4v-6.5h-4v5h-4v-5H26Z" fill="url(#metal)" stroke="#4a5a76" stroke-width="1.5" stroke-opacity=".55" stroke-linejoin="round"/><path d="M27 30.2h29" stroke="#fff" stroke-width="1.5" stroke-opacity=".8" stroke-linecap="round"/><path d="M17 21.5a11 11 0 1 0 0 22a11 11 0 0 0 0-22Zm0 6.4a4.6 4.6 0 1 1 0 9.2a4.6 4.6 0 0 1 0-9.2Z" fill="url(#metal)" stroke="#4a5a76" stroke-width="1.5" stroke-opacity=".55" fill-rule="evenodd"/><path d="M9.8 27.2a10 10 0 0 1 8.2-4" stroke="#fff" stroke-width="2.2" stroke-opacity=".8" stroke-linecap="round"/></g></svg>',
        'transponder' => '<svg viewBox="0 0 64 64" fill="none"><g filter="url(#soft)"><path d="M29 27.5h26a4 4 0 0 1 4 4v2.5H51.5V38h-4.2v-4H43v4.8h-4.2V38H35v-3.5H29Z" fill="url(#metal)" stroke="#4a5a76" stroke-width="1.5" stroke-opacity=".55" stroke-linejoin="round"/><path d="M30 30h26.5" stroke="#fff" stroke-opacity=".75" stroke-width="1.4" stroke-linecap="round"/><rect x="5" y="15.5" width="26" height="31" rx="11" fill="url(#plastic)" stroke="#0b1322" stroke-opacity=".6" stroke-width="1.4"/><rect x="8.8" y="19.3" width="18.4" height="23.4" rx="8" fill="none" stroke="#fff" stroke-opacity=".13" stroke-width="1.4"/><circle cx="12.5" cy="22.5" r="3" fill="#0b1322" stroke="url(#chrome)" stroke-width="2"/><rect x="16.5" y="33.5" width="8" height="5.4" rx="1.3" fill="url(#gold)" stroke="#8a6b2c" stroke-opacity=".55" stroke-width=".9"/><path d="M8 34.6h20" stroke="#000" stroke-opacity=".22" stroke-width="1.1"/><path d="M8 22.5c1.7-3 4.2-4.7 7.4-5.1" stroke="#fff" stroke-opacity=".2" stroke-width="2.6" stroke-linecap="round"/></g></svg>',
        'remote' => '<svg viewBox="0 0 64 64" fill="none"><g filter="url(#soft)"><path d="M27.5 41h9.5v12.5h4v4h-4v3h-9.5z" fill="url(#metal)" stroke="#4a5a76" stroke-opacity=".55" stroke-width="1.4" stroke-linejoin="round"/><path d="M29.2 43h7" stroke="#fff" stroke-opacity=".75" stroke-width="1.3" stroke-linecap="round"/><rect x="16.5" y="4.5" width="31" height="37" rx="10" fill="url(#plastic)" stroke="#0b1322" stroke-opacity=".6" stroke-width="1.4"/><rect x="20" y="8" width="24" height="30" rx="7" fill="none" stroke="#fff" stroke-opacity=".12" stroke-width="1.4"/><circle cx="32" cy="10.5" r="2.6" fill="#0b1322" stroke="url(#chrome)" stroke-width="1.8"/><circle cx="23" cy="13" r="1.4" fill="#e2493f"/><rect x="22.5" y="17.5" width="19" height="7.2" rx="3.6" fill="#0b1526" stroke="#fff" stroke-opacity=".09"/><rect x="22.5" y="26.4" width="19" height="7.2" rx="3.6" fill="#0b1526" stroke="#fff" stroke-opacity=".09"/><rect x="22.5" y="35.3" width="19" height="7.2" rx="3.6" fill="url(#red)" stroke="#7d0f15" stroke-opacity=".6"/><path d="M29.5 21.6v-1.6a2.5 2.5 0 0 1 5 0v1.6M28.8 21.6h6.4v3.6h-6.4z" stroke="#e8eef7" stroke-width="1.4" stroke-linejoin="round"/><path d="M28.8 30.5h6.4v3.6h-6.4zM29.5 30.7v-1.5a2.4 2.4 0 0 1 4.3-1.2" stroke="#e8eef7" stroke-width="1.4" stroke-linejoin="round"/><path d="M30 39.5h4l-2-2.4z" fill="#fff" fill-opacity=".9"/></g></svg>',
        'smart' => '<svg viewBox="0 0 64 64" fill="none"><g filter="url(#soft)"><path d="M32 4.5c13 0 22 8.4 22 20.2 0 11.4-6.6 17.4-11.3 22.1l-2.4 2.4H23.7l-2.4-2.4C16.6 42.1 10 36.1 10 24.7 10 12.9 19 4.5 32 4.5Z" fill="url(#plastic2)" stroke="#0b1322" stroke-opacity=".55" stroke-width="1.4"/><path d="M20 15c3-4.6 7-7 12-7.4" stroke="#fff" stroke-opacity=".2" stroke-width="3.8" stroke-linecap="round"/><path d="M16.5 31.5c1.8 5.2 5 9 9.2 12.2" stroke="#fff" stroke-opacity=".08" stroke-width="2.8" stroke-linecap="round"/><rect x="20" y="21.5" width="7.4" height="10" rx="2.4" fill="#152238" stroke="#fff" stroke-opacity=".22"/><rect x="28.3" y="21.5" width="7.4" height="10" rx="2.4" fill="#152238" stroke="#fff" stroke-opacity=".22"/><rect x="36.6" y="21.5" width="7.4" height="10" rx="2.4" fill="url(#red)" stroke="#7d0f15" stroke-opacity=".6"/><path d="M22.3 26.3v-1.5a1.9 1.9 0 0 1 3.8 0v1.5M21.6 26.3h5.2v3.2h-5.2z" stroke="#e8eef7" stroke-width="1.3" stroke-linejoin="round"/><path d="M30.6 26.3v-1.5a1.9 1.9 0 0 1 3.8 0v1.5M29.9 26.3H35v3.2h-5.1z" stroke="#e8eef7" stroke-width="1.3" stroke-linejoin="round"/><circle cx="40.3" cy="26.5" r="1.4" fill="#fff" fill-opacity=".9"/><circle cx="32" cy="51" r="5.2" fill="none" stroke="url(#chrome)" stroke-width="3.2"/><circle cx="32" cy="51" r="1.8" fill="#0b1322"/></g></svg>',
        'card' => '<svg viewBox="0 0 64 64" fill="none"><g filter="url(#soft)"><rect x="4" y="15" width="56" height="34" rx="7" fill="url(#card)" stroke="#8fa0b7" stroke-width="1.3"/><path d="M4 23.5V22a7 7 0 0 1 7-7h42a7 7 0 0 1 7 7v1.5Z" fill="url(#plastic)"/><rect x="4" y="23.5" width="56" height="2.6" fill="url(#red)"/><rect x="8.5" y="29" width="18" height="12" rx="3" fill="#1a2f5e" stroke="#0b1322" stroke-opacity=".4"/><rect x="8.5" y="30.7" width="18" height="1.8" fill="#fff" fill-opacity=".14"/><path d="M11.8 35.5v-1.6a2.4 2.4 0 0 1 4.8 0v1.6M11 35.5h6.4v3.8H11z" stroke="#e8eef7" stroke-width="1.4" stroke-linejoin="round"/><path d="M20 35.5v-1.6a2.4 2.4 0 0 1 4.8 0v1.6M19.2 35.5h6.4v3.8h-6.4z" stroke="#e8eef7" stroke-width="1.4" stroke-linejoin="round"/><circle cx="52" cy="19.5" r="2.5" fill="#0b1322" stroke="url(#chrome)" stroke-width="1.7"/><rect x="31" y="30.5" width="21" height="3.2" rx="1.6" fill="#c7d2e0" opacity=".9"/><rect x="31" y="36" width="15" height="3.2" rx="1.6" fill="#d8e0ec" opacity=".85"/><path d="M8.5 43.5h47" stroke="#9aa8bd" stroke-opacity=".35" stroke-width=".9"/></g></svg>',
    ];
    $keyGallery = [
        ['cles-toyota-tacoma.webp', __('home.gallery.captions.key_tacoma')],
        ['cles-acura-rdx.webp', __('home.gallery.captions.key_acura')],
        ['cles-nissan-juke.webp', __('home.gallery.captions.key_juke')],
        ['cles-toyota-tundra-blanc.webp', __('home.gallery.captions.key_tundra')],
        ['cles-toyota-interieur.webp', __('home.gallery.captions.key_toyota')],
        ['cle-toyota-tundra.webp', __('home.gallery.captions.key_spare')],
        ['atelier-camer-auto-key.webp', __('home.gallery.captions.key_ram')],
        ['cle-lexus.webp', __('home.gallery.captions.key_lexus')],
    ];
    $gallery = [
        ['facade-camer-auto-key.webp', __('home.gallery.captions.workshop_facade')],
        ['equipe-camer-auto-key.webp', __('home.gallery.captions.workshop_team')],
        ['taille-cle-condor.webp', __('home.gallery.captions.workshop_cut')],
        ['diagnostic-sur-tablette.webp', __('home.gallery.captions.workshop_diag')],
        ['mecanicien-sous-capot.webp', __('home.gallery.captions.workshop_hood')],
        ['installation-camera-360.webp', __('home.gallery.captions.workshop_camera')],
        ['f150-pont-elevateur.webp', __('home.gallery.captions.workshop_lift')],
        ['cour-atelier.webp', __('home.gallery.captions.workshop_yard')],
    ];
    $vehicleImages = ['auto' => 'voiture.svg', 'pl' => 'camion.svg', 'moto' => 'moto.svg'];
@endphp

@push('jsonld')
<script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::website()) !!}</script>
@endpush
@push('jsonld')
<script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::shop()) !!}</script>
@endpush

@section('content')
{{-- Dégradés et ombre partagés par les icônes de clés (SVG inline, viewBox 64) --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <defs>
        <linearGradient id="metal" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#f4f7fb"/><stop offset=".45" stop-color="#c9d4e2"/><stop offset="1" stop-color="#8d9bb0"/>
        </linearGradient>
        <linearGradient id="plastic" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#3a4a68"/><stop offset="1" stop-color="#141d30"/>
        </linearGradient>
        <linearGradient id="plastic2" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#61779b"/><stop offset="1" stop-color="#2b3a55"/>
        </linearGradient>
        <linearGradient id="chrome" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#ffffff"/><stop offset=".5" stop-color="#aeb9c9"/><stop offset="1" stop-color="#eef2f8"/>
        </linearGradient>
        <linearGradient id="red" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#f25159"/><stop offset="1" stop-color="#b0171f"/>
        </linearGradient>
        <linearGradient id="card" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#dde5f0"/>
        </linearGradient>
        <linearGradient id="gold" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#e6c97a"/><stop offset="1" stop-color="#b98f3a"/>
        </linearGradient>
        <filter id="soft" x="-25%" y="-25%" width="150%" height="150%">
            <feDropShadow dx="0" dy="1.3" stdDeviation="1.3" flood-color="#0f1c3a" flood-opacity=".3"/>
        </filter>
    </defs>
</svg>
{{-- ─── HERO ─── --}}
<section class="hero-section">
    <div class="hero-slider" aria-hidden="true">
        @foreach ([
            ['cles-toyota-tacoma.webp', '62% 58%'],
            ['taille-cle-atelier.webp?v=2', '50% 45%'],
            ['cles-toyota-interieur.webp', '55% 50%'],
            ['taille-cle-condor.webp', '60% 40%'],
            ['cles-toyota-tundra-blanc.webp', '50% 55%'],
        ] as $i => [$photo, $pos])
            <div @class(['hero-slide', 'active' => $i === 0])>
                <img class="hero-slide-img" src="{{ asset('images/photos/'.$photo) }}" alt="" style="object-position:{{ $pos }}" @if ($i) loading="lazy" @else fetchpriority="high" @endif>
            </div>
        @endforeach
    </div>
    <div class="hero-bg"></div>
    <div class="hero-content">
        <h1>{{ $settings['hero_title'] }}<br>{!! __('home.hero.title_suffix') !!}</h1>
        <p>{!! __('home.hero.intro') !!}<br>{{ $settings['hero_subtitle'] }}</p>
        <div class="hero-actions">
            <a href="#form-area" class="hero-cta"><i class="fas fa-key"></i> {{ __('home.hero.cta') }}</a>
            @if ($settings['whatsapp'])
                <a href="https://wa.me/{{ $settings['whatsapp'] }}" class="hero-cta hero-cta-ghost" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> {{ __('home.hero.whatsapp') }}</a>
            @endif
        </div>
        <div class="hero-badges">
            <span class="hbadge"><i class="fas fa-key"></i> {{ __('home.hero.badges.0') }}</span>
            <span class="hbadge"><i class="fas fa-cut"></i> {!! __('home.hero.badges.1') !!}</span>
            <span class="hbadge"><i class="fas fa-car"></i> {{ __('home.hero.badges.2') }}</span>
            <span class="hbadge"><i class="fas fa-shield-alt"></i> {{ __('home.hero.badges.3') }}</span>
            <span class="hbadge"><i class="fas fa-mobile-alt"></i> {!! __('home.hero.badges.4') !!}</span>
        </div>
    </div>
</section>

{{-- ─── TYPES DE CLÉS ─── --}}
<section class="keys-band" aria-labelledby="keys-band-title">
    <div class="container">
        <div class="keys-band-head">
            <h2 id="keys-band-title">{!! __('home.keys.title') !!}</h2>
            <p>{{ __('home.keys.subtitle') }}</p>
        </div>
        <div class="keys-band-grid">
            <a href="{{ route('services.show', 'reparation-telecommande-voiture') }}" class="key-type-card is-featured">
                <span class="key-type-icon"><svg viewBox="0 0 64 64" fill="none"><g filter="url(#soft)"><g transform="translate(3.5 0) rotate(32 50 48)"><rect x="47.5" y="33" width="5" height="15" rx="1.8" fill="url(#metal)" stroke="#4a5a76" stroke-opacity=".55" stroke-width="1.2"/><rect x="45" y="46" width="10" height="11" rx="3.2" fill="url(#red)" stroke="#7d0f15" stroke-opacity=".6" stroke-width="1.2"/><path d="M48 49.5h4" stroke="#fff" stroke-opacity=".5" stroke-width="1.2" stroke-linecap="round"/></g><rect x="14.5" y="5" width="34" height="41" rx="10" fill="url(#plastic)" stroke="#0b1322" stroke-opacity=".6" stroke-width="1.4"/><rect x="18" y="8.5" width="27" height="34" rx="7" fill="none" stroke="#fff" stroke-opacity=".12" stroke-width="1.4"/><circle cx="32" cy="10.5" r="2.6" fill="#0b1322" stroke="url(#chrome)" stroke-width="1.8"/><circle cx="23" cy="13" r="1.4" fill="#e2493f"/><rect x="21" y="18" width="17" height="6.6" rx="3.3" fill="#0b1526" stroke="#fff" stroke-opacity=".14"/><rect x="21" y="26.5" width="17" height="6.6" rx="3.3" fill="#0b1526" stroke="#fff" stroke-opacity=".14"/><path d="M45.5 8l-5.5 9 4.5 6.5-6 8 3 10" stroke="#e2493f" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M46.3 8.4l-5.5 9 4.5 6.5-6 8 3 10" stroke="#fff" stroke-opacity=".22" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round"/></g></svg></span>
                <b>{{ __('home.keys.repair_title') }}</b>
                <small>{{ __('home.keys.repair_hint') }}</small>
                <span class="key-type-price">{{ \App\Support\Pricing::rangeLabel($pricing['shell_repair']) }}<small>{{ __('home.keys.per_key') }}</small></span>
            </a>
            @foreach ($pricing['key_types'] as $key => $opt)
                <a href="#form-area" class="key-type-card" data-preselect-key="{{ $key }}">
                    <span class="key-type-icon">{!! $keyIcons[$key] !!}</span>
                    <b>{{ $opt['label'] }}</b>
                    <small>{{ $opt['hint'] }}</small>
                    <span class="key-type-price">{{ \App\Support\Pricing::rangeLabel($opt) }}<small>{{ __('home.keys.per_model') }}</small></span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ─── BARRE D'ÉTAPES ─── --}}
<nav class="step-bar" id="commande" aria-label="{{ __('home.steps.aria') }}">
    <div class="step-tab active" data-tab="1"><span class="sn">1</span><span class="sl">{{ __('home.steps.key') }}</span></div>
    <div class="step-tab step-future" data-tab="2"><span class="sn">2</span><span class="sl">{{ __('home.steps.address') }}</span></div>
    <div class="step-tab step-future" data-tab="3"><span class="sn">3</span><span class="sl">{{ __('home.steps.check') }}</span></div>
    <div class="step-tab step-future" data-tab="4"><span class="sn">4</span><span class="sl">{{ __('home.steps.sent') }}</span></div>
</nav>

<form method="POST" action="{{ route('orders.store') }}" id="order-form" data-start-step="{{ $startStep }}" data-track-form="order" novalidate>
    @csrf
    <div class="page-wrap" id="form-area">
        <div class="form-col">
            @if ($errors->any())
                <div class="flash-error">
                    <b>{{ __('home.form.errors_title') }}</b>
                    <ul style="margin:6px 0 0 18px">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            {{-- ═════════ ÉTAPE 1 : CONFIGURATION ═════════ --}}
            <div class="step-panel" data-step="1">
                <div class="sc">
                    <div class="sc-head"><span class="sc-num ico">ℹ️</span><div><h2>{{ __('home.form.how_title') }}</h2><p>{{ __('home.form.how_sub') }}</p></div></div>
                    <div class="sc-body">
                        <div class="how-it-works-grid">
                            <div class="hiw-card"><span class="hiw-icon"><i class="far fa-calendar-check"></i></span><div><div class="hiw-title">{{ __('home.form.how_1_title') }}</div><div class="hiw-desc">{!! __('home.form.how_1_text') !!}</div></div></div>
                            <div class="hiw-card"><span class="hiw-icon"><i class="fas fa-user-friends"></i></span><div><div class="hiw-title">{{ __('home.form.how_2_title') }}</div><div class="hiw-desc">{!! __('home.form.how_2_text') !!}</div></div></div>
                            <div class="hiw-card"><span class="hiw-icon"><i class="fas fa-tools"></i></span><div><div class="hiw-title">{{ __('home.form.how_3_title') }}</div><div class="hiw-desc">{{ __('home.form.how_3_text') }}</div></div></div>
                            <div class="hiw-card"><span class="hiw-icon"><i class="far fa-check-circle"></i></span><div><div class="hiw-title">{{ __('home.form.how_4_title') }}</div><div class="hiw-desc">{!! __('home.form.how_4_text') !!}</div></div></div>
                        </div>
                    </div>
                </div>

                <div class="sc" data-section="vehicle_type">
                    <div class="sc-head"><span class="sc-num">1</span><div><h3>{{ __('home.form.vehicle_title') }}</h3><p>{{ __('home.form.vehicle_sub') }}</p></div></div>
                    <div class="sc-body">
                        <div class="veh-cards">
                            @foreach ($pricing['vehicle_types'] as $key => $opt)
                                <label class="veh-card" data-group="vehicle_type">
                                    <input class="dkp-hidden-input" type="radio" name="vehicle_type" value="{{ $key }}" @checked($v('vehicle_type') === $key)>
                                    <div class="veh-icon-wrap"><img src="{{ asset('images/vehicles/'.$vehicleImages[$key]) }}" alt="" width="140" height="70"></div>
                                    <div class="veh-sel-dot"></div>
                                    <div class="veh-name">{{ $opt['label'] }}</div>
                                    <div class="veh-sub">{{ $opt['hint'] }}</div>
                                </label>
                            @endforeach
                        </div>
                        <div class="section-error"></div>
                    </div>
                </div>

                <div class="sc" data-section="need">
                    <div class="sc-head"><span class="sc-num">2</span><div><h3>{{ __('home.form.need_title') }}</h3></div></div>
                    <div class="sc-body">
                        <div class="opt-list">
                            @foreach ($pricing['needs'] as $key => $opt)
                                <label class="opt-row" data-group="need">
                                    <input class="dkp-hidden-input" type="radio" name="need" value="{{ $key }}" @checked($v('need') === $key)>
                                    <span class="opt-radio"></span>
                                    <span class="opt-content"><span class="opt-name">{{ $opt['label'] }}</span><span class="opt-desc" style="display:block">{{ $opt['hint'] }}</span></span>
                                </label>
                            @endforeach
                        </div>
                        <div class="section-error"></div>
                    </div>
                </div>

                <div class="sc" data-section="key_type">
                    <div class="sc-head"><span class="sc-num">3</span><div><h3>{{ __('home.form.key_title') }}</h3><p>{{ __('home.form.key_sub') }}</p></div></div>
                    <div class="sc-body">
                        <div class="key-grid">
                            @foreach ($pricing['key_types'] as $key => $opt)
                                <label class="key-card" data-group="key_type">
                                    <input class="dkp-hidden-input" type="radio" name="key_type" value="{{ $key }}" @checked($v('key_type') === $key)>
                                    <span class="kchk">✓</span>
                                    <span class="key-svg-wrap">{!! $keyIcons[$key] !!}</span>
                                    <span class="key-name-row">
                                        <span class="key-name">{{ $opt['label'] }}</span>
                                        <span class="key-help" tabindex="0">?<span class="key-tooltip">{{ $opt['tooltip'] ?? $opt['hint'] }}</span></span>
                                    </span>
                                    <span class="key-desc">({{ $opt['hint'] }})</span>
                                </label>
                            @endforeach
                        </div>
                        <div class="section-error"></div>
                    </div>
                </div>

                <div class="sc" data-section="desired_key">
                    <div class="sc-head"><span class="sc-num">4</span><div><h3>{{ __('home.form.desired_title') }}</h3><p>{{ __('home.form.desired_sub') }}</p></div></div>
                    <div class="sc-body">
                        <div class="opt-list">
                            @foreach ($pricing['desired_keys'] as $key => $opt)
                                <label class="opt-row" data-group="desired_key">
                                    <input class="dkp-hidden-input" type="radio" name="desired_key" value="{{ $key }}" @checked($v('desired_key', 'generic') === $key)>
                                    <span class="opt-radio"></span>
                                    <span class="opt-content"><span class="opt-name">{{ $opt['label'] }}</span>@if ($key === 'generic')<span class="opt-rec">{{ __('home.form.recommended') }}</span>@endif<span class="opt-desc" style="display:block">({{ $opt['hint'] }})</span></span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="sc" data-section="quantity">
                    <div class="sc-head"><span class="sc-num">5</span><div><h3>{{ __('home.form.qty_title') }}</h3><p>{{ __('home.form.qty_sub', ['discount' => $pricing['second_key_discount'] * 100]) }}</p></div></div>
                    <div class="sc-body">
                        <div class="count-grid">
                            <label class="count-card" data-group="quantity">
                                <input class="dkp-hidden-input" type="radio" name="quantity" value="1" @checked((string) $v('quantity', '1') === '1')>
                                <span class="kchk">✓</span><div class="count-big">1</div><div class="count-lbl">{{ __('home.form.qty_one') }}</div>
                            </label>
                            <label class="count-card" data-group="quantity">
                                <input class="dkp-hidden-input" type="radio" name="quantity" value="2" @checked((string) $v('quantity') === '2')>
                                <span class="kchk">✓</span><div class="count-big">2</div><div class="count-lbl">{{ __('home.form.qty_two') }}</div>
                                <span class="count-badge">{{ __('home.form.qty_badge', ['discount' => $pricing['second_key_discount'] * 100]) }}</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="sc">
                    <div class="sc-head"><span class="sc-num">6</span><div><h3>{{ __('home.form.warranty_title') }} <span class="sc-tag">{{ __('home.form.optional') }}</span></h3><p>{{ __('home.form.warranty_sub') }}</p></div></div>
                    <div class="sc-body">
                        <div class="gar-incl"><i class="fas fa-shield-alt"></i> {{ __('home.form.warranty_included') }}</div>
                        <label class="tog-row" data-toggle>
                            <input class="dkp-hidden-input" type="checkbox" name="warranty_extension" value="1" @checked($v('warranty_extension'))>
                            <span class="tog-sw"><span class="tog-knob"></span></span>
                            <span class="tog-txt"><span class="tog-name" style="display:block">{{ __('home.form.warranty_toggle') }}</span><span class="tog-desc" style="display:block">{{ __('home.form.warranty_toggle_desc') }}</span></span>
                        </label>
                    </div>
                </div>

                <div class="sc">
                    <div class="sc-head"><span class="sc-num">7</span><div><h3>{{ __('home.form.delay_title') }} <span class="sc-tag">{{ __('home.form.optional') }}</span></h3></div></div>
                    <div class="sc-body">
                        <label class="tog-row" data-toggle>
                            <input class="dkp-hidden-input" type="checkbox" name="emergency" value="1" @checked($v('emergency'))>
                            <span class="tog-sw"><span class="tog-knob"></span></span>
                            <span class="tog-txt"><span class="tog-name" style="display:block">{{ __('home.form.delay_toggle') }}</span><span class="tog-desc" style="display:block">{{ __('home.form.delay_toggle_desc') }}</span></span>
                        </label>
                    </div>
                </div>

                <div class="sc" data-section="vehicle_info">
                    <div class="sc-head"><span class="sc-num">8</span><div><h3>{{ __('home.form.vehicle_info_title') }}</h3></div></div>
                    <div class="sc-body">
                        <div class="inp-row">
                            <div class="inp-wrap"><label class="inp-label" for="plate">{{ __('home.form.plate') }} <span class="req">*</span></label><input class="dkp-input" id="plate" name="plate" value="{{ $v('plate') }}" placeholder="LT 123 AB" autocomplete="off"></div>
                            <div class="inp-wrap"><label class="inp-label" for="brand_model">{{ __('home.form.brand_model') }} <span class="req">*</span></label><input class="dkp-input" id="brand_model" name="brand_model" value="{{ $v('brand_model') }}" placeholder="Toyota Corolla" list="brand-list"></div>
                            <div class="inp-wrap"><label class="inp-label" for="year">{{ __('home.form.year') }} <span class="req">*</span></label><input class="dkp-input" id="year" name="year" type="number" inputmode="numeric" min="1970" max="{{ now()->year + 1 }}" value="{{ $v('year') }}" placeholder="2022"></div>
                        </div>
                        <datalist id="city-list">@foreach (['Douala', 'Yaoundé', 'Bafoussam', 'Kribi', 'Limbé', 'Buea', 'Edéa', 'Bamenda', 'Garoua', 'Ngaoundéré', 'Bertoua', 'Ebolowa'] as $c)<option value="{{ $c }}">@endforeach</datalist>
                        <datalist id="district-list">@foreach (['Akwa', 'Bonanjo', 'Bonapriso', 'Bali', 'Deïdo', 'Bonabéri', 'Bonamoussadi', 'Makepe', 'Kotto', 'Logpom', 'Ndokoti', 'Bassa', 'PK14', 'Logbaba', 'New-Bell', 'Bastos', 'Mvan', 'Biyem-Assi', 'Omnisport', 'Nlongkak'] as $d)<option value="{{ $d }}">@endforeach</datalist>
                        <datalist id="brand-list">@foreach ($brands->flatten() as $b)<option value="{{ $b->name }}">@endforeach</datalist>
                        <div class="section-error"></div>
                    </div>
                </div>
            </div>

            {{-- ═════════ ÉTAPE 2 : LOCALISATION ═════════ --}}
            <div class="step-panel" data-step="2">
                <div class="sc" data-section="address">
                    <div class="sc-head"><span class="sc-num ico"><i class="fas fa-map-marker-alt"></i></span><div><h3>{{ __('home.form.address_title') }}</h3><p>{{ __('home.form.address_sub') }}</p></div></div>
                    <div class="sc-body">
                        <button type="button" class="geo-btn" id="geo-btn">
                            <span class="geo-icon">📍</span>
                            <span class="geo-title" style="display:block">{{ __('home.form.geo_title') }}</span>
                            <span class="geo-sub">{{ __('home.form.geo_sub') }}</span>
                        </button>
                        <div class="gps-status-msg" id="gps-msg" role="status"></div>
                        <div class="or-sep">{{ __('home.form.or') }}</div>
                        <div class="inp-row two">
                            <div class="inp-wrap full ac-wrap">
                                <label class="inp-label" for="address">{{ __('home.steps.address') }} <span class="req">*</span></label>
                                <input class="dkp-input" id="address" name="address" value="{{ $v('address') }}" placeholder="{{ __('home.form.address_ph') }}" autocomplete="street-address">
                                <div class="ac-list" id="ac-list"></div>
                            </div>
                            <div class="inp-wrap"><label class="inp-label" for="district">{{ __('home.form.district') }} <span class="req">*</span></label><input class="dkp-input" id="district" name="district" value="{{ $v('district') }}" placeholder="Akwa" list="district-list" autocomplete="address-level3"></div>
                            <div class="inp-wrap"><label class="inp-label" for="city">{{ __('home.form.city') }} <span class="req">*</span></label><input class="dkp-input" id="city" name="city" value="{{ $v('city') }}" placeholder="Douala" list="city-list" autocomplete="address-level2"></div>
                        </div>
                        <div class="section-error"></div>
                    </div>
                </div>
                <div class="sc" data-section="contact">
                    <div class="sc-head"><span class="sc-num ico"><i class="far fa-user"></i></span><div><h3>{{ __('home.form.contact_title') }}</h3><p>{{ __('home.form.contact_sub') }}</p></div></div>
                    <div class="sc-body">
                        <div class="inp-row two">
                            <div class="inp-wrap"><label class="inp-label" for="customer_name">{{ __('home.form.name') }} <span class="req">*</span></label><input class="dkp-input" id="customer_name" name="customer_name" value="{{ $v('customer_name') }}" autocomplete="name"></div>
                            <div class="inp-wrap"><label class="inp-label" for="customer_phone">{{ __('home.form.phone') }} <span class="req">*</span></label><input class="dkp-input" id="customer_phone" name="customer_phone" type="tel" value="{{ $v('customer_phone') }}" autocomplete="tel" placeholder="+237 6XX XX XX XX"></div>
                            <div class="inp-wrap full"><label class="inp-label" for="customer_email">{{ __('home.form.email') }} <span class="req">*</span></label><input class="dkp-input" id="customer_email" name="customer_email" type="email" value="{{ $v('customer_email') }}" autocomplete="email" placeholder="{{ __('home.form.email_ph') }}"></div>
                            <div class="inp-wrap full"><label class="inp-label" for="notes">{{ __('home.form.notes') }}</label><textarea class="dkp-textarea" id="notes" name="notes" rows="3" placeholder="{{ __('home.form.notes_ph') }}">{{ $v('notes') }}</textarea></div>
                        </div>
                        <div class="section-error"></div>
                    </div>
                </div>
            </div>

            {{-- ═════════ ÉTAPE 3 : VALIDATION ═════════ --}}
            <div class="step-panel" data-step="3">
                <div class="sc">
                    <div class="sc-head"><span class="sc-num ico"><i class="fas fa-car"></i></span><div><h3>{!! __('home.form.confirm_vehicle') !!}</h3></div></div>
                    <div class="sc-body"><div class="vinfo-grid" id="vinfo-vehicle"></div></div>
                </div>
                <div class="sc">
                    <div class="sc-head"><span class="sc-num ico"><i class="fas fa-map-marker-alt"></i></span><div><h3>{!! __('home.form.confirm_contact') !!}</h3></div></div>
                    <div class="sc-body"><div class="vinfo-grid" id="vinfo-contact"></div></div>
                </div>
                <div class="sc">
                    <div class="sc-head"><span class="sc-num ico"><i class="fas fa-file-invoice"></i></span><div><h3>{!! __('home.form.confirm_price') !!}</h3></div></div>
                    <div class="sc-body">
                        <div class="gar-incl" style="margin:0"><i class="fas fa-check-circle"></i> {{ __('home.form.pay_later') }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ─── COLONNE RÉCAPITULATIF ─── --}}
        <aside>
            <div class="sidebar-sticky">
                <div class="recap-wrap">
                    <div class="rh"><h3>{{ __('home.form.recap_title') }}</h3><span class="rc-badge" id="rc-count">0</span></div>
                    <div class="rb" id="recap">
                        <div class="recap-empty"><span class="recap-empty-icon">🔑</span>{!! __('home.form.recap_empty') !!}</div>
                    </div>
                </div>
                <label class="terms-box" id="terms-box">
                    <input type="checkbox" name="accept_terms" value="1" id="accept_terms" @checked($v('accept_terms'))>
                    <span>{!! __('home.form.terms', ['url' => route('terms')]) !!}</span>
                </label>
                <button type="button" class="btn-cta" id="btn-next">{{ __('home.form.next') }}</button>
                <button type="button" class="btn-back" id="btn-back" hidden>{{ __('home.form.back') }}</button>
                <button type="button" class="btn-clear-draft" id="btn-clear">{{ __('home.form.clear') }}</button>
                <div class="pay-row" aria-label="{{ __('home.form.payments_aria') }}">
                    <span class="pay-chip pay-om">Orange<br>Money</span>
                    <span class="pay-chip pay-momo">MTN<br>MoMo</span>
                    <span class="pay-chip">{{ __('home.form.cash') }}</span>
                    <span class="pay-chip"><i class="fab fa-cc-visa"></i></span>
                    <span class="pay-chip"><i class="fab fa-cc-mastercard"></i></span>
                </div>
                <div class="trust-list">
                    <span class="trust-item"><span class="tdot"></span>{{ __('home.form.trust.0') }}</span>
                    <span class="trust-item"><span class="tdot"></span>{{ __('home.form.trust.1') }}</span>
                    <span class="trust-item"><span class="tdot"></span>{{ __('home.form.trust.2') }}</span>
                    <span class="trust-item"><span class="tdot"></span>{{ __('home.form.trust.3') }}</span>
                    <span class="trust-item"><span class="tdot"></span>{{ __('home.form.trust.4') }}</span>
                </div>
            </div>
        </aside>
    </div>
</form>

{{-- ─── REFONTE DE CLÉS : NOTRE SPÉCIALITÉ ─── --}}
<section class="refonte-section" id="refonte-cles">
    <div class="container refonte-grid">
        <div class="refonte-media">
            <img src="{{ asset('images/photos/taille-cle-atelier.webp') }}?v=2" alt="{{ __('home.refonte.alt') }}" width="1024" height="506" loading="lazy">
            <div class="refonte-badge"><b>{{ __('home.refonte.badge_value') }}</b><span>{!! __('home.refonte.badge_text') !!}</span></div>
        </div>
        <div class="refonte-content">
            <span class="eyebrow"><i class="fas fa-key"></i> {{ __('home.refonte.eyebrow') }}</span>
            <h2>{{ __('home.refonte.title') }}</h2>
            <p>{!! __('home.refonte.intro') !!}</p>
            <ol class="refonte-steps">
                <li><span>1</span><div><b>{{ __('home.refonte.step_1') }}</b>{{ __('home.refonte.step_1_text') }}</div></li>
                <li><span>2</span><div><b>{{ __('home.refonte.step_2') }}</b>{{ __('home.refonte.step_2_text') }}</div></li>
                <li><span>3</span><div><b>{{ __('home.refonte.step_3') }}</b>{{ __('home.refonte.step_3_text') }}</div></li>
                <li><span>4</span><div><b>{!! __('home.refonte.step_4') !!}</b>{{ __('home.refonte.step_4_text') }}</div></li>
            </ol>
            <div class="refonte-stats">
                <div><b>100+</b><span>{{ __('home.refonte.stat_brands') }}</span></div>
                <div><b>{{ __('home.refonte.stat_keys_value') }}</b><span>{{ __('home.refonte.stat_keys') }}</span></div>
                <div><b>{{ __('home.refonte.stat_warranty_value') }}</b><span>{{ __('home.refonte.stat_warranty') }}</span></div>
            </div>
            <div class="hero-actions">
                <a href="#form-area" class="btn-red"><i class="fas fa-key"></i> {{ __('home.hero.cta') }}</a>
                <a href="tel:{{ preg_replace('/\s+/', '', $settings['phone']) }}" class="btn-outline"><i class="fas fa-phone-alt"></i> {{ $settings['phone'] }}</a>
            </div>
        </div>
    </div>
</section>

<section class="keys-gallery">
    <div class="container">
        <div class="section-title" style="margin-bottom:30px">
            <span class="sub-title">{{ __('home.gallery.keys_sub') }}</span>
            <h2 class="main-title">{{ __('home.gallery.keys_title') }}</h2>
        </div>
        <div class="gallery-grid">
            @foreach ($keyGallery as [$file, $caption])
                <button type="button" class="gallery-item" data-full="{{ asset('images/photos/'.$file) }}" data-caption="{{ $caption }}">
                    <img src="{{ asset('images/photos/thumbs/'.$file) }}" alt="{{ $caption }}" loading="lazy" width="800" height="600">
                    <span class="gallery-cap"><i class="fas fa-key"></i> {{ $caption }}</span>
                </button>
            @endforeach
        </div>
    </div>
</section>

{{-- ─── LOGOS DES MARQUES ─── --}}
<section class="brands-strip">
    <div class="container">
        <div class="brand-grid">
            @foreach ($brands->flatten()->sortByDesc(fn ($b) => (bool) $b->logoUrl()) as $brand)
                <x-brand-logo :brand="$brand" />
            @endforeach
        </div>
    </div>
</section>

{{-- ─── RÉALISATIONS ─── --}}
<section class="gallery-section">
    <div class="container">
        <div class="section-title">
            <span class="sub-title">{{ __('home.gallery.workshop_sub') }}</span>
            <h2 class="main-title">{{ __('home.gallery.workshop_title') }}</h2>
        </div>
        <div class="gallery-grid">
            @foreach ($gallery as [$file, $caption])
                <button type="button" class="gallery-item" data-full="{{ asset('images/photos/'.$file) }}" data-caption="{{ $caption }}">
                    <img src="{{ asset('images/photos/thumbs/'.$file) }}" alt="{{ $caption }}" loading="lazy" width="800" height="600">
                    <span class="gallery-cap"><i class="fas fa-search-plus"></i> {{ $caption }}</span>
                </button>
            @endforeach
        </div>
    </div>
</section>
<div class="lightbox" id="lightbox" hidden>
    <button type="button" class="lightbox-close" aria-label="{{ __('common.nav.close') }}">&times;</button>
    <figure><img src="" alt=""><figcaption></figcaption></figure>
</div>

{{-- ─── GARAGE AUTO : 3K AUTO SERVICES (le logo de l'en-tête bascule sur 3K dans cette section) ─── --}}
@php
    $gTel = preg_replace('/\s+/', '', $settings['garage_phone']);
    $garageServices = array_slice(\App\Support\Garage::services(), 0, 6, true);
@endphp
<section class="garage-auto" id="garage-auto" data-brand-switch="garage" aria-labelledby="garage-auto-title">
    <div class="container">
        <div class="garage-auto-head">
            <img src="{{ asset('images/logo-3k-auto-services.webp') }}" alt="{{ __('common.brand.logo_alt', ['name' => $settings['garage_name']]) }}" width="96" height="90" loading="lazy">
            <div>
                <span class="garage-auto-eyebrow"><i class="fas fa-tools"></i> {{ __('home.garage.eyebrow') }}</span>
                <h2 id="garage-auto-title">{{ $settings['garage_name'] }}</h2>
                <p>{!! __('home.garage.intro') !!}</p>
            </div>
        </div>

        <div class="garage-auto-grid">
            <div class="garage-auto-services">
                @foreach ($garageServices as $gslug => $gs)
                    <a class="ga-service" href="{{ route('garage.service', $gslug) }}"><span><i class="{{ $gs['icon'] }}"></i></span><div><b>{{ $gs['title'] }}</b><small>{{ \Illuminate\Support\Str::limit($gs['excerpt'], 70) }}</small></div></a>
                @endforeach
            </div>
            <div class="garage-auto-photos">
                <img src="{{ asset('images/photos/thumbs/f150-pont-elevateur.webp') }}" alt="{{ __('home.garage.photo_lift') }}" width="800" height="600" loading="lazy" class="ga-photo-main">
                <img src="{{ asset('images/photos/thumbs/mecanicien-sous-capot.webp') }}" alt="{{ __('home.garage.photo_hood') }}" width="800" height="600" loading="lazy">
                <img src="{{ asset('images/photos/thumbs/vidange-moteur.webp') }}" alt="{{ __('home.garage.photo_oil') }}" width="800" height="600" loading="lazy">
            </div>
        </div>

        <div class="garage-auto-bar">
            <span><i class="fas fa-map-marker-alt"></i> {{ $settings['garage_address'] }}</span>
            <span><i class="far fa-clock"></i> {{ $settings['garage_hours'] }}</span>
            <span><i class="fas fa-phone-alt"></i> <a href="tel:{{ $gTel }}">{{ $settings['garage_phone'] }}</a></span>
        </div>
        <div class="garage-auto-actions">
            <a href="{{ route('garage') }}" class="ga-btn ga-btn-primary">{{ __('home.garage.discover') }}</a>
            @if ($settings['garage_whatsapp'])
                <a href="https://wa.me/{{ $settings['garage_whatsapp'] }}" class="ga-btn" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> {{ __('home.garage.appointment') }}</a>
            @endif
            @if ($garageDirections = \App\Support\GoogleMaps::forPlace('garage')['directions'])
                <a href="{{ $garageDirections }}" class="ga-btn" target="_blank" rel="noopener"><i class="fas fa-route"></i> {{ __('home.garage.directions') }}</a>
            @endif
        </div>
    </div>
</section>

{{-- ─── AVIS CLIENTS ─── --}}
@if ($testimonials->isNotEmpty())
<section class="testimonials-section">
    <div class="container">
        <div class="section-title">
            <span class="sub-title">{{ __('home.testimonials.sub') }}</span>
            <h2 class="main-title">{{ __('home.testimonials.title') }}</h2>
        </div>
        <div class="swiper testimonial-swiper">
            <div class="swiper-wrapper">
                @foreach ($testimonials as $t)
                    <div class="swiper-slide">
                        <div class="testimonial-block">
                            <div class="testimonial-avtar">
                                <div class="initials">{{ $t->initials() }}</div>
                                <div class="testimonial-name">{{ $t->name }}</div>
                                <span>{{ __('home.testimonials.label') }} | {{ $t->city }}</span>
                            </div>
                            <div class="testimonial-content">
                                <p>{{ $t->tr('content') }}</p>
                                <i class="fas fa-quote-right"></i>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>
@endif

{{-- ─── SECTION SEO ─── --}}
<section class="seo-section">
    <div class="seo-inner">
        <div class="seo-head">
            <h2>{{ __('home.seo.title', ['company' => $settings['company_name']]) }}</h2>
            <p>{!! __('home.seo.intro') !!}</p>
        </div>
        <div class="seo-grid">
            <div class="seo-card">
                <h3>{{ __('home.seo.card_1_title') }}</h3>
                <p>{!! __('home.seo.card_1_text') !!}</p>
                <p class="note">{{ __('home.seo.card_1_note', ['phone' => $settings['phone']]) }}</p>
            </div>
            <div class="seo-card">
                <h3>{{ __('home.seo.card_2_title') }}</h3>
                <p>{!! __('home.seo.card_2_text') !!}</p>
                <p class="note">{{ __('home.seo.card_2_note') }}</p>
            </div>
            <div class="seo-card">
                <h3>{{ __('home.seo.card_3_title') }}</h3>
                <p>{!! __('home.seo.card_3_text') !!}</p>
                <p class="note">{{ __('home.seo.card_3_note') }}</p>
            </div>
            <div class="seo-card">
                <h3>{{ __('home.seo.card_4_title') }}</h3>
                <p>{!! __('home.seo.card_4_text') !!}</p>
                <p class="note">{{ __('home.seo.card_4_note') }}</p>
            </div>
            <div class="seo-card">
                <h3>{{ __('home.seo.card_5_title') }}</h3>
                <p>{!! __('home.seo.card_5_text') !!}</p>
                <p class="note"><a href="{{ route('brands.index') }}" style="color:var(--navy);font-weight:700">{{ __('home.seo.see_brands') }}</a></p>
            </div>
            <div class="seo-card">
                <h3>{{ __('home.seo.card_6_title') }}</h3>
                <p>{!! __('home.seo.card_6_text') !!}</p>
                <p class="note">{{ __('home.seo.card_6_note') }}</p>
            </div>
        </div>
        <div class="seo-cta">
            <h3>{{ __('home.seo.cta_title') }}</h3>
            <p>{!! __('home.seo.cta_text') !!}</p>
            <a href="tel:{{ $tel }}" class="btn-white"><i class="fas fa-phone-alt"></i> {{ $settings['phone'] }}</a>
        </div>

        @if ($faqs->isNotEmpty())
            <div class="seo-sub">
                <h3>{{ __('home.seo.questions') }}</h3>
                <div class="faq-list">
                    @foreach ($faqs as $faq)
                        <details class="faq-item"><summary>{{ $faq->tr('question') }}</summary><div class="faq-a">{{ $faq->tr('answer') }}</div></details>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="seo-sub">
            <h3>{{ __('home.seo.more') }}</h3>
            <div class="res-grid">
                <a class="res-card" href="{{ route('services.index') }}"><b>{{ __('home.seo.res_services') }}</b><span>{{ __('home.seo.res_services_desc') }}</span></a>
                <a class="res-card" href="{{ route('brands.index') }}"><b>{{ __('home.seo.res_brands') }}</b><span>{{ __('home.seo.res_brands_desc') }}</span></a>
                <a class="res-card" href="{{ route('faq') }}"><b>{{ __('home.seo.res_faq') }}</b><span>{{ __('home.seo.res_faq_desc') }}</span></a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.js"></script>
    <script>
        if (document.querySelector('.testimonial-swiper')) new Swiper('.testimonial-swiper', {
            loop: true, speed: 700, spaceBetween: 24, slidesPerView: 1,
            autoplay: { delay: 4500, disableOnInteraction: false, pauseOnMouseEnter: true },
            pagination: { el: '.swiper-pagination', clickable: true },
            breakpoints: { 700: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } },
        });

        document.querySelectorAll('[data-preselect-key]').forEach((card) => card.addEventListener('click', () => {
            const input = document.querySelector(`[name="key_type"][value="${card.dataset.preselectKey}"]`);
            if (input) { input.checked = true; input.dispatchEvent(new Event('change', { bubbles: true })); }
        }));
        window.PRICING = @json($pricing);
        window.ORDER_I18N = @json(__('home.js'));
    </script>
    <script src="{{ asset('js/lightbox.js') }}?v=1"></script>
    <script src="{{ asset('js/configurator.js') }}?v=5"></script>
@endpush
