@php
    $telBe = preg_replace('/\s+/', '', $settings['phone_secondary']);
    // Entreprise affichée : elle choisit la barre du haut, le logo, le menu et l'icône d'onglet.
    $isGarage = \App\Support\Garage::isCurrent(request());
    $barPhone = $isGarage ? $settings['garage_phone'] : $settings['phone'];
    $barEmail = $isGarage && $settings['garage_email'] ? $settings['garage_email'] : $settings['email'];
    $openingHours = \App\Support\OpeningHours::for($isGarage ? 'garage' : 'shop');
    $isOpen = $openingHours?->isOpen();
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}-CM">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.seo-head', [
        'seoDefaults' => [
            'title' => __('seo.default_title'),
            'suffix' => $isGarage ? '3K Auto Services' : $settings['company_name'],
            'description' => __('seo.default_description', ['company' => $settings['company_name']]),
            'og_image' => config($isGarage ? 'seo.og_image_garage' : 'seo.og_image'),
            'geo' => $settings['shop_lat'].';'.$settings['shop_lng'],
            'site_name' => $isGarage ? $settings['garage_name'] : $settings['company_name'],
            'theme' => '#1a2f5e',
            'icon' => $isGarage ? 'images/favicon-3k-64.png' : 'images/favicon-64.png',
            'touch_icon' => $isGarage ? 'images/logo-3k-auto-services-160.png' : 'images/logo-camer-auto-key-160.png',
        ],
    ])
</head>
<body @class(['brand-garage' => $isGarage])>

{{-- ─── TOPBAR ─── --}}
<div class="topbar">
    <div class="tb-left">
        @if ($openingHours)
            <span class="tb-item tb-hours {{ $isOpen ? 'is-open' : 'is-closed' }}" title="{{ $settings[$isGarage ? 'garage_hours' : 'opening_hours'] }}" data-change-in="{{ $openingHours->secondsUntilChange() }}" data-other-status="{{ __($isOpen ? 'common.topbar.closed' : 'common.topbar.open') }}"><span class="tb-dot"></span> <span><b class="tb-status">{{ __($isOpen ? 'common.topbar.open' : 'common.topbar.closed') }}</b> · {{ $openingHours->label() }}</span></span>
        @else
            <span class="tb-item tb-hours">{{ $settings[$isGarage ? 'garage_hours' : 'opening_hours'] }}</span>
        @endif
        <a class="tb-item tb-email" href="mailto:{{ $barEmail }}"><i class="fas fa-envelope"></i> {{ $barEmail }}</a>
        <span class="tb-item tb-address"><i class="fas fa-map-marker-alt"></i> {{ $isGarage ? $settings['garage_address'] : $settings['address'] }}</span>
    </div>
    <div class="tb-right">
        <a class="tb-phone" href="tel:{{ preg_replace('/\s+/', '', $barPhone) }}"><i class="fas fa-phone-alt"></i> {{ $barPhone }}</a>
        @include('partials.theme-toggle')
        <div class="lang-pick">
            <button type="button" class="lang-btn" aria-label="{{ __('common.lang.switch') }}">{{ __('common.lang.short_'.app()->getLocale()) }} <span class="lang-arr">▾</span></button>
            <div class="lang-drop">
                @foreach (config('localization.supported') as $locale)
                    <a href="{{ route('locale.switch', $locale) }}" hreflang="{{ $locale }}" lang="{{ $locale }}" rel="nofollow" @class(['lang-opt', 'active' => app()->isLocale($locale)])>{{ $locale === 'fr' ? '🇫🇷' : '🇬🇧' }} {{ __('common.lang.'.$locale) }}</a>
                @endforeach
            </div>
        </div>
        @unless ($isGarage)
            <a class="tb-login" href="{{ route('orders.track') }}"><i class="far fa-user"></i> {{ __('common.topbar.track') }}</a>
        @endunless
    </div>
</div>

