@extends('layouts.site')
@section('title', __('garage.page.seo_title'))
@section('title_suffix', '3K Auto Services')
@section('description', __('garage.page.seo_description'))
@section('og_image', config('seo.og_image_garage'))
@section('geo', $settings['garage_lat'].';'.$settings['garage_lng'])

@php
    $directions = \App\Support\GoogleMaps::forPlace('garage')['directions'];
    $atelier = array_merge(...array_values(\App\Support\Garage::gallery()));
@endphp

@push('jsonld')
<script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::garage()) !!}</script>
<script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::shop()) !!}</script>
@if (\App\Support\Garage::domain())
<script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::garageWebsite()) !!}</script>
@endif
@endpush

@section('content')
{{-- ─── CARROUSEL DU GARAGE ─── --}}
<section class="hero-section g-hero">
    <div class="hero-slider" aria-hidden="true">
        @foreach (config('garage.hero_slides') as $i => [$photo, $pos])
            <div @class(['hero-slide', 'active' => $i === 0])>
                <img class="hero-slide-img" src="{{ asset('images/photos/'.$photo) }}" alt="" style="object-position:{{ $pos }}" @if ($i) loading="lazy" @else fetchpriority="high" @endif>
            </div>
        @endforeach
    </div>
    <div class="hero-content">
        <span class="garage-auto-eyebrow"><i class="fas fa-tools"></i> {{ __('garage.page.eyebrow') }}</span>
        <h1>{{ __('garage.page.hero_title') }}<br><span class="hl">3K Auto Services</span></h1>
        <p>{!! __('garage.page.hero_text') !!}</p>
        <div class="hero-actions">
            <a href="{{ route('garage.appointment') }}" class="hero-cta g-cta"><i class="far fa-calendar-check"></i> {{ __('garage.page.appointment') }}</a>
            <a href="#prestations" class="hero-cta hero-cta-ghost g-ghost"><i class="fas fa-list"></i> {{ __('garage.page.our_services') }}</a>
        </div>
        <div class="hero-badges">
            <span class="hbadge"><i class="fas fa-laptop-medical"></i> {{ __('garage.page.badge_diag') }}</span>
            <span class="hbadge"><i class="fas fa-car"></i> {{ __('garage.page.badge_lift') }}</span>
            <span class="hbadge"><i class="fas fa-file-invoice"></i> {{ __('garage.page.badge_quote') }}</span>
            <span class="hbadge"><i class="far fa-clock"></i> {{ $settings['garage_hours'] }}</span>
        </div>
    </div>
</section>

{{-- ─── PRESTATIONS ─── --}}
<section class="g-section" id="prestations">
    <div class="container">
        <div class="section-title" style="margin-bottom:34px">
            <span class="sub-title">{{ __('common.footer.services') }}</span>
            <h2 class="main-title">{{ __('garage.page.services_title') }}</h2>
        </div>
        <div class="g-services">
            @foreach ($garageServices as $slug => $gs)
                <a class="g-service-card" href="{{ route('garage.service', $slug) }}">
                    <span class="g-service-icon"><i class="{{ $gs['icon'] }}"></i></span>
                    <b>{{ $gs['title'] }}</b>
                    <p>{{ $gs['excerpt'] }}</p>
                    <span class="g-more">{{ __('common.common.learn_more') }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ─── POURQUOI 3K ─── --}}
<section class="garage-auto g-why">
    <div class="container">
        <div class="garage-auto-head">
            <img src="{{ asset('images/logo-3k-auto-services.webp') }}" alt="" width="96" height="90" loading="lazy">
            <div>
                <span class="garage-auto-eyebrow"><i class="fas fa-check"></i> {{ __('garage.page.why_eyebrow') }}</span>
                <h2>{{ __('garage.page.why_title') }}</h2>
                <p>{{ __('garage.page.why_text') }}</p>
            </div>
        </div>
        <div class="garage-auto-services g-why-grid">
            <div class="ga-service"><span><i class="fas fa-search"></i></span><div><b>{{ __('garage.page.why_1_title') }}</b><small>{{ __('garage.page.why_1_text') }}</small></div></div>
            <div class="ga-service"><span><i class="fas fa-file-invoice-dollar"></i></span><div><b>{{ __('garage.page.why_2_title') }}</b><small>{{ __('garage.page.why_2_text') }}</small></div></div>
            <div class="ga-service"><span><i class="fas fa-truck-pickup"></i></span><div><b>{{ __('garage.page.why_3_title') }}</b><small>{{ __('garage.page.why_3_text') }}</small></div></div>
            <div class="ga-service"><span><i class="fas fa-key"></i></span><div><b>{{ __('garage.page.why_4_title') }}</b><small>{{ __('garage.page.why_4_text', ['company' => $settings['company_name']]) }}</small></div></div>
        </div>
    </div>
</section>

