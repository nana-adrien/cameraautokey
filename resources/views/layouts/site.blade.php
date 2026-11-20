@php
    $tel = preg_replace('/\s+/', '', $settings['phone']);
    $telBe = preg_replace('/\s+/', '', $settings['phone_secondary']);
    // Pages du garage 3K : logo de l'en-tête et icône d'onglet du garage.
    $isGarage = request()->routeIs('garage', 'garage.*');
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
            'suffix' => $settings['company_name'],
            'description' => __('seo.default_description', ['company' => $settings['company_name']]),
            'og_image' => config('seo.og_image'),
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
        <span class="tb-item"><span class="tb-dot"></span> {{ __('common.topbar.open') }} {{ $settings['opening_hours'] }}</span>
        <span class="tb-item"><i class="fas fa-map-marker-alt"></i> {{ $settings['address'] }}</span>
        <a class="tb-item" href="mailto:{{ $settings['email'] }}"><i class="far fa-envelope"></i> {{ $settings['email'] }}</a>
    </div>
    <div class="tb-right">
        <a class="tb-phone" href="tel:{{ $tel }}"><i class="fas fa-phone-alt"></i> {{ $settings['phone'] }}</a>
        @include('partials.theme-toggle')
        <div class="lang-pick">
            <button type="button" class="lang-btn" aria-label="{{ __('common.lang.switch') }}">{{ __('common.lang.short_'.app()->getLocale()) }} <span class="lang-arr">▾</span></button>
            <div class="lang-drop">
                @foreach (config('localization.supported') as $locale)
                    <a href="{{ route('locale.switch', $locale) }}" hreflang="{{ $locale }}" lang="{{ $locale }}" rel="nofollow" @class(['lang-opt', 'active' => app()->isLocale($locale)])>{{ $locale === 'fr' ? '🇫🇷' : '🇬🇧' }} {{ __('common.lang.'.$locale) }}</a>
                @endforeach
            </div>
        </div>
        <a class="tb-login" href="{{ route('orders.track') }}"><i class="far fa-user"></i> {{ __('common.topbar.track') }}</a>
    </div>
</div>

