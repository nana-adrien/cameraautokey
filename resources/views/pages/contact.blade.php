@extends('layouts.site')
@section('title', __('pages.contact.title'))
@section('description', __('pages.contact.description'))
@push('jsonld')
<script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::shop()) !!}</script>
@endpush
@push('jsonld')
<script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::garage()) !!}</script>
@endpush


@section('content')
@php
    // Page commune : les coordonnées de l'entreprise affichée passent en premier.
    $isGarage = \App\Support\Garage::isCurrent(request());
    $phone = $settings[$isGarage ? 'garage_phone' : 'phone'];
    $tel = preg_replace('/\s+/', '', $phone);
    $otherPhone = $isGarage ? '' : $settings['phone_secondary'];
    $email = ($isGarage ? $settings['garage_email'] : '') ?: $settings['email'];
    $whatsapp = $settings[$isGarage ? 'garage_whatsapp' : 'whatsapp'];
@endphp
@include('partials.page-hero', ['image' => $isGarage ? 'photos/f150-pont-elevateur.webp' : 'photos/facade-camer-auto-key.webp', 'position' => '50% 40%', 'titleHtml' => __('pages.contact.hero_title'), 'title' => __('pages.contact.title_label'), 'subtitle' => __('pages.contact.subtitle'), 'cta' => false, 'trust' => false])
<div class="content-wrap grid">
    <div>
        <x-sc icon="far fa-envelope" title="{{ __('pages.contact.send_title') }}">
            @include('partials.message-form', ['type' => 'contact'])
        </x-sc>
    </div>
    <aside>
        <div class="sidebar-sticky">
            <x-sc icon="fas fa-address-card" title="{{ __('pages.contact.details_title') }}">
                <div class="success-receipt" style="margin:0;max-width:none">
                    <div class="receipt-row"><span class="receipt-lbl">{{ __('pages.contact.phone') }}</span><a class="receipt-val" href="tel:{{ $tel }}">{{ $phone }}</a></div>
                    @if ($otherPhone)<div class="receipt-row"><span class="receipt-lbl">{{ __('pages.contact.other_phone') }}</span><span class="receipt-val">{{ $otherPhone }}</span></div>@endif
                    <div class="receipt-row"><span class="receipt-lbl">{{ __('pages.contact.email') }}</span><span class="receipt-val">{{ $email }}</span></div>
                    <div class="receipt-row"><span class="receipt-lbl">{{ __($isGarage ? 'pages.contact.garage' : 'pages.contact.shop') }}</span><span class="receipt-val">{{ $settings[$isGarage ? 'garage_address' : 'address'] }}</span></div>
                    @if ($whatsapp)<div class="receipt-row"><span class="receipt-lbl">{{ __('common.common.whatsapp') }}</span><a class="receipt-val" href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener">{{ __('pages.contact.write_whatsapp') }}</a></div>@endif
                    <div class="receipt-row"><span class="receipt-lbl">{{ __('pages.contact.hours') }}</span><span class="receipt-val">{{ $settings[$isGarage ? 'garage_hours' : 'opening_hours'] }}</span></div>
                </div>
            </x-sc>
        </div>
    </aside>
</div>

<section class="locations-section" id="nous-trouver">
    <div class="container">
        <div class="section-title" style="margin-bottom:28px">
            <span class="sub-title">{{ __('pages.contact.find_us') }}</span>
            <h2 class="main-title">{{ __('pages.contact.addresses') }}</h2>
        </div>
        @php
            $sameSite = $settings['shop_lat'] !== '' && $settings['shop_lat'] === $settings['garage_lat'] && $settings['shop_lng'] === $settings['garage_lng'];
        @endphp
        @if ($sameSite)
            <div class="locations-grid single">
                @include('partials.location-card', [
                    'name' => $settings['company_name'].' & '.$settings['garage_name'],
                    'logos' => [asset('images/logo-camer-auto-key-160.png'), asset('images/logo-3k-auto-services.webp')],
                    'address' => $settings['address'],
                    'hours' => __('pages.contact.keys_hours', ['hours' => $settings['opening_hours']]).' · '.__('pages.contact.garage_hours', ['hours' => $settings['garage_hours']]),
                    'phone' => $settings['phone'],
                    'place' => 'shop',
                ])
            </div>
        @else
            <div class="locations-grid">
                @foreach ($isGarage ? ['garage', 'shop'] : ['shop', 'garage'] as $place)
                    @include('partials.location-card', $place === 'garage' ? [
                        'name' => $settings['garage_name'],
                        'logo' => asset('images/logo-3k-auto-services.webp'),
                        'address' => $settings['garage_address'],
                        'hours' => $settings['garage_hours'],
                        'phone' => $settings['garage_phone'],
                        'email' => $settings['garage_email'],
                    ] : [
                        'name' => $settings['company_name'],
                        'logo' => asset('images/logo-camer-auto-key-160.png'),
                        'address' => $settings['address'],
                        'hours' => $settings['opening_hours'],
                        'phone' => $settings['phone'],
                        'email' => $settings['email'],
                    ])
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
