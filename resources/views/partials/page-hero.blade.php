@php
    // « Accueil » ramène à l'accueil de l'entreprise affichée.
    $isGarage = \App\Support\Garage::isCurrent(request());
    $breadcrumbRoot ??= $isGarage ? [__('common.nav.home'), route('garage')] : null;
@endphp
@push('jsonld')
<script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::breadcrumb($breadcrumbItems ?? [[strip_tags($crumb ?? ($title ?? '')), null]], $breadcrumbRoot ?? null)) !!}</script>
@endpush
{{-- Bandeau de page : $title (HTML autorisé via $titleHtml), $subtitle, $cta (bool), $badges (array) --}}
@php $tel = preg_replace('/\s+/', '', $settings['phone']); @endphp
@if ($alert ?? false)
    <div class="alert-bar">🔑 {!! __('common.alerts.stuck', ['phone' => '<a href="tel:'.e($tel).'">'.e($settings['phone']).'</a>', 'link' => '<a href="'.route('home').'#commande">'.e(__('common.alerts.describe_online')).'</a>']) !!}</div>
@endif
@php $heroImg = asset('images/'.($image ?? 'photos/cour-garage.webp')); @endphp
<section class="svc-hero">
    <img class="svc-hero-bg" src="{{ $heroImg }}" alt="" fetchpriority="high" style="object-position:{{ $position ?? '50% 50%' }}">
    <div class="svc-hero-inner">
    <div class="svc-hero-text">
        @isset($logo)
            @if ($logo)<span class="hero-logo"><img src="{{ $logo }}" alt="" width="64" height="64"></span>@endif
        @endisset
        <h1>{!! $titleHtml ?? e($title) !!}</h1>
        @isset($subtitle)<p>{!! $subtitle !!}</p>@endisset
        @if ($cta ?? true)
            <a href="{{ $isGarage ? route('garage.appointment') : route('home').'#commande' }}" class="btn-red">{{ __($isGarage ? 'garage.page.appointment' : 'common.alerts.describe_key') }}</a>
        @endif
        @if (! empty($badges))
            <div class="hero-badges">
                @foreach ($badges as $badge)<span class="hbadge">{{ $badge }}</span>@endforeach
            </div>
        @endif
    </div>
    </div>
</section>
{{-- Ces arguments ne concernent que les clés. --}}
@if (($trust ?? true) && ! $isGarage)
    <div class="trust-strip">
        <span><i class="fas fa-map-marker-alt"></i> {{ __('common.trust.shop') }}</span>
        <span><i class="fas fa-key"></i> {{ __('common.trust.new_key') }}</span>
        <span><i class="fas fa-ban"></i> {{ __('common.trust.erase_lost') }}</span>
        <span><i class="fas fa-mobile-alt"></i> {{ __('common.trust.mobile_money') }}</span>
    </div>
@endif
<div class="breadcrumb"><a href="{{ ($breadcrumbRoot ?? null) ? $breadcrumbRoot[1] : route('home') }}">{{ ($breadcrumbRoot ?? null) ? $breadcrumbRoot[0] : 'Accueil' }}</a> › <b>{{ $crumb ?? strip_tags($title ?? '') }}</b></div>
