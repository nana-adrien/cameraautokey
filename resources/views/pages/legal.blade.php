@extends('layouts.site')
@section('title', __('pages.legal.title'))
@section('description', __('pages.legal.description'))

@php
    $publishers = [
        ['name' => $settings['company_name'], 'activity' => __('pages.legal.shop_activity'), 'address' => $settings['address'], 'phone' => $settings['phone'], 'email' => $settings['email'], 'url' => route('home')],
        ['name' => $settings['garage_name'], 'activity' => __('pages.legal.garage_activity'), 'address' => $settings['garage_address'], 'phone' => $settings['garage_phone'], 'email' => $settings['garage_email'] ?: $settings['email'], 'url' => route('garage')],
    ];
@endphp

@section('content')
@include('partials.page-hero', ['image' => 'photos/cour-garage.webp', 'title' => __('pages.legal.title'), 'cta' => false, 'trust' => false])
<div class="content-wrap" style="max-width:900px">
    <x-sc num="1" title="{{ __('pages.legal.publisher') }}">
        <div class="text-block">
            <p>{{ __('pages.legal.publisher_intro') }}</p>
            @foreach ($publishers as $publisher)
                <p>
                    <strong>{{ $publisher['name'] }}</strong> — {{ $publisher['activity'] }}<br>
                    {{ __('pages.legal.address') }} : {{ $publisher['address'] }}, {{ __('pages.legal.country') }}<br>
                    {{ __('pages.legal.phone') }} : <a href="tel:{{ preg_replace('/\s+/', '', $publisher['phone']) }}">{{ $publisher['phone'] }}</a><br>
                    {{ __('pages.legal.email') }} : <a href="mailto:{{ $publisher['email'] }}">{{ $publisher['email'] }}</a><br>
                    {{ __('pages.legal.website') }} : <a href="{{ $publisher['url'] }}">{{ preg_replace('#^https?://#', '', $publisher['url']) }}</a>
                </p>
            @endforeach
        </div>
    </x-sc>
    <x-sc num="2" title="{{ __('pages.legal.hosting') }}">
        <div class="text-block"><p><strong>LWS (Ligne Web Services)</strong>, {{ __('pages.legal.hosting_form') }}<br>10 rue Penthièvre, 75008 Paris, France<br>RCS Paris B 851 993 683<br><a href="https://www.lws.fr" target="_blank" rel="noopener">www.lws.fr</a></p></div>
    </x-sc>
    @foreach (['data', 'cookies', 'third_parties', 'property', 'liability'] as $section)
        <x-sc :num="$loop->iteration + 2" title="{{ __('pages.legal.'.$section) }}">
            <div class="text-block">
                @foreach (__('pages.legal.'.$section.'_paragraphs', ['email' => $settings['email']]) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </x-sc>
    @endforeach
</div>
@endsection
