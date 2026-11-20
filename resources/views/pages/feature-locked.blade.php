@extends('layouts.site')
@section('title', $featureLabel)
@section('noindex', '1')

@section('content')
@include('partials.page-hero', ['image' => 'photos/cles-toyota-tacoma.webp', 'titleHtml' => __('pages.locked.title'), 'title' => $featureLabel, 'subtitle' => __('pages.locked.subtitle'), 'cta' => false, 'trust' => false])
<div class="content-wrap" style="max-width:760px">
    <x-sc icon="fas fa-tools" title="{{ $featureLabel }}">
        <p>{{ __('pages.locked.text') }}</p>
        <p style="margin-top:16px"><a class="btn-cta" href="{{ route('home') }}">{{ __('pages.confirmation.back_home') }}</a></p>
    </x-sc>
</div>
@endsection
