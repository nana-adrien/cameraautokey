@extends('layouts.site')
@section('title', __('pages.legal.title'))
@section('description', __('pages.legal.description'))

@section('content')
@include('partials.page-hero', ['image' => 'photos/atelier-cour.webp', 'title' => __('pages.legal.title'), 'cta' => false, 'trust' => false])
<div class="content-wrap" style="max-width:900px">
    <x-sc num="1" title="{{ __('pages.legal.publisher') }}">
        <div class="text-block"><p>{!! __('pages.legal.publisher_text', ['company' => e($settings['company_name']), 'address' => e($settings['address']), 'email' => e($settings['email']), 'phone' => e($settings['phone'])]) !!}</p><p><em>{{ __('pages.legal.to_complete') }}</em></p></div>
    </x-sc>
    <x-sc num="2" title="{{ __('pages.legal.hosting') }}"><div class="text-block"><p><em>{{ __('pages.legal.hosting_text') }}</em></p></div></x-sc>
    <x-sc num="3" title="{{ __('pages.legal.data') }}">
        <div class="text-block"><p>{!! __('pages.legal.data_text', ['email' => e($settings['email'])]) !!}</p></div>
    </x-sc>
</div>
@endsection