{{-- ─── NAVIGATION ─── --}}
<header class="site-nav">
    {{-- Logo « carrousel vertical » : bascule sur 3K tant que la section [data-brand-switch="garage"] est à l'écran --}}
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
        <li><a href="{{ route('home') }}" @class(['nav-active' => request()->routeIs('home')]) @if (request()->routeIs('home')) aria-current="page" @endif>{{ __('common.nav.home') }}</a></li>
        <li @class(['has-sub', 'has-mega', 'nav-active' => request()->routeIs('services.*', 'brands.*')])>
            <a href="{{ route('services.index') }}">{{ __('common.nav.services') }}</a>
            <div class="sub-menu mega-menu">
                <div class="mega-col">
                    <div class="mega-title">{{ __('common.footer.services') }}</div>
                    @foreach ($navServices as $s)
                        <a href="{{ route('services.show', $s) }}" @class(['current' => request()->is('service/'.$s->slug)])>{{ $s->tr('title') }}</a>
                    @endforeach
                </div>
                <div class="mega-col">
                    <div class="mega-title">{{ __('common.nav.brands') }}</div>
                    <div class="mega-brand-grid">
                        @foreach ($navBrands['auto'] ?? [] as $b)
                            <a href="{{ route('brands.show', $b) }}" @class(['current' => request()->is('service/reproduction-cle-'.$b->slug)])>{{ $b->name }}</a>
                        @endforeach
                    </div>
                </div>
                <div class="mega-col">
                    <div class="mega-title">{{ __('common.nav.trucks') }}</div>
                    @foreach ($navBrands['pl'] ?? [] as $b)
                        <a href="{{ route('brands.show', $b) }}">{{ $b->name }}</a>
                    @endforeach
                    <div class="mega-title" style="margin-top:14px">{{ __('common.nav.two_wheelers') }}</div>
                    @foreach (($navBrands['moto'] ?? collect())->take(5) as $b)
                        <a href="{{ route('brands.show', $b) }}">{{ $b->name }}</a>
                    @endforeach
                    <a href="{{ route('brands.index') }}" class="is-highlight-link">{{ __('common.nav.all_brands', ['count' => $navBrands->flatten()->count()]) }}</a>
                </div>
            </div>
        </li>
        <li @class(['has-sub', 'has-mega', 'nav-active' => request()->routeIs('garage', 'garage.*')])>
            <a href="{{ route('garage') }}">{{ __('common.nav.garage') }}</a>
            <div class="sub-menu mega-menu garage-menu">
                <div class="mega-col">
                    <div class="mega-title">{{ __('common.nav.garage_mech') }}</div>
                    @foreach (array_slice($garageServices, 0, 5, true) as $gslug => $gs)
                        <a href="{{ route('garage.service', $gslug) }}" @class(['current' => request()->is('garage-3k-auto-services/prestations/'.$gslug)])>{{ $gs['title'] }}</a>
                    @endforeach
                </div>
                <div class="mega-col">
                    <div class="mega-title">{{ __('common.nav.garage_equip') }}</div>
                    @foreach (array_slice($garageServices, 5, null, true) as $gslug => $gs)
                        <a href="{{ route('garage.service', $gslug) }}" @class(['current' => request()->is('garage-3k-auto-services/prestations/'.$gslug)])>{{ $gs['title'] }}</a>
                    @endforeach
                    <a href="{{ route('garage') }}" class="is-highlight-link">{{ __('common.nav.see_garage') }}</a>
                </div>
            </div>
        </li>
        <li><a href="{{ route('about') }}" @class(['nav-active' => request()->routeIs('about')]) @if (request()->routeIs('about')) aria-current="page" @endif>{{ __('common.nav.about') }}</a></li>
        <li><a href="{{ route('professionals') }}" @class(['nav-active' => request()->routeIs('professionals')]) @if (request()->routeIs('professionals')) aria-current="page" @endif>{{ __('common.nav.professionals') }}</a></li>
        <li><a href="{{ route('become-technician') }}" @class(['nav-active' => request()->routeIs('become-technician')]) @if (request()->routeIs('become-technician')) aria-current="page" @endif>{{ __('common.nav.become_technician') }}</a></li>
        <li><a href="{{ route('careers.index') }}" @class(['nav-active' => request()->routeIs('careers.*')]) @if (request()->routeIs('careers.*')) aria-current="page" @endif>{{ __('common.nav.careers') }}</a></li>
        <li><a href="{{ route('faq') }}" @class(['nav-active' => request()->routeIs('faq')]) @if (request()->routeIs('faq')) aria-current="page" @endif>{{ __('common.nav.faq') }}</a></li>
        <li><a href="{{ route('contact') }}" @class(['nav-active' => request()->routeIs('contact')]) @if (request()->routeIs('contact')) aria-current="page" @endif>{{ __('common.nav.contact') }}</a></li>
        <li><a href="{{ route('home') }}#commande" class="nav-cta"><i class="fas fa-key"></i> {{ __('common.nav.my_key') }}</a></li>
    </ul>
</header>

<main>
    @yield('content')
</main>

{{-- ─── FOOTER ─── --}}
<footer class="site-footer">
    <div class="container">
        <div class="ft-brands">
            <a href="{{ route('home') }}" class="ft-brand">
                <img src="{{ asset('images/logo-camer-auto-key-160.png') }}" alt="{{ __('common.brand.logo_alt', ['name' => $settings['company_name']]) }}" width="64" height="64" loading="lazy">
                <span><b>{{ $settings['company_name'] }}</b>{{ __('common.footer.tagline_shop') }} · {{ $settings['phone'] }}</span>
            </a>
            <a href="{{ route('garage') }}" class="ft-brand">
                <img src="{{ asset('images/logo-3k-auto-services.webp') }}" alt="{{ __('common.brand.logo_alt', ['name' => $settings['garage_name']]) }}" width="64" height="64" loading="lazy">
                <span><b>{{ $settings['garage_name'] }}</b>{{ __('common.footer.tagline_garage') }} · {{ $settings['garage_phone'] }}</span>
            </a>
        </div>
        <div class="ft-widgets">
            <div>
                <div class="ft-title">{{ __('common.footer.navigation') }}</div>
                <ul class="ft-links">
                    <li><a href="{{ route('home') }}">– {{ __('common.footer.home') }}</a></li>
                    <li><a href="{{ route('orders.track') }}">– {{ __('common.footer.track') }}</a></li>
                    <li><a href="{{ route('about') }}">– {{ __('common.footer.about') }}</a></li>
                    <li><a href="{{ route('terms') }}">– {{ __('common.footer.terms') }}</a></li>
                    <li><a href="{{ route('brands.index') }}">– {{ __('common.footer.brands') }}</a></li>
                    <li><a href="{{ route('faq') }}">– {{ __('common.footer.faq') }}</a></li>
                    <li><a href="{{ route('contact') }}">– {{ __('common.footer.contact') }}</a></li>
                    <li><a href="{{ route('careers.index') }}">– {{ __('common.footer.careers') }}</a></li>
                    <li><a href="{{ route('become-technician') }}">– {{ __('common.footer.become') }}</a></li>
                    <li><a href="{{ route('legal') }}">– {{ __('common.footer.legal') }}</a></li>
                </ul>
            </div>
            <div>
                <div class="ft-title">{{ __('common.footer.services') }}</div>
                <ul class="ft-links">
                    @foreach ($navServices as $s)
                        <li><a href="{{ route('services.show', $s) }}">– {{ $s->tr('title') }}</a></li>
                    @endforeach
                    <li><a href="{{ route('garage') }}">– {{ __('common.footer.garage') }}</a></li>
                    <li><a href="{{ route('professionals') }}">– {{ __('common.footer.professionals') }}</a></li>
                </ul>
            </div>
            <div>
                <div class="ft-title">{{ __('common.footer.brands_title') }}</div>
                <div class="ft-sub">{{ __('common.footer.cars') }}</div>
                <div class="bt-pills">
                    @foreach ($navBrands['auto'] ?? [] as $b)
                        <a href="{{ route('brands.show', $b) }}">{{ $b->name }}</a>
                    @endforeach
                </div>
                <div class="ft-sub">{{ __('common.footer.trucks_bikes') }}</div>
                <div class="bt-pills">
                    @foreach (collect($navBrands['pl'] ?? [])->merge($navBrands['moto'] ?? []) as $b)
                        <a href="{{ route('brands.show', $b) }}">{{ $b->name }}</a>
                    @endforeach
                </div>
            </div>
            <div>
                <div class="ft-title">{{ __('common.footer.reach') }}</div>
                <ul class="ft-address">
                    <li><i class="fas fa-phone-alt"></i><a href="tel:{{ $tel }}">{{ $settings['phone'] }}</a></li>
                    @if ($settings['phone_secondary'])
                        <li><i class="fas fa-phone-alt"></i><a href="tel:{{ $telBe }}">{{ $settings['phone_secondary'] }}</a></li>
                    @endif
                    <li><i class="fas fa-envelope"></i><a href="mailto:{{ $settings['email'] }}">{{ $settings['email'] }}</a></li>
                    <li><i class="fas fa-map-marker-alt"></i><span>{{ $settings['address'] }}</span></li>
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
                <div class="ft-social">
                    @foreach (['facebook' => 'fab fa-facebook-f', 'instagram' => 'fab fa-instagram', 'tiktok' => 'fab fa-tiktok', 'youtube' => 'fab fa-youtube'] as $network => $icon)
                        @if ($settings['social_'.$network])
                            <a href="{{ $settings['social_'.$network] }}" aria-label="{{ __('common.footer.social_aria', ['company' => $settings['company_name'], 'network' => ucfirst($network)]) }}" target="_blank" rel="noopener me"><i class="{{ $icon }}"></i></a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <div class="ft-boxes">
            <div class="ft-box">
                <div>
                    <h4>{{ __('common.footer.technician_title') }}</h4>
                    <p>{{ __('common.footer.technician_text', ['company' => $settings['company_name']]) }}</p>
                </div>
                <a href="{{ route('become-technician') }}" class="btn-ft">{{ __('common.footer.technician_cta') }}</a>
            </div>
            <div class="ft-box">
                <div>
                    <h4>{{ __('common.footer.pros_title') }}</h4>
                    <p>{{ __('common.footer.pros_text') }}</p>
                </div>
                <a href="{{ route('professionals') }}" class="btn-ft">{{ __('common.footer.pros_cta') }}</a>
            </div>
        </div>
    </div>
    <div class="ft-trust">
        <span><i class="fas fa-shield-alt"></i>{{ __('common.footer.trust_insured') }}</span>
        <span><i class="fas fa-map-marker-alt"></i>{{ __('common.footer.trust_area') }}</span>
        <span><i class="fas fa-star"></i>{{ __('common.footer.trust_clients') }}</span>
    </div>
    <div class="ft-copy">© Copyright {{ date('Y') }} {{ $settings['company_name'] }} — {{ __('common.footer.rights') }} · <a href="{{ route('legal') }}">{{ __('common.footer.legal') }}</a></div>
</footer>

@if ($settings['whatsapp'])
    <a class="wa-float" href="https://wa.me/{{ $settings['whatsapp'] }}" target="_blank" rel="noopener" aria-label="{{ __('common.footer.whatsapp_aria') }}">
        <i class="fab fa-whatsapp"></i><span class="wa-label">{{ __('common.footer.whatsapp') }}</span>
    </a>
@endif

<script src="{{ asset('js/site.js') }}?v=2"></script>
<script src="{{ asset('js/theme.js') }}?v=1"></script>
@stack('scripts')
</body>
</html>
