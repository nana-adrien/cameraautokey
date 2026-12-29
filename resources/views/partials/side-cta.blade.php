@if (\App\Support\Garage::isCurrent(request()))
@include('partials.side-garage')
@else
@php $tel = preg_replace('/\s+/', '', $settings['phone']); @endphp
<div class="sidebar-sticky">
    <x-sc icon="fas fa-bolt" title="{{ $sideTitle ?? __('common.side.title') }}" sub="{{ __('common.side.sub') }}" class="side-card">
        <a href="{{ route('home') }}#commande" class="btn-red">{{ __('common.side.online') }}</a>
        <a href="tel:{{ $tel }}" class="btn-outline"><i class="fas fa-phone-alt"></i> {{ $settings['phone'] }}</a>
        <div class="trust-list">
            <span class="trust-item"><span class="tdot"></span>{{ __('common.side.price_before') }}</span>
            <span class="trust-item"><span class="tdot"></span>{{ __('common.side.pay_after') }}</span>
            <span class="trust-item"><span class="tdot"></span>{{ __('common.side.warranty') }}</span>
        </div>
    </x-sc>
    @isset($links)
        <x-sc icon="fas fa-list" title="{{ $linksTitle ?? __('common.side.other_services') }}">
            <div class="link-list">
                @foreach ($links as $href => $text)
                    <a href="{{ $href }}"><i class="fas fa-angle-right" style="color:var(--red)"></i> {{ $text }}</a>
                @endforeach
            </div>
        </x-sc>
    @endisset
    <x-sc icon="fas fa-tools" title="{{ __('common.side.garage_title') }}" sub="{{ $settings['garage_name'] }}">
        <div class="key-cross">
            <img src="{{ asset('images/logo-3k-auto-services.webp') }}" alt="" width="54" height="50" loading="lazy">
            <p style="font-size:13.5px;color:var(--muted)">{{ __('common.side.garage_text') }}</p>
        </div>
        @include('partials.company-info', ['company' => 'garage'])
        <a href="{{ route('garage') }}" class="btn-outline" style="justify-content:center;width:100%;margin-top:10px"><i class="fas fa-wrench"></i> {{ __('common.side.garage_cta') }}</a>
    </x-sc>
</div>
@endif
