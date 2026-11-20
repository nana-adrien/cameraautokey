@extends('layouts.site')
@section('title', __('pages.terms.title'))
@section('description', __('pages.terms.description'))

@section('content')
@include('partials.page-hero', ['image' => 'photos/vidange-moteur.webp', 'titleHtml' => __('pages.terms.hero_title'), 'title' => __('pages.terms.title'), 'cta' => false, 'trust' => false])
<div class="content-wrap" style="max-width:900px">
    <x-sc num="1" title="{{ __('pages.terms.s1_title') }}"><div class="text-block"><p>{{ __('pages.terms.s1_text') }}</p></div></x-sc>
    <x-sc num="2" title="{{ __('pages.terms.s2_title') }}"><div class="text-block"><p>{{ __('pages.terms.s2_text') }}</p></div></x-sc>
    <x-sc num="3" title="{{ __('pages.terms.s3_title') }}"><div class="text-block"><p>{{ __('pages.terms.s3_text') }}</p></div></x-sc>
    <x-sc num="4" title="{{ __('pages.terms.s4_title') }}"><div class="text-block"><p>{{ __('pages.terms.s4_text') }}</p></div></x-sc>
    <x-sc num="5" title="{{ __('pages.about.commitment_4_title') }}"><div class="text-block"><p>{{ __('pages.terms.s5_text') }}</p><p><em>{{ __('pages.terms.s5_note') }}</em></p></div></x-sc>
</div>
@endsection
