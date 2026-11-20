@extends('layouts.site')
@section('title', $service->tr('title').' à Douala')
@section('description', \Illuminate\Support\Str::limit($service->tr('excerpt').' Boutique à Akwa, prix en FCFA annoncés avant intervention.', 152))
@push('jsonld')
<script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::service($service->tr('title').' à Douala', $service->tr('excerpt'), $service->price_from)) !!}</script>
@endpush


@section('content')
@include('partials.page-hero', ['image' => 'photos/cles-toyota-tundra-blanc.webp', 
    'alert' => true,
    'title' => $service->tr('title'),
    'titleHtml' => e($service->tr('title')).'<br>à <em>Douala</em>',
    'subtitle' => e($service->tr('excerpt')).' <strong>Prix confirmé avant de commencer, paiement après essai.</strong>',
    'badges' => ['🔑 Clé neuve sans l’ancienne', '📍 Boutique à Akwa', '📱 Orange Money / MTN MoMo', '🛡️ Garantie 1 mois'],
    'crumb' => $service->tr('title'),
    'breadcrumbItems' => [['Services', route('services.index')], [$service->tr('title'), null]],
])
@include('partials.service-body', [
    'lead' => '<strong>'.e($service->tr('title')).'</strong> — '.nl2br(e(\Illuminate\Support\Str::before($service->tr('content'), "\n\n"))).' À partir de <strong>'.\App\Support\Money::fcfa($service->price_from).'</strong> selon le modèle, tarif confirmé avant intervention.',
    'subject' => mb_strtolower($service->tr('title')),
    'priceFrom' => $service->price_from,
    'links' => $others->mapWithKeys(fn ($o) => [route('services.show', $o) => $o->tr('title')])->all(),
])
@endsection
