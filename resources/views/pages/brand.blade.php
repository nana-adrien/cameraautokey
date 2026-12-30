@extends('layouts.site')
@section('title', __('services.brand.title', ['brand' => $brand->name]))
@section('description', \Illuminate\Support\Str::limit(__('services.brand.description_prefix', ['brand' => $brand->name]).$brand->tr('description').__('services.brand.description_suffix'), 152))
@push('jsonld')
<script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::brandService($brand)) !!}</script>
@endpush


@section('content')
@include('partials.page-hero', ['image' => 'photos/cles-toyota-interieur.webp', 
    'alert' => true,
    'logo' => $brand->logoUrl(),
    'title' => __('services.brand.hero_title', ['brand' => $brand->name]),
    'titleHtml' => __('services.brand.hero_html', ['brand' => e($brand->name)]),
    'subtitle' => e($brand->tr('description')).' <strong>'.e(__('services.brand.hero_subtitle_suffix')).'</strong>',
    'badges' => [__('services.brand.badges.0', ['brand' => $brand->name]), __('services.brand.badges.1'), __('services.brand.badges.2')],
    'crumb' => __('services.brand.crumb', ['brand' => $brand->name]),
    'breadcrumbItems' => [[__('common.footer.brands_title'), route('brands.index')], [__('services.brand.breadcrumb', ['brand' => $brand->name]), null]],
])
@include('partials.service-body', [
    'lead' => __('services.brand.lead', ['brand' => e($brand->name), 'category' => e(mb_strtolower($brand->categoryLabel()))]),
    'subject' => __('services.brand.subject', ['brand' => $brand->name]),
    'priceRows' => \App\Support\Pricing::keyRows(),
    'links' => $services->mapWithKeys(fn ($s) => [route('services.show', $s) => $s->tr('title')])->all(),
    'linksTitle' => __('services.brand.links_title', ['brand' => $brand->name]),
])
@endsection
