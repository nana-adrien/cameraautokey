{{--
    Carte de localisation : carte Google Maps intégrée (sans clé d'API) + itinéraire.
    Variables : $name, $logo (URL) ou $logos (liste d'URL), $address, $hours, $phone, $email (facultatif),
    $place ('shop' ou 'garage') : carte, itinéraire et Street View réglés dans l'administration.
    Le bouton Street View n'apparaît que si un lien a été enregistré.
--}}
@php
    ['map' => $mapEmbedUrl, 'directions' => $directions, 'url' => $openUrl, 'street' => $svUrl] = \App\Support\GoogleMaps::forPlace($place);
    $phoneHref = preg_replace('/\s+/', '', $phone ?? '');
    $viewId = 'loc-'.\Illuminate\Support\Str::slug($name);
@endphp
<div class="location-card">
    <div class="location-head">
        @foreach (array_filter($logos ?? [$logo ?? null]) as $logoUrl)
            <img src="{{ $logoUrl }}" alt="" width="52" height="52" loading="lazy">
        @endforeach
        <div>
            <b>{{ $name }}</b>
            <span><i class="fas fa-map-marker-alt"></i> {{ $address }}</span>
            @if (! empty($hours))<span><i class="far fa-clock"></i> {{ $hours }}</span>@endif
        </div>
    </div>
    @if ($svUrl)
        <div class="location-switch" role="group" aria-label="{{ __('common.location.view_type') }}">
            <button type="button" class="active" aria-pressed="true" data-view-target="{{ $viewId }}" data-view="map"><i class="fas fa-map"></i> {{ __('common.location.map') }}</button>
            <button type="button" aria-pressed="false" data-view-target="{{ $viewId }}" data-view="street"><i class="fas fa-street-view"></i> {{ __('common.location.street_view') }}</button>
        </div>
    @endif
    @if ($mapEmbedUrl)
        <div class="location-views" id="{{ $viewId }}">
            <iframe class="location-map" data-view-pane="map" title="Plan d’accès — {{ $name }}" src="{{ $mapEmbedUrl }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            @if ($svUrl)
                <iframe class="location-map" data-view-pane="street" data-src="{{ $svUrl }}" title="Street View — {{ $name }}" referrerpolicy="no-referrer-when-downgrade" allowfullscreen hidden></iframe>
            @endif
        </div>
    @else
        <div class="location-nomap"><i class="fas fa-map-marked-alt"></i> {{ __('common.location.no_map') }}</div>
    @endif
    <div class="location-actions">
        @if ($directions)<a href="{{ $directions }}" class="btn-red" target="_blank" rel="noopener"><i class="fas fa-route"></i> {{ __('common.location.directions') }}</a>@endif
        @if ($openUrl)<a href="{{ $openUrl }}" class="btn-outline" target="_blank" rel="noopener"><i class="fab fa-google"></i> {{ __('common.location.google_maps') }}</a>@endif
        @if ($phoneHref)<a href="tel:{{ $phoneHref }}" class="btn-outline"><i class="fas fa-phone-alt"></i> {{ $phone }}</a>@endif
        @if (! empty($email))<a href="mailto:{{ $email }}" class="btn-outline"><i class="fas fa-envelope"></i> {{ $email }}</a>@endif
    </div>
</div>

@once
    @push('scripts')
        <script src="{{ asset('js/location-views.js') }}?v=1"></script>
    @endpush
@endonce
