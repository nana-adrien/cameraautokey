{{-- Colonne latérale des pages de 3K AUTO SERVICES : rendez-vous, puis coordonnées de la boutique de clés. --}}
<div class="sidebar-sticky">
    <x-sc icon="fas fa-tools" title="{{ $sideTitle ?? __('garage.side.title') }}" sub="{{ $settings['garage_hours'] }}" class="side-card">
        @unless (request()->routeIs('garage.appointment'))
            <a href="{{ route('garage.appointment') }}" class="btn-red">{{ __('garage.page.appointment') }}</a>
        @endunless
        <a href="tel:{{ preg_replace('/\s+/', '', $settings['garage_phone']) }}" class="btn-outline"><i class="fas fa-phone-alt"></i> {{ $settings['garage_phone'] }}</a>
        @if ($settings['garage_whatsapp'])<a href="https://wa.me/{{ $settings['garage_whatsapp'] }}" class="btn-outline" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> WhatsApp</a>@endif
        <div class="trust-list">
            <span class="trust-item"><span class="tdot"></span>{{ __('garage.page.why_1_title') }}</span>
            <span class="trust-item"><span class="tdot"></span>{{ __('garage.page.badge_quote') }}</span>
        </div>
    </x-sc>
    <x-sc icon="fas fa-key" title="{{ __('garage.service_page.key_title') }}" sub="{{ $settings['company_name'] }}">
        <p style="font-size:13.5px;color:var(--muted);margin-bottom:10px">{{ __('garage.service_page.key_text') }}</p>
        @include('partials.company-info', ['company' => 'shop'])
        <a href="{{ route('home') }}" class="btn-outline" style="justify-content:center;width:100%"><i class="fas fa-key"></i> {{ __('garage.service_page.key_button') }}</a>
    </x-sc>
</div>
