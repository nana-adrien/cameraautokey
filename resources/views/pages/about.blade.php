@extends('layouts.site')
@section('title', __('pages.about.title'))
@section('description', __('pages.about.description'))

@section('content')
@include('partials.page-hero', ['image' => 'photos/equipe-camer-auto-key.webp', 'position' => '50% 30%', 'titleHtml' => __('pages.about.hero_title'), 'title' => __('pages.about.title_label'), 'subtitle' => __('pages.about.subtitle', ['company' => e($settings['company_name'])])])
<div class="content-wrap grid">
    <div>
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
        <x-sc icon="fas fa-store" title="{{ __('pages.about.brands_title') }}" sub="{{ __('pages.about.brands_sub') }}">
            <div class="steps-grid">
                <div class="step-card" style="text-align:center"><img src="{{ asset('images/logo-camer-auto-key-160.png') }}" alt="{{ __('common.brand.logo_alt', ['name' => $settings['company_name']]) }}" width="90" height="90" style="margin:0 auto 10px;border-radius:50%"><b>{{ $settings['company_name'] }}</b><p>{{ __('pages.about.shop_text') }}</p></div>
                <a class="step-card" href="{{ route('garage') }}" style="text-align:center;display:block"><img src="{{ asset('images/logo-3k-auto-services.webp') }}" alt="{{ __('common.brand.logo_alt', ['name' => $settings['garage_name']]) }}" width="90" height="84" style="margin:0 auto 10px;border-radius:50%"><b>{{ $settings['garage_name'] }}</b><p>{{ __('pages.about.garage_text') }}</p></a>
            </div>
        </x-sc>
        <x-sc num="2" title="{{ __('pages.about.commitments_title') }}">
            <div class="steps-grid">
                <div class="step-card"><span class="n"><i class="fas fa-coins"></i></span><b>{{ __('pages.about.commitment_1_title') }}</b><p>{{ __('pages.about.commitment_1_text') }}</p></div>
                <div class="step-card"><span class="n"><i class="fas fa-shield-alt"></i></span><b>{{ __('pages.about.commitment_2_title') }}</b><p>{{ __('pages.about.commitment_2_text') }}</p></div>
                <div class="step-card"><span class="n"><i class="fas fa-bolt"></i></span><b>{{ __('pages.about.commitment_3_title') }}</b><p>{{ __('pages.about.commitment_3_text') }}</p></div>
                <div class="step-card"><span class="n"><i class="fas fa-award"></i></span><b>{{ __('pages.about.commitment_4_title') }}</b><p>{{ __('pages.about.commitment_4_text') }}</p></div>
            </div>
        </x-sc>
    </div>
    <aside>@include('partials.side-cta')</aside>
</div>
@endsection
