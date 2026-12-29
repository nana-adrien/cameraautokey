@extends('layouts.site')
@php $isGarage = \App\Support\Garage::isCurrent(request()); @endphp
@section('title_suffix', $settings[$isGarage ? 'garage_name' : 'company_name'])
@section('title', __($isGarage ? 'pages.about.garage_title' : 'pages.about.title'))
@section('description', __($isGarage ? 'pages.about.garage_description' : 'pages.about.description'))

@section('content')
@include('partials.page-hero', ['image' => 'photos/equipe-camer-auto-key.webp', 'position' => '50% 30%', 'titleHtml' => __('pages.about.hero_title'), 'title' => __('pages.about.title_label'), 'subtitle' => __($isGarage ? 'pages.about.garage_subtitle' : 'pages.about.subtitle', ['company' => e($settings['company_name']), 'garage' => e($settings['garage_name'])])])
<div class="content-wrap grid">
    <div>
        @if ($isGarage)
        <x-sc num="1" title="{{ __('pages.about.garage_method') }}">
            <figure style="margin:0 0 16px"><img src="{{ asset('images/photos/equipe-camer-auto-key.webp') }}" alt="{{ __('garage.page.captions.team') }}" width="2000" height="1500" loading="lazy" style="width:100%;border-radius:var(--r)"><figcaption style="font-size:12.5px;color:var(--muted);margin-top:6px">{{ __('garage.page.captions.team') }}</figcaption></figure>
            <div class="text-block"><p>{{ __('garage.page.why_text') }}</p></div>
            <div class="steps-grid">
                @foreach (['search', 'file-invoice-dollar', 'truck-pickup', 'key'] as $icon)
                    <div class="step-card"><span class="n"><i class="fas fa-{{ $icon }}"></i></span><b>{{ __("garage.page.why_{$loop->iteration}_title") }}</b><p>{{ __("garage.page.why_{$loop->iteration}_text", ['company' => $settings['company_name']]) }}</p></div>
                @endforeach
            </div>
        </x-sc>
        @else
        <x-sc icon="far fa-chart-bar" title="{{ __('pages.about.stats_title', ['company' => $settings['company_name']]) }}">
            <div class="stats-grid">
                <div><div class="stat-val">24/7</div><div class="stat-lbl">{{ __('pages.about.stat_availability') }}</div></div>
                <div><div class="stat-val">45<em>min</em></div><div class="stat-lbl">{{ __('pages.about.stat_delay') }}</div></div>
                <div><div class="stat-val">100+</div><div class="stat-lbl">{{ __('pages.about.stat_brands') }}</div></div>
                <div><div class="stat-val">2</div><div class="stat-lbl">{{ __('pages.about.stat_brands_label') }}</div></div>
            </div>
        </x-sc>
        <x-sc num="1" title="{{ __('pages.about.mission_title') }}">
            <figure style="margin:0 0 16px"><img src="{{ asset('images/photos/equipe-camer-auto-key.webp') }}" alt="{{ __('pages.about.photo_alt', ['company' => $settings['company_name']]) }}" width="2000" height="1500" loading="lazy" style="width:100%;border-radius:var(--r)"><figcaption style="font-size:12.5px;color:var(--muted);margin-top:6px">{{ __('pages.about.photo_caption', ['company' => $settings['company_name']]) }}</figcaption></figure>
            <div class="text-block">
                <p>{{ __('pages.about.mission_text_1') }}</p>
                <p>{{ __('pages.about.mission_text_2') }}</p>
            </div>
        </x-sc>
        @endif
        <x-sc icon="fas fa-store" title="{{ __('pages.about.brands_title') }}" sub="{{ __('pages.about.brands_sub') }}">
            <div class="steps-grid">
                <a class="step-card" href="{{ route('home') }}" style="text-align:center;display:block"><img src="{{ asset('images/logo-camer-auto-key-160.png') }}" alt="{{ __('common.brand.logo_alt', ['name' => $settings['company_name']]) }}" width="90" height="90" style="margin:0 auto 10px;border-radius:50%"><b>{{ $settings['company_name'] }}</b><p>{{ __('pages.about.shop_text') }}</p></a>
                <a class="step-card" href="{{ route('garage') }}" style="text-align:center;display:block"><img src="{{ asset('images/logo-3k-auto-services.webp') }}" alt="{{ __('common.brand.logo_alt', ['name' => $settings['garage_name']]) }}" width="90" height="84" style="margin:0 auto 10px;border-radius:50%"><b>{{ $settings['garage_name'] }}</b><p>{{ __('pages.about.garage_text') }}</p></a>
            </div>
        </x-sc>
        @unless ($isGarage)
        <x-sc num="2" title="{{ __('pages.about.commitments_title') }}">
            <div class="steps-grid">
                <div class="step-card"><span class="n"><i class="fas fa-coins"></i></span><b>{{ __('pages.about.commitment_1_title') }}</b><p>{{ __('pages.about.commitment_1_text') }}</p></div>
                <div class="step-card"><span class="n"><i class="fas fa-shield-alt"></i></span><b>{{ __('pages.about.commitment_2_title') }}</b><p>{{ __('pages.about.commitment_2_text') }}</p></div>
                <div class="step-card"><span class="n"><i class="fas fa-bolt"></i></span><b>{{ __('pages.about.commitment_3_title') }}</b><p>{{ __('pages.about.commitment_3_text') }}</p></div>
                <div class="step-card"><span class="n"><i class="fas fa-award"></i></span><b>{{ __('pages.about.commitment_4_title') }}</b><p>{{ __('pages.about.commitment_4_text') }}</p></div>
            </div>
        </x-sc>
        @endunless
    </div>
    <aside>@include('partials.side-cta')</aside>
</div>
@endsection
