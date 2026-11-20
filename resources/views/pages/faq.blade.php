@extends('layouts.site')
@section('title', __('pages.faq.title'))
@section('description', __('pages.faq.description'))
@push('jsonld')
<script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::faq($faqs)) !!}</script>
@endpush


@section('content')
@include('partials.page-hero', ['image' => 'photos/cles-toyota-interieur.webp', 'titleHtml' => __('pages.faq.hero_title'), 'title' => __('pages.faq.title_label'), 'subtitle' => __('pages.faq.subtitle')])
<div class="content-wrap grid">
    <div>
        <x-sc icon="far fa-question-circle" title="{{ __('pages.faq.questions_title') }}">
            <div class="faq-list wide">
                @foreach ($faqs as $faq)
                    <details class="faq-item" @if ($loop->first) open @endif><summary>{{ $faq->tr('question') }}</summary><div class="faq-a">{{ $faq->tr('answer') }}</div></details>
                @endforeach
            </div>
        </x-sc>
    </div>
    <aside>@include('partials.side-cta')</aside>
</div>
@endsection
