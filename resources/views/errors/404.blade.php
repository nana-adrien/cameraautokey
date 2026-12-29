@extends('layouts.site')

@php
    $isGarage = \App\Support\Garage::isCurrent(request());
    $phone = $settings[$isGarage ? 'garage_phone' : 'phone'];
    $text = $isGarage ? 'garage' : 'shop';
    $links = $isGarage
        ? [
            [route('garage').'#prestations', 'fas fa-wrench', __('common.nav.garage_services')],
            [route('garage.appointment'), 'far fa-calendar-check', __('common.nav.appointment')],
            [route('garage').'#acces', 'fas fa-map-marker-alt', __('common.nav.access')],
            [route('careers.index', ['entreprise' => '3k']), 'fas fa-briefcase', __('common.nav.careers')],
        ]
        : [
            [route('services.index'), 'fas fa-key', __('common.nav.services')],
            [route('brands.index'), 'fas fa-car', __('common.nav.brands')],
            [route('contact'), 'fas fa-envelope', __('common.nav.contact')],
            [route('garage'), 'fas fa-wrench', __('common.nav.garage')],
        ];
@endphp

@section('title', __('common.not_found.seo_title'))
@section('title_suffix', $settings[$isGarage ? 'garage_name' : 'company_name'])
@section('noindex', '1')

@section('content')
    <section class="nf">
        <div class="container nf-inner">
            <p class="nf-code" role="img" aria-label="404">
                <span aria-hidden="true">4</span>
                @if ($isGarage)
                    {{-- Le zéro est une roue --}}
                    <svg class="nf-zero nf-wheel" viewBox="0 0 120 120" aria-hidden="true">
                        <circle cx="60" cy="60" r="49" fill="none" stroke="currentColor" stroke-width="18"/>
                        <g stroke="var(--red)" stroke-width="9" stroke-linecap="round">
                            @foreach ([0, 72, 144, 216, 288] as $angle)
                                <path d="M60 46V30" transform="rotate({{ $angle }} 60 60)"/>
                            @endforeach
                        </g>
                        <circle cx="60" cy="60" r="12" fill="var(--red)"/>
                    </svg>
                @else
                    {{-- Le zéro est une serrure --}}
                    <svg class="nf-zero nf-lock" viewBox="0 0 120 120" aria-hidden="true">
                        <circle cx="60" cy="60" r="49" fill="none" stroke="currentColor" stroke-width="18"/>
                        <path d="M60 34a14 14 0 0 0-7 26l-5 24a3 3 0 0 0 3 4h18a3 3 0 0 0 3-4l-5-24a14 14 0 0 0-7-26z" fill="var(--red)"/>
                    </svg>
                @endif
                <span aria-hidden="true">4</span>
            </p>
            <h1>{{ __("common.not_found.{$text}_title") }}</h1>
            <p class="nf-text">{{ __('common.not_found.text') }}</p>
            <div class="nf-actions">
                <a href="{{ $isGarage ? route('garage') : route('home') }}" class="btn-red">{{ __("common.not_found.{$text}_cta") }}</a>
                <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="btn-outline"><i class="fas fa-phone-alt" aria-hidden="true"></i> {{ $phone }}</a>
            </div>
            <nav class="nf-links" aria-label="{{ __('common.not_found.links') }}">
                @foreach ($links as [$url, $icon, $label])
                    <a href="{{ $url }}"><i class="{{ $icon }}" aria-hidden="true"></i> {{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </section>
@endsection
