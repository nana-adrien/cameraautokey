{{-- Menu de CAMER AUTO KEY (clés auto). --}}
<li><a href="{{ route('home') }}" @class(['nav-active' => request()->routeIs('home')]) @if (request()->routeIs('home')) aria-current="page" @endif>{{ __('common.nav.home') }}</a></li>
<li @class(['has-sub', 'has-mega', 'nav-active' => request()->routeIs('services.*', 'brands.*')])>
    <a href="{{ route('services.index') }}">{{ __('common.nav.services') }}</a>
    <div class="sub-menu mega-menu">
        <div class="mega-col">
            <div class="mega-title">{{ __('common.footer.services') }}</div>
            @foreach ($navServices as $s)
                <a href="{{ route('services.show', $s) }}" @class(['current' => request()->is('service/'.$s->slug)])>{{ $s->tr('title') }}</a>
            @endforeach
        </div>
        <div class="mega-col">
            <div class="mega-title">{{ __('common.nav.brands') }}</div>
            <div class="mega-brand-grid">
                @foreach ($navBrands['auto'] ?? [] as $b)
                    <a href="{{ route('brands.show', $b) }}" @class(['current' => request()->is('service/reproduction-cle-'.$b->slug)])>{{ $b->name }}</a>
                @endforeach
            </div>
        </div>
        <div class="mega-col">
            <div class="mega-title">{{ __('common.nav.trucks') }}</div>
            @foreach ($navBrands['pl'] ?? [] as $b)
                <a href="{{ route('brands.show', $b) }}">{{ $b->name }}</a>
            @endforeach
            <div class="mega-title" style="margin-top:14px">{{ __('common.nav.two_wheelers') }}</div>
            @foreach (($navBrands['moto'] ?? collect())->take(5) as $b)
                <a href="{{ route('brands.show', $b) }}">{{ $b->name }}</a>
            @endforeach
            <a href="{{ route('brands.index') }}" class="is-highlight-link">{{ __('common.nav.all_brands', ['count' => $navBrands->flatten()->count()]) }}</a>
        </div>
    </div>
</li>
<li><a href="{{ route('about') }}" @class(['nav-active' => request()->routeIs('about')]) @if (request()->routeIs('about')) aria-current="page" @endif>{{ __('common.nav.about') }}</a></li>
<li><a href="{{ route('professionals') }}" @class(['nav-active' => request()->routeIs('professionals')]) @if (request()->routeIs('professionals')) aria-current="page" @endif>{{ __('common.nav.professionals') }}</a></li>
<li><a href="{{ route('become-technician') }}" @class(['nav-active' => request()->routeIs('become-technician')]) @if (request()->routeIs('become-technician')) aria-current="page" @endif>{{ __('common.nav.become_technician') }}</a></li>
<li><a href="{{ route('careers.index') }}" @class(['nav-active' => request()->routeIs('careers.*')]) @if (request()->routeIs('careers.*')) aria-current="page" @endif>{{ __('common.nav.careers') }}</a></li>
<li><a href="{{ route('faq') }}" @class(['nav-active' => request()->routeIs('faq')]) @if (request()->routeIs('faq')) aria-current="page" @endif>{{ __('common.nav.faq') }}</a></li>
<li><a href="{{ route('contact') }}" @class(['nav-active' => request()->routeIs('contact')]) @if (request()->routeIs('contact')) aria-current="page" @endif>{{ __('common.nav.contact') }}</a></li>
<li><a href="{{ route('home') }}#commande" class="nav-cta"><i class="fas fa-key"></i> {{ __('common.nav.my_key') }}</a></li>
