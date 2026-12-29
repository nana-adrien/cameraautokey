{{-- Pied de page de CAMER AUTO KEY : navigation, prestations et marques de clés. --}}
<div>
    <div class="ft-title">{{ __('common.footer.navigation') }}</div>
    <ul class="ft-links">
        <li><a href="{{ route('home') }}">– {{ __('common.footer.home') }}</a></li>
        <li><a href="{{ route('orders.track') }}">– {{ __('common.footer.track') }}</a></li>
        <li><a href="{{ \App\Support\Garage::sharedRoute('about') }}">– {{ __('common.footer.about') }}</a></li>
        <li><a href="{{ route('terms') }}">– {{ __('common.footer.terms') }}</a></li>
        <li><a href="{{ route('brands.index') }}">– {{ __('common.footer.brands') }}</a></li>
        <li><a href="{{ route('faq') }}">– {{ __('common.footer.faq') }}</a></li>
        <li><a href="{{ \App\Support\Garage::sharedRoute('contact') }}">– {{ __('common.footer.contact') }}</a></li>
        <li><a href="{{ \App\Support\Garage::sharedRoute('careers.index') }}">– {{ __('common.footer.careers') }}</a></li>
        <li><a href="{{ \App\Support\Garage::sharedRoute('become-technician') }}">– {{ __('common.footer.become') }}</a></li>
        <li><a href="{{ route('legal') }}">– {{ __('common.footer.legal') }}</a></li>
    </ul>
</div>
<div>
    <div class="ft-title">{{ __('common.footer.services') }}</div>
    <ul class="ft-links">
        @foreach ($navServices as $s)
            <li><a href="{{ route('services.show', $s) }}">– {{ $s->tr('title') }}</a></li>
        @endforeach
        <li><a href="{{ route('garage') }}">– {{ __('common.footer.garage') }}</a></li>
        <li><a href="{{ \App\Support\Garage::sharedRoute('professionals') }}">– {{ __('common.footer.professionals') }}</a></li>
    </ul>
</div>
<div>
    <div class="ft-title">{{ __('common.footer.brands_title') }}</div>
    <div class="ft-sub">{{ __('common.footer.cars') }}</div>
    <div class="bt-pills">
        @foreach ($navBrands['auto'] ?? [] as $b)
            <a href="{{ route('brands.show', $b) }}">{{ $b->name }}</a>
        @endforeach
    </div>
    <div class="ft-sub">{{ __('common.footer.trucks_bikes') }}</div>
    <div class="bt-pills">
        @foreach (collect($navBrands['pl'] ?? [])->merge($navBrands['moto'] ?? []) as $b)
            <a href="{{ route('brands.show', $b) }}">{{ $b->name }}</a>
        @endforeach
    </div>
</div>
