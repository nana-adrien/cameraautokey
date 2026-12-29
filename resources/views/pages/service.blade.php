@extends('layouts.site')
@section('title', $service->tr('title').' '.__('services.show.suffix'))
@section('description', \Illuminate\Support\Str::limit($service->tr('excerpt').' '.__('services.show.description_suffix'), 152))
@push('jsonld')
<script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::service($service->tr('title').' '.__('services.show.suffix'), $service->tr('excerpt'), $service->price_from)) !!}</script>
@endpush


@section('content')
@include('partials.page-hero', ['image' => 'photos/cles-toyota-tundra-blanc.webp', 
    'alert' => true,
    'title' => $service->tr('title'),
    'titleHtml' => e($service->tr('title')).'<br>'.__('services.show.suffix_html'),
    'subtitle' => e($service->tr('excerpt')).' <strong>'.e(__('services.show.hero_subtitle')).'</strong>',
    'badges' => [__('services.show.badges.0'), __('services.show.badges.1'), __('services.show.badges.2'), __('services.show.badges.3')],
    'crumb' => $service->tr('title'),
    'breadcrumbItems' => [[__('common.nav.services'), route('services.index')], [$service->tr('title'), null]],
])
@include('partials.service-body', [
    'lead' => '<strong>'.e($service->tr('title')).'</strong> — '.nl2br(e(\Illuminate\Support\Str::before($service->tr('content'), "\n\n"))).' '.__('services.show.lead_price', ['price' => '<strong>'.\App\Support\Money::fcfa($service->price_from).'</strong>']),
    'subject' => mb_strtolower($service->tr('title')),
    'priceFrom' => $service->price_from,
    'priceLimits' => $service->slug === 'reparation-telecommande-voiture' ? config('pricing.shell_repair') : null,
    'links' => $others->mapWithKeys(fn ($o) => [route('services.show', $o) => $o->tr('title')])->all(),
])
@endsection
