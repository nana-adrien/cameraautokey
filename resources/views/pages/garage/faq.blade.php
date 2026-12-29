@extends('layouts.site')
@section('title', __('garage.faq_page.seo_title'))
@section('title_suffix', '3K Auto Services')
@section('description', __('garage.faq_page.seo_description'))
@section('og_image', config('seo.og_image_garage'))
@section('geo', $settings['garage_lat'].';'.$settings['garage_lng'])
@push('jsonld')
<script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::faqFromArray(\App\Support\Garage::faqs())) !!}</script>
@endpush

@section('content')
@include('partials.page-hero', ['image' => 'photos/mecanicien-sous-capot.webp', 'titleHtml' => __('pages.faq.hero_title'), 'title' => __('pages.faq.title_label'), 'subtitle' => __('garage.faq_page.subtitle')])
<div class="content-wrap grid">
    <div>
        <x-sc icon="far fa-question-circle" title="{{ __('pages.faq.questions_title') }}">
            <div class="faq-list wide">
                @foreach (\App\Support\Garage::faqs() as [$question, $answer])
                    <details class="faq-item" @if ($loop->first) open @endif><summary>{{ $question }}</summary><div class="faq-a">{{ $answer }}</div></details>
                @endforeach
            </div>
        </x-sc>
    </div>
    <aside>@include('partials.side-cta')</aside>
</div>
@endsection
