{{-- Menu de 3K AUTO SERVICES (garage). --}}
@php $garagePhone = preg_replace('/\s+/', '', $settings['garage_phone']); @endphp
<li><a href="{{ route('garage') }}" @class(['nav-active' => request()->routeIs('garage')]) @if (request()->routeIs('garage')) aria-current="page" @endif>{{ __('common.nav.home') }}</a></li>
<li @class(['has-sub', 'has-mega', 'nav-active' => request()->routeIs('garage.service')])>
    <a href="{{ route('garage') }}#prestations">{{ __('common.nav.garage_services') }}</a>
    <div class="sub-menu mega-menu garage-menu">
        <div class="mega-col">
            <div class="mega-title">{{ __('common.nav.garage_mech') }}</div>
            @foreach (array_slice($garageServices, 0, 5, true) as $gslug => $gs)
                <a href="{{ route('garage.service', $gslug) }}" @class(['current' => request()->routeIs('garage.service') && request()->route('slug') === $gslug])>{{ $gs['title'] }}</a>
            @endforeach
        </div>
        <div class="mega-col">
            <div class="mega-title">{{ __('common.nav.garage_equip') }}</div>
            @foreach (array_slice($garageServices, 5, null, true) as $gslug => $gs)
                <a href="{{ route('garage.service', $gslug) }}" @class(['current' => request()->routeIs('garage.service') && request()->route('slug') === $gslug])>{{ $gs['title'] }}</a>
            @endforeach
            <a href="{{ route('garage') }}#prestations" class="is-highlight-link">{{ __('common.nav.all_garage_services') }}</a>
        </div>
    </div>
</li>
<li><a href="{{ route('garage') }}#atelier">{{ __('common.nav.workshop') }}</a></li>
<li><a href="{{ route('careers.index', ['entreprise' => '3k']) }}" @class(['nav-active' => request()->routeIs('careers.*')]) @if (request()->routeIs('careers.*')) aria-current="page" @endif>{{ __('common.nav.careers') }}</a></li>
<li><a href="{{ route('garage') }}#faq">{{ __('common.nav.faq') }}</a></li>
<li><a href="{{ route('contact', ['entreprise' => '3k']) }}" @class(['nav-active' => request()->routeIs('contact')]) @if (request()->routeIs('contact')) aria-current="page" @endif>{{ __('common.nav.contact') }}</a></li>
<li>
    @if ($settings['garage_whatsapp'])
        <a href="https://wa.me/{{ $settings['garage_whatsapp'] }}" class="nav-cta" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> {{ __('common.nav.appointment') }}</a>
    @else
        <a href="tel:{{ $garagePhone }}" class="nav-cta"><i class="fas fa-phone-alt"></i> {{ __('common.nav.appointment') }}</a>
    @endif
</li>
