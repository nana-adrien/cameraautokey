@extends('layouts.site')
@section('title', __('services.index.seo_title'))
@section('description', __('services.index.description'))

@section('content')
@include('partials.page-hero', ['image' => 'photos/mecanicien-capot-toyota.webp', 'titleHtml' => __('services.index.hero_title'), 'title' => __('services.index.title'), 'subtitle' => __('services.index.subtitle')])
<div class="content-wrap">
    <div class="card-grid">
        @foreach ($services as $service)
            <a class="svc-card" href="{{ route('services.show', $service) }}">
                <span class="ic">{{ $service->icon }}</span>
                <b>{{ $service->tr('title') }}</b>
                <p>{{ $service->tr('excerpt') }}</p>
                <span>{{ __('common.common.discover') }}</span>
            </a>
        @endforeach
    </div>
</div>
@endsection
