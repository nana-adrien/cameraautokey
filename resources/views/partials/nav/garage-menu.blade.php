{{-- Menu de 3K AUTO SERVICES (garage). --}}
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
<li @class(['has-sub', 'nav-active' => request()->routeIs('about', 'garage.gallery')])>
    <a href="{{ route('about', ['entreprise' => '3k']) }}">{{ __('common.nav.about') }}</a>
    <div class="sub-menu">
        <a href="{{ route('about', ['entreprise' => '3k']) }}" @class(['current' => request()->routeIs('about')])>{{ __('common.nav.who_we_are') }}</a>
        <a href="{{ route('garage.gallery') }}" @class(['current' => request()->routeIs('garage.gallery')])>{{ __('common.nav.workshop') }}</a>
    </div>
</li>
<li><a href="{{ route('professionals', ['entreprise' => '3k']) }}" @class(['nav-active' => request()->routeIs('professionals')]) @if (request()->routeIs('professionals')) aria-current="page" @endif>{{ __('common.nav.professionals') }}</a></li>
<li @class(['has-sub', 'nav-active' => request()->routeIs('careers.*', 'become-technician')])>
    <a href="{{ route('careers.index', ['entreprise' => '3k']) }}">{{ __('common.nav.careers') }}</a>
    <div class="sub-menu">
        <a href="{{ route('careers.index', ['entreprise' => '3k']) }}" @class(['current' => request()->routeIs('careers.*')])>{{ __('common.nav.job_offers') }}</a>
        <a href="{{ route('become-technician', ['entreprise' => '3k']) }}" @class(['current' => request()->routeIs('become-technician')])>{{ __('common.nav.become_technician') }}</a>
    </div>
</li>
<li><a href="{{ route('garage.faq') }}" @class(['nav-active' => request()->routeIs('garage.faq')]) @if (request()->routeIs('garage.faq')) aria-current="page" @endif>{{ __('common.nav.faq') }}</a></li>
<li><a href="{{ route('contact', ['entreprise' => '3k']) }}" @class(['nav-active' => request()->routeIs('contact')]) @if (request()->routeIs('contact')) aria-current="page" @endif>{{ __('common.nav.contact') }}</a></li>
<li><a href="{{ route('garage.appointment') }}" class="nav-cta" @if (request()->routeIs('garage.appointment')) aria-current="page" @endif><i class="far fa-calendar-check"></i> {{ __('common.nav.appointment') }}</a></li>