{{-- ─── L'ATELIER ─── --}}
<section class="g-section g-alt" id="atelier">
    <div class="container">
        <div class="section-title" style="margin-bottom:30px">
            <span class="sub-title">{{ __('garage.page.workshop_eyebrow') }}</span>
            <h2 class="main-title">{{ __('garage.page.workshop_title') }}</h2>
        </div>
        <div class="gallery-grid cols-5">
            @foreach (array_slice($atelier, 0, 5) as $photo)
                <button type="button" class="gallery-item" data-full="{{ asset('images/photos/'.$photo['file']) }}" data-caption="{{ $photo['caption'] }}">
                    <img src="{{ asset('images/photos/thumbs/'.$photo['file']) }}" alt="{{ $photo['caption'] }}" loading="lazy" width="800" height="600">
                    <span class="gallery-cap"><i class="fas fa-search-plus"></i> {{ $photo['caption'] }}</span>
                </button>
            @endforeach
        </div>
        <div style="text-align:center;margin-top:24px"><a href="{{ route('garage.gallery') }}" class="btn-outline" style="display:inline-flex">{{ __('garage.gallery.all') }} →</a></div>
    </div>
</section>

{{-- ─── AVIS CLIENTS DU GARAGE ─── --}}
@if ($testimonials->isNotEmpty())
<section class="testimonials-section" id="avis">
    <div class="container">
        <div class="section-title">
            <span class="sub-title">{{ __('home.testimonials.sub') }}</span>
            <h2 class="main-title">{{ __('home.testimonials.title') }}</h2>
        </div>
        <div class="g-reviews">
            @foreach ($testimonials as $t)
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
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ─── PARTENAIRE : CAMER AUTO KEY ─── --}}
<section class="g-partner" data-brand-switch="shop" aria-labelledby="partner-title">
    <div class="container g-partner-inner">
        <div class="g-partner-media">
            <img src="{{ asset('images/photos/thumbs/cles-toyota-tacoma.webp') }}" alt="{{ __('garage.page.partner_alt', ['company' => $settings['company_name']]) }}" width="800" height="600" loading="lazy">
            <img src="{{ asset('images/logo-camer-auto-key-160.png') }}" alt="{{ __('common.brand.logo_alt', ['name' => $settings['company_name']]) }}" class="g-partner-logo" width="96" height="96" loading="lazy">
        </div>
        <div class="g-partner-text">
            <span class="eyebrow"><i class="fas fa-key"></i> {{ __('garage.page.partner_eyebrow') }}</span>
            <h2 id="partner-title">{{ __('garage.page.partner_title', ['company' => $settings['company_name']]) }}</h2>
            <p>{!! __('garage.page.partner_text') !!}</p>
            <ul class="g-partner-list">
                <li><i class="fas fa-check"></i> {{ __('garage.page.partner_1') }}</li>
                <li><i class="fas fa-check"></i> {{ __('garage.page.partner_2') }}</li>
                <li><i class="fas fa-check"></i> {{ __('garage.page.partner_3') }}</li>
                <li><i class="fas fa-check"></i> {{ __('garage.page.partner_4') }}</li>
            </ul>
            @include('partials.company-info', ['company' => 'shop', 'class' => 'on-dark'])
            <div class="hero-actions" style="margin:0">
                <a href="{{ route('home') }}" class="btn-red"><i class="fas fa-key"></i> {{ __('garage.page.partner_discover', ['company' => $settings['company_name']]) }}</a>
                <a href="{{ route('home') }}#form-area" class="btn-outline g-outline-light">{{ __('garage.page.partner_cta') }}</a>
            </div>
        </div>
    </div>
</section>


{{-- ─── FAQ + ACCÈS ─── --}}
<section class="g-section g-alt">
    <div class="container g-two">
        <div id="faq">
            <div class="section-title" style="text-align:left;margin-bottom:20px">
                <span class="sub-title">{{ __('services.body.faq_title') }}</span>
                <h2 class="main-title" style="font-size:28px">{{ __('garage.page.faq_title') }}</h2>
            </div>
            <div class="faq-list wide">
                @foreach (array_slice(\App\Support\Garage::faqs(), 0, 3) as $i => [$q, $a])
                    <details class="faq-item" @if ($i === 0) open @endif><summary>{{ $q }}</summary><div class="faq-a">{{ $a }}</div></details>
                @endforeach
            </div>
            <a href="{{ route('garage.faq') }}" class="btn-outline" style="margin-top:16px">{{ __('garage.faq_page.all') }} →</a>
        </div>
        <div id="acces">
            @include('partials.location-card', [
                'name' => $settings['garage_name'],
                'logo' => asset('images/logo-3k-auto-services.webp'),
                'address' => $settings['garage_address'],
                'hours' => $settings['garage_hours'],
                'phone' => $settings['garage_phone'],
                'place' => 'garage',
                'email' => $settings['garage_email'],
            ])
        </div>
    </div>
</section>

<div class="lightbox" id="lightbox" hidden>
    <button type="button" class="lightbox-close" aria-label="{{ __('common.nav.close') }}">&times;</button>
    <figure><img src="" alt=""><figcaption></figcaption></figure>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/lightbox.js') }}?v=1"></script>
@endpush
