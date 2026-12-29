@extends('layouts.site')
@section('title', __('pages.professionals.title'))
@section('description', __('pages.professionals.description'))

@section('content')
@include('partials.page-hero', ['image' => 'photos/cour-atelier.webp', 'titleHtml' => __('pages.professionals.hero_title'), 'title' => __('pages.professionals.title_label'), 'subtitle' => __('pages.professionals.subtitle')])
<div class="content-wrap grid">
    <div>
        <x-sc num="1" title="{{ __('pages.professionals.solutions_title') }}">
            <div class="steps-grid">
                <div class="step-card"><span class="n"><i class="fas fa-truck"></i></span><b>{{ __('pages.professionals.sol_1_title') }}</b><p>{{ __('pages.professionals.sol_1_text') }}</p></div>
                <div class="step-card"><span class="n"><i class="fas fa-warehouse"></i></span><b>{!! __('pages.professionals.sol_2_title') !!}</b><p>{{ __('pages.professionals.sol_2_text') }}</p></div>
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
