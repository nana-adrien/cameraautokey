{{-- Pied de page de 3K AUTO SERVICES : navigation et prestations du garage. --}}
<div>
    <div class="ft-title">{{ __('common.footer.navigation') }}</div>
    <ul class="ft-links">
        <li><a href="{{ route('garage') }}">– {{ __('common.footer.home') }}</a></li>
        <li><a href="{{ route('garage.appointment') }}">– {{ __('common.footer.appointment') }}</a></li>
        <li><a href="{{ route('about', ['entreprise' => '3k']) }}">– {{ __('common.footer.about') }}</a></li>
        <li><a href="{{ route('garage.gallery') }}">– {{ __('common.nav.workshop') }}</a></li>
        <li><a href="{{ route('garage.faq') }}">– {{ __('common.footer.faq') }}</a></li>
        <li><a href="{{ route('contact', ['entreprise' => '3k']) }}">– {{ __('common.footer.contact') }}</a></li>
        <li><a href="{{ route('careers.index', ['entreprise' => '3k']) }}">– {{ __('common.footer.careers') }}</a></li>
        <li><a href="{{ route('become-technician', ['entreprise' => '3k']) }}">– {{ __('common.footer.become') }}</a></li>
        <li><a href="{{ route('legal', ['entreprise' => '3k']) }}">– {{ __('common.footer.legal') }}</a></li>
    </ul>
</div>
<div>
    <div class="ft-title">{{ __('common.nav.garage_mech') }}</div>
    <ul class="ft-links">
        @foreach (array_slice($garageServices, 0, 5, true) as $slug => $garageService)
            <li><a href="{{ route('garage.service', $slug) }}">– {{ $garageService['title'] }}</a></li>
        @endforeach
    </ul>
</div>
<div>
    <div class="ft-title">{{ __('common.nav.garage_equip') }}</div>
    <ul class="ft-links">
        @foreach (array_slice($garageServices, 5, null, true) as $slug => $garageService)
            <li><a href="{{ route('garage.service', $slug) }}">– {{ $garageService['title'] }}</a></li>
        @endforeach
        <li><a href="{{ route('professionals', ['entreprise' => '3k']) }}">– {{ __('common.footer.professionals') }}</a></li>
    </ul>
</div>
