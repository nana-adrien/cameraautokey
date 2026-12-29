@extends('layouts.site')
@php $isGarage = \App\Support\Garage::isCurrent(request()); @endphp
@section('title_suffix', $settings[$isGarage ? 'garage_name' : 'company_name'])
@section('title', __($isGarage ? 'pages.professionals.garage_title' : 'pages.professionals.title'))
@section('description', __($isGarage ? 'pages.professionals.garage_description' : 'pages.professionals.description'))

@section('content')
@include('partials.page-hero', ['image' => 'photos/cour-garage.webp', 'titleHtml' => __('pages.professionals.hero_title'), 'title' => __('pages.professionals.title_label'), 'subtitle' => __($isGarage ? 'pages.professionals.garage_subtitle' : 'pages.professionals.subtitle')])
<div class="content-wrap grid">
    <div>
        <x-sc num="1" title="{{ __('pages.professionals.solutions_title') }}">
            <div class="steps-grid">
                <div class="step-card"><span class="n"><i class="fas fa-truck"></i></span><b>{{ __('pages.professionals.sol_1_title') }}</b><p>{{ __($isGarage ? 'pages.professionals.garage_sol_1_text' : 'pages.professionals.sol_1_text') }}</p></div>
                <div class="step-card"><span class="n"><i class="fas fa-warehouse"></i></span><b>{!! __($isGarage ? 'pages.professionals.garage_sol_2_title' : 'pages.professionals.sol_2_title') !!}</b><p>{{ __($isGarage ? 'pages.professionals.garage_sol_2_text' : 'pages.professionals.sol_2_text') }}</p></div>
                <div class="step-card"><span class="n"><i class="fas fa-file-invoice"></i></span><b>{{ __('pages.professionals.sol_3_title') }}</b><p>{{ __('pages.professionals.sol_3_text') }}</p></div>
                <div class="step-card"><span class="n"><i class="fas fa-headset"></i></span><b>{{ __('pages.professionals.sol_4_title') }}</b><p>{{ __('pages.professionals.sol_4_text') }}</p></div>
            </div>
        </x-sc>
        <x-sc num="2" title="{{ __('pages.professionals.quote_title') }}" sub="{{ __('pages.professionals.quote_sub') }}">
            @include('partials.message-form', ['type' => 'professionnel', 'messageLabel' => __('pages.professionals.quote_message'), 'button' => __('pages.professionals.quote_button')])
        </x-sc>
    </div>
    <aside>@include('partials.side-cta')</aside>
</div>
@endsection
