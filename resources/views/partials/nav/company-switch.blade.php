{{-- Bascule entre les deux entreprises ; attend $isGarage et $settings. --}}
<nav class="company-switch" aria-label="{{ __('common.company.switch') }}">
    <a href="{{ route('home') }}" @class(['active' => ! $isGarage]) @unless ($isGarage) aria-current="true" @endunless>
        <img src="{{ asset('images/logo-camer-auto-key-160.png') }}" alt="" width="22" height="22"> CAMER AUTO KEY
    </a>
    <a href="{{ route('garage') }}" @class(['active' => $isGarage]) @if ($isGarage) aria-current="true" @endif>
        <img src="{{ asset('images/logo-3k-auto-services-160.png') }}" alt="" width="22" height="22"> 3K AUTO SERVICES
    </a>
</nav>
