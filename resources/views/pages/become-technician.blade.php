@extends('layouts.site')
@php $isGarage = \App\Support\Garage::isCurrent(request()); @endphp
@section('title_suffix', $settings[$isGarage ? 'garage_name' : 'company_name'])
@section('title', __('pages.become.title'))
@section('description', __($isGarage ? 'pages.become.garage_description' : 'pages.become.description'))

@section('content')
@include('partials.page-hero', ['image' => 'photos/installation-camera-360.webp', 'titleHtml' => __('pages.become.hero_title'), 'title' => __('pages.become.title_label'), 'subtitle' => __($isGarage ? 'pages.become.garage_subtitle' : 'pages.become.subtitle'), 'cta' => false, 'trust' => false])
<div class="content-wrap grid">
    <div>
        <x-sc num="1" title="{{ __('pages.become.why_title') }}">
            <div class="steps-grid">
                <div class="step-card"><span class="n">1</span><b>{{ __('pages.become.reason_1_title') }}</b><p>{{ __('pages.become.reason_1_text') }}</p></div>
                <div class="step-card"><span class="n">2</span><b>{{ __('pages.become.reason_2_title') }}</b><p>{{ __('pages.become.reason_2_text') }}</p></div>
                <div class="step-card"><span class="n">3</span><b>{{ __('pages.become.reason_3_title') }}</b><p>{{ __('pages.become.reason_3_text') }}</p></div>
                <div class="step-card"><span class="n">4</span><b>{{ __('pages.become.reason_4_title') }}</b><p>{{ __($isGarage ? 'pages.become.garage_reason_4_text' : 'pages.become.reason_4_text') }}</p></div>
            </div>
        </x-sc>
        <div class="flash-success" style="display:flex;gap:12px;align-items:center"><i class="fas fa-briefcase"></i><span>{!! __('pages.become.garage_job', ['garage' => e($settings['garage_name'])]) !!} <a href="{{ route('careers.index', ['entreprise' => '3k']) }}" style="text-decoration:underline">{{ __('pages.become.see_offer') }}</a></span></div>
        <x-sc num="2" title="{{ __('pages.become.apply_title') }}">
            @include('partials.message-form', ['type' => 'intervenant', 'messageLabel' => __('pages.become.apply_message'), 'button' => __('pages.become.apply_button')])
        </x-sc>
    </div>
    <aside>@include('partials.side-cta', ['sideTitle' => __('pages.become.question')])</aside>
</div>
@endsection
