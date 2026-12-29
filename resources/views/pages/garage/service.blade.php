@extends('layouts.site')
@section('title', $service['seo_title'])
@section('title_suffix', '3K Auto Services')
@section('og_image', config('seo.og_image_garage'))
@section('geo', $settings['garage_lat'].';'.$settings['garage_lng'])
@section('description', \Illuminate\Support\Str::limit($service['excerpt'].' '.__('garage.service_page.description_suffix'), 152))

@php $gWa = $settings['garage_whatsapp']; @endphp

@push('jsonld')
<script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::garageService($service)) !!}</script>
@endpush

@section('content')
@include('partials.page-hero', [
    'image' => 'photos/'.(in_array($service['photo'], ['diagnostic-tablette.webp', 'pont-elevateur-toyota.webp']) ? 'f150-pont-elevateur.webp' : $service['photo']),
    'title' => $service['title'],
    'titleHtml' => __('garage.service_page.title_html', ['title' => e($service['title'])]),
    'subtitle' => e($service['excerpt']).' <strong>'.e(__('garage.service_page.quote_note')).'</strong>',
    'cta' => false,
    'trust' => false,
    'logo' => asset('images/logo-3k-auto-services.webp'),
    'badges' => ['🔧 '.$settings['garage_name'], __('garage.service_page.badge_place'), '🕗 '.$settings['garage_hours']],
    'crumb' => $service['title'],
    'breadcrumbRoot' => [__('common.nav.garage'), route('garage')],
    'breadcrumbItems' => [[$service['title'], null]],
])

<div class="content-wrap grid">
    <div>
        <x-sc icon="{{ $service['icon'] }}" title="{{ __('garage.service_page.at_garage', ['title' => $service['title']]) }}">
            <div class="g-service-detail">
                <div class="text-block">
                    <p>{{ $service['intro'] }}</p>
                    <h3>{{ __('garage.service_page.what_we_do') }}</h3>
                    <ul class="g-points">
                        @foreach ($service['points'] as $point)
                            <li><i class="fas fa-check"></i> {{ $point }}</li>
                        @endforeach
                    </ul>
                </div>
                <img src="{{ asset('images/photos/thumbs/'.$service['photo']) }}" alt="{{ __('garage.service_page.photo_alt', ['title' => $service['title']]) }}" width="800" height="600" loading="lazy">
            </div>
        </x-sc>

        <x-sc num="1" title="{{ __('garage.service_page.how_title') }}">
            <div class="steps-grid">
                <div class="step-card"><span class="n">1</span><b>{{ __('garage.service_page.step_1_title') }}</b><p>{{ __('garage.service_page.step_1_text') }}</p></div>
                <div class="step-card"><span class="n">2</span><b>{{ __('garage.service_page.step_2_title') }}</b><p>{{ __('garage.service_page.step_2_text') }}</p></div>
                <div class="step-card"><span class="n">3</span><b>{{ __('garage.service_page.step_3_title') }}</b><p>{{ __('garage.service_page.step_3_text') }}</p></div>
                <div class="step-card"><span class="n">4</span><b>{{ __('garage.service_page.step_4_title') }}</b><p>{{ __('garage.service_page.step_4_text') }}</p></div>
            </div>
        </x-sc>

        <div class="seo-cta g-cta-band">
            <h3>{{ __('garage.service_page.cta_title') }}</h3>
            <p>{{ __('garage.service_page.cta_text') }}</p>
            @if ($gWa)<a href="https://wa.me/{{ $gWa }}" class="btn-white" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> {{ __('garage.service_page.cta_button') }}</a>@endif
        </div>
    </div>
    <aside>
        <div class="sidebar-sticky">
            <x-sc icon="fas fa-tools" title="{{ __('garage.service_page.others') }}" sub="{{ $settings['garage_name'] }}">
                <div class="link-list">
                    @foreach ($others as $oslug => $o)
                        <a href="{{ route('garage.service', $oslug) }}"><i class="{{ $o['icon'] }}" style="color:var(--red);width:18px"></i> {{ $o['title'] }}</a>
                    @endforeach
                </div>
            </x-sc>
            <x-sc icon="fas fa-key" title="{{ __('garage.service_page.key_title') }}" sub="{{ $settings['company_name'] }}">
                <p style="font-size:13.5px;color:var(--muted);margin-bottom:10px">{{ __('garage.service_page.key_text') }}</p>
                @include('partials.company-info', ['company' => 'shop'])
                <a href="{{ route('home') }}" class="btn-outline" style="justify-content:center;width:100%"><i class="fas fa-key"></i> {{ __('garage.service_page.key_button') }}</a>
            </x-sc>
        </div>
    </aside>
</div>
@endsection
