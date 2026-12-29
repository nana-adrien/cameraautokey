{{-- Coordonnées de l'autre entreprise : $company ('shop' ou 'garage'), $class facultatif. --}}
@php
    $infoPhone = $settings[$company === 'garage' ? 'garage_phone' : 'phone'];
@endphp
<ul class="company-info {{ $class ?? '' }}">
    <li><i class="fas fa-map-marker-alt" aria-hidden="true"></i> <span>{{ $settings[$company === 'garage' ? 'garage_address' : 'address'] }}</span></li>
    <li><i class="far fa-clock" aria-hidden="true"></i> <span>{{ $settings[$company === 'garage' ? 'garage_hours' : 'opening_hours'] }}</span></li>
    <li><i class="fas fa-phone-alt" aria-hidden="true"></i> <a href="tel:{{ preg_replace('/\s+/', '', $infoPhone) }}">{{ $infoPhone }}</a></li>
</ul>