{{-- ─── NAVIGATION ─── --}}
<header class="site-nav">
    {{-- Logo « carrousel vertical » : montre l'autre entreprise tant que sa section [data-brand-switch] est à l'écran --}}
    <a href="{{ $isGarage ? route('garage') : route('home') }}" class="brand-lockup brand-roll" aria-label="{{ $isGarage ? __('common.brand.garage_home', ['name' => $settings['garage_name']]) : __('common.brand.shop_home', ['name' => $settings['company_name']]) }}">
        <span class="brand-track">
            <span class="brand-face" data-face="shop" @if ($isGarage) aria-hidden="true" @endif>
                <img src="{{ asset('images/logo-camer-auto-key-160.png') }}" alt="" class="brand-lockup-logo" width="52" height="52">
                <span class="brand-lockup-text">CAMER <b>AUTO KEY</b><small>{{ __('common.brand.shop_tagline') }}</small></span>
            </span>
            <span class="brand-face" data-face="garage" @unless ($isGarage) aria-hidden="true" @endunless>
                <img src="{{ asset('images/logo-3k-auto-services.webp') }}" alt="" class="brand-lockup-logo" width="52" height="52">
                <span class="brand-lockup-text">3K <b>AUTO SERVICES</b><small>{{ __('common.brand.garage_tagline') }}</small></span>
            </span>
        </span>
    </a>

    {{-- Raccourci vers l'autre entreprise : reste visible au défilement, la barre du haut non --}}
    <a href="{{ $isGarage ? route('home') : route('garage') }}" class="nav-swap" title="{{ __('common.company.go_to', ['name' => $isGarage ? $settings['company_name'] : $settings['garage_name']]) }}" aria-label="{{ __('common.company.go_to', ['name' => $isGarage ? $settings['company_name'] : $settings['garage_name']]) }}">
        <i class="fas fa-exchange-alt" aria-hidden="true"></i>
        <img src="{{ asset($isGarage ? 'images/logo-camer-auto-key-160.png' : 'images/logo-3k-auto-services-160.png') }}" alt="" width="30" height="30">
    </a>

    <button type="button" class="mobile-menu-btn" id="menu-btn" aria-label="{{ __('common.nav.menu') }}" aria-expanded="false">
        <span class="hamburger-lines"><span class="line line1"></span><span class="line line2"></span><span class="line line3"></span></span>
    </button>

    <ul class="nav-links" id="nav-links">
        <li class="mobile-menu-header">
            @if ($isGarage)
                <span class="brand-lockup"><img src="{{ asset('images/logo-3k-auto-services-160.png') }}" alt="" class="brand-lockup-logo" width="44" height="44"><span class="brand-lockup-text">3K <b>AUTO SERVICES</b></span></span>
            @else
                <span class="brand-lockup"><img src="{{ asset('images/logo-camer-auto-key-160.png') }}" alt="" class="brand-lockup-logo" width="44" height="44"><span class="brand-lockup-text">CAMER <b>AUTO KEY</b></span></span>
            @endif
            <button type="button" data-close-menu aria-label="{{ __('common.nav.close') }}">&times;</button>
        </li>
        <li class="mobile-switch">@include('partials.nav.company-switch')</li>
        @include($isGarage ? 'partials.nav.garage-menu' : 'partials.nav.shop-menu')
    </ul>
</header>

<main>
    @yield('content')
</main>

{{-- ─── FOOTER ─── --}}
<footer class="site-footer">
    <div class="container">
        {{-- L'entreprise affichée d'abord, l'autre ensuite --}}
        <div class="ft-brands">
            @foreach ($isGarage ? ['garage', 'shop'] : ['shop', 'garage'] as $company)
                @php($companyName = $settings[$company === 'garage' ? 'garage_name' : 'company_name'])
                <a href="{{ route($company === 'garage' ? 'garage' : 'home') }}" class="ft-brand">
                    <img src="{{ asset($company === 'garage' ? 'images/logo-3k-auto-services.webp' : 'images/logo-camer-auto-key-160.png') }}" alt="{{ __('common.brand.logo_alt', ['name' => $companyName]) }}" width="64" height="64" loading="lazy">
                    <span><b>{{ $companyName }}</b>{{ __('common.footer.tagline_'.$company) }} · {{ $settings[$company === 'garage' ? 'garage_phone' : 'phone'] }}</span>
                </a>
            @endforeach
        </div>
        <div @class(['ft-widgets', 'ft-widgets-garage' => $isGarage])>
            @include($isGarage ? 'partials.footer.garage-columns' : 'partials.footer.shop-columns')
            <div>
                <div class="ft-title">{{ __('common.footer.reach') }}</div>
                <ul class="ft-address">
                    <li><i class="fas fa-phone-alt"></i><a href="tel:{{ preg_replace('/\s+/', '', $barPhone) }}">{{ $barPhone }}</a></li>
                    @if (! $isGarage && $settings['phone_secondary'])
                        <li><i class="fas fa-phone-alt"></i><a href="tel:{{ $telBe }}">{{ $settings['phone_secondary'] }}</a></li>
                    @endif
                    <li><i class="fas fa-envelope"></i><a href="mailto:{{ $barEmail }}">{{ $barEmail }}</a></li>
                    <li><i class="fas fa-map-marker-alt"></i><span>{{ $settings[$isGarage ? 'garage_address' : 'address'] }}</span></li>
                    <li><i class="far fa-clock"></i><span>{{ $settings[$isGarage ? 'garage_hours' : 'opening_hours'] }}</span></li>
                </ul>
                <p style="margin:16px 0 0">{{ __('common.footer.newsletter') }}</p>
                <form class="ft-news" method="POST" action="{{ route('newsletter') }}" data-track-form="newsletter">
                    @csrf
                    <input type="email" name="email" placeholder="{{ __('common.footer.email') }}" required aria-label="{{ __('common.footer.email') }}">
                    <button class="btn-ft">OK</button>
                </form>
                @if (session('newsletter'))
                    <p style="color:#4ade80;margin:0">{{ session('newsletter') }}</p>
                @endif
                {{-- Les réseaux sociaux enregistrés sont ceux de la boutique --}}
                @unless ($isGarage)
                    <div class="ft-social">
                        @foreach (['facebook' => 'fab fa-facebook-f', 'instagram' => 'fab fa-instagram', 'tiktok' => 'fab fa-tiktok', 'youtube' => 'fab fa-youtube'] as $network => $icon)
                            @if ($settings['social_'.$network])
                                <a href="{{ $settings['social_'.$network] }}" aria-label="{{ __('common.footer.social_aria', ['company' => $settings['company_name'], 'network' => ucfirst($network)]) }}" target="_blank" rel="noopener me"><i class="{{ $icon }}"></i></a>
                            @endif
                        @endforeach
                    </div>
                @endunless
            </div>
        </div>

        <div class="ft-boxes">
            <div class="ft-box">
                <div>
                    <h4>{{ __('common.footer.technician_title') }}</h4>
                    <p>{{ __($isGarage ? 'common.footer.technician_text_garage' : 'common.footer.technician_text', ['company' => $settings[$isGarage ? 'garage_name' : 'company_name']]) }}</p>
                </div>
                <a href="{{ \App\Support\Garage::sharedRoute('become-technician') }}" class="btn-ft">{{ __('common.footer.technician_cta') }}</a>
            </div>
            <div class="ft-box">
                <div>
                    <h4>{{ __('common.footer.pros_title') }}</h4>
                    <p>{{ __($isGarage ? 'common.footer.pros_text_garage' : 'common.footer.pros_text') }}</p>
                </div>
                <a href="{{ \App\Support\Garage::sharedRoute('professionals') }}" class="btn-ft">{{ __('common.footer.pros_cta') }}</a>
            </div>
        </div>
    </div>
    <div class="ft-trust">
        <span><i class="fas fa-shield-alt"></i>{{ __('common.footer.trust_insured') }}</span>
        <span><i class="fas fa-map-marker-alt"></i>{{ __($isGarage ? 'common.footer.trust_area_garage' : 'common.footer.trust_area') }}</span>
        <span><i class="fas fa-star"></i>{{ __('common.footer.trust_clients') }}</span>
    </div>
    <div class="ft-copy">© Copyright {{ date('Y') }} {{ $settings[$isGarage ? 'garage_name' : 'company_name'] }} — {{ __('common.footer.rights') }} · <a href="{{ \App\Support\Garage::sharedRoute('legal') }}">{{ __('common.footer.legal') }}</a>
        @if (config('app.author.name'))
            <div style="margin-top:6px">Powered by @if (config('app.author.url'))<a href="{{ config('app.author.url') }}" target="_blank" rel="noopener" style="color:#9db7ff;font-weight:600">{{ config('app.author.name') }}</a>@else{{ config('app.author.name') }}@endif</div>
        @endif
    </div>
</footer>

@if ($barWhatsapp = $settings[$isGarage ? 'garage_whatsapp' : 'whatsapp'])
    <a class="wa-float" href="https://wa.me/{{ $barWhatsapp }}" target="_blank" rel="noopener" aria-label="{{ __('common.footer.whatsapp_aria') }}">
        <i class="fab fa-whatsapp"></i><span class="wa-label">{{ __('common.footer.whatsapp') }}</span>
    </a>
@endif

<script src="{{ asset('js/site.js') }}?v=6"></script>
<script src="{{ asset('js/theme.js') }}?v=1"></script>
@stack('scripts')
</body>
</html>
