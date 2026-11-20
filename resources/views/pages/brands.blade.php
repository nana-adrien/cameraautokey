@extends('layouts.site')
@section('title', __('services.brands.title'))
@section('description', __('services.brands.description'))

@section('content')
@include('partials.page-hero', ['image' => 'photos/cles-acura-rdx.webp', 'position' => '50% 60%', 'titleHtml' => __('services.brands.hero_title'), 'title' => __('pages.about.stat_brands'), 'subtitle' => __('services.brands.subtitle')])
<div class="content-wrap">
    @php $i = 0; @endphp
    @foreach (array_keys(\App\Models\Brand::CATEGORIES) as $cat)
        @if (isset($brands[$cat]))
            <x-sc :num="++$i" :title="__('services.brands.category_'.$cat)" :sub="trans_choice('services.brands.count', $brands[$cat]->count())">
                <div class="brand-grid compact">
                    @foreach ($brands[$cat] as $brand)
                        <x-brand-logo :brand="$brand" />
                    @endforeach
                </div>
            </x-sc>
        @endif
    @endforeach
</div>
@endsection
