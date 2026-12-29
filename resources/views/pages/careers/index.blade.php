@extends('layouts.site')
@section('title', __('pages.careers.index_title'))
@section('description', __('pages.careers.index_description'))

@section('content')
@include('partials.page-hero', ['image' => 'photos/installation-camera-recul.webp', 'titleHtml' => __('pages.careers.hero_title'), 'title' => __('pages.careers.title_label'), 'subtitle' => __('pages.careers.subtitle'), 'cta' => false, 'trust' => false])
<div class="content-wrap">
    <nav class="job-filter" aria-label="{{ __('pages.careers.filter_aria') }}">
        <a href="{{ route('careers.index') }}" @class(['active' => $company === ''])>{{ __('pages.careers.all_offers') }}</a>
        @foreach (\App\Models\JobOffer::COMPANIES as $key => $label)
            <a href="{{ route('careers.index', ['entreprise' => $key]) }}" @class(['active' => $company === $key])>{{ $label }}</a>
        @endforeach
    </nav>

    @if ($offers->isEmpty())
        <x-sc icon="fas fa-briefcase" title="{{ __('pages.careers.empty_title') }}">
            <p>{!! __('pages.careers.empty_text', ['url' => \App\Support\Garage::sharedRoute('contact')]) !!}</p>
        </x-sc>
    @else
        <div class="card-grid">
            @foreach ($offers as $offer)
                <a class="svc-card job-card" href="{{ route('careers.show', $offer) }}">
                    <span class="job-company">{{ $offer->companyLabel() }}</span>
                    <b>{{ $offer->tr('title') }}</b>
                    <div class="job-meta">
                        <span><i class="fas fa-file-signature"></i> {{ $offer->tr('contract_type') }}</span>
                        <span><i class="fas fa-map-marker-alt"></i> {{ $offer->tr('location') }}</span>
                        @if ($offer->closes_at)<span><i class="far fa-calendar"></i> {{ __('pages.careers.until', ['date' => $offer->closes_at->format('d/m/Y')]) }}</span>@endif
                    </div>
                    <p>{{ $offer->tr('summary') }}</p>
                    <span>{{ __('pages.careers.see_offer') }}</span>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
