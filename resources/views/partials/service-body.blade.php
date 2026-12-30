{{--
    Corps commun des pages service et marque.
    Variables : $lead (HTML), $subject (ex. « perte totale de clés »), $priceFrom (int), $faqs, $brands, $testimonials, $links,
    $priceLimits (min et max à ne pas dépasser), facultatif
    $priceRows (libellé => fourchette) remplace le tableau par véhicule calculé depuis $priceFrom
--}}
@php
    $tel = preg_replace('/\s+/', '', $settings['phone']);
    $rows = [
        [__('services.body.row_car'), 1, 1.6],
        [__('services.body.row_suv'), 1.3, 2.2],
        [__('services.body.row_premium'), 1.8, 2.8],
        [__('services.body.row_truck'), 1.4, 2.4],
        [__('services.body.row_moto'), 0.6, 1.2],
    ];
    $round = fn ($n) => \App\Support\Money::fcfa(min(max(round($n / 5000) * 5000, $priceLimits['min'] ?? 0), $priceLimits['max'] ?? INF));
    $zones = ['Douala – Akwa', 'Bonanjo', 'Bonapriso', 'Bali', 'Deïdo', 'Bonabéri', 'Bonamoussadi', 'Makepe', 'Kotto', 'Logpom', 'Ndokoti', 'Bassa', 'PK14', 'Yaoundé', 'Kribi', 'Limbé', 'Buea', 'Edéa', 'Bafoussam', 'Bamenda'];
@endphp
<div class="content-wrap grid">
    <div>
        <p class="lead-text">{!! $lead !!}</p>

        <x-sc icon="fas fa-check-double" title="{{ __('services.body.why_title', ['company' => $settings['company_name']]) }}" sub="{{ __('services.body.why_sub') }}">
            <div class="stats-grid">
                <div><div class="stat-val">{{ __('services.body.stat_shop') }}</div><div class="stat-lbl">{{ __('services.body.stat_shop_label') }}</div></div>
                <div><div class="stat-val">5</div><div class="stat-lbl">{{ __('services.body.stat_keys_label') }}</div></div>
                <div><div class="stat-val">{{ __('services.body.stat_currency') }}</div><div class="stat-lbl">{{ __('services.body.stat_currency_label') }}</div></div>
                <div><div class="stat-val">{!! __('services.body.stat_warranty') !!}</div><div class="stat-lbl">{{ __('services.body.stat_warranty_label') }}</div></div>
            </div>
        </x-sc>

        <x-sc num="1" title="{{ __('services.body.steps_title') }}" sub="{{ __('services.body.steps_sub') }}">
            <div class="warn-box"><b>{{ __('services.body.stolen_title') }}</b><span>{{ __('services.body.stolen_text') }}</span></div>
            <div class="steps-grid">
                <div class="step-card"><span class="n">1</span><b>{{ __('services.body.step_1_title') }}</b><p>{!! __('services.body.step_1_text', ['url' => route('home').'#commande', 'phone' => e($settings['phone'])]) !!}</p></div>
                <div class="step-card"><span class="n">2</span><b>{{ __('services.body.step_2_title') }}</b><p>{{ __('services.body.step_2_text') }}</p></div>
                <div class="step-card"><span class="n">3</span><b>{{ __('services.body.step_3_title') }}</b><p>{{ __('services.body.step_3_text') }}</p></div>
                <div class="step-card"><span class="n">4</span><b>{{ __('services.body.step_4_title') }}</b><p>{{ __('services.body.step_4_text') }}</p></div>
            </div>
        </x-sc>

        <x-sc num="2" title="{{ __('services.body.prices_title', ['subject' => $subject]) }}" sub="{{ __('services.body.prices_sub') }}">
            <div class="table-scroll">
                <table class="price-table">
                    <thead><tr><th>{{ isset($priceRows) ? __('services.body.col_key') : __('services.body.col_vehicle') }}</th><th>{{ __('services.body.col_range') }}</th></tr></thead>
                    <tbody>
                        @isset($priceRows)
                            @foreach ($priceRows as $labelRow => $range)
                                <tr><td>{{ $labelRow }}</td><td>{{ $range }}</td></tr>
                            @endforeach
                        @else
                            @foreach ($rows as [$labelRow, $min, $max])
                                <tr><td>{{ $labelRow }}</td><td>{{ $round($priceFrom * $min) }} – {{ $round($priceFrom * $max) }}</td></tr>
                            @endforeach
                        @endisset
                        <tr><td>{{ __('services.body.row_emergency') }}</td><td>+{{ \App\Support\Money::fcfa(config('pricing.emergency')) }}</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="tip-box">{!! __('services.body.tip') !!}</div>
        </x-sc>

        @if ($faqs->isNotEmpty())
            <x-sc num="3" title="{{ __('services.body.faq_title') }}">
                <div class="faq-list wide">
                    @foreach ($faqs as $faq)
                        <details class="faq-item" @if ($loop->first) open @endif><summary>{{ $faq->tr('question') }}</summary><div class="faq-a">{{ $faq->tr('answer') }}</div></details>
                    @endforeach
                </div>
            </x-sc>
        @endif

        <x-sc num="4" title="{{ __('pages.about.stat_brands') }}" sub="{{ __('services.body.brands_sub') }}">
            <div class="brand-grid compact">
                @foreach ($brands->sortByDesc(fn ($b) => (bool) $b->logoUrl()) as $b)
                    <x-brand-logo :brand="$b" size="sm" />
                @endforeach
            </div>
            <p style="font-size:13px;color:var(--muted);margin-top:14px">{!! __('services.body.brands_missing', ['tel' => e($tel)]) !!}</p>
        </x-sc>

        <x-sc num="5" title="{{ __('services.body.zones_title') }}" sub="{{ __('services.body.zones_sub') }}">
            <div class="chip-cloud">@foreach ($zones as $z)<span class="chip">📍 {{ $z }}</span>@endforeach</div>
        </x-sc>

        @if ($testimonials->isNotEmpty())
            <x-sc num="6" title="{{ __('services.body.reviews_title') }}">
                <div class="steps-grid">
                    @foreach ($testimonials as $t)
                        <div class="step-card"><span style="color:#f59e0b">★★★★★</span><p style="margin:6px 0 8px;color:var(--text)">« {{ $t->tr('content') }} »</p><b style="font-size:13px">{{ $t->name }} — {{ $t->city }}</b></div>
                    @endforeach
                </div>
            </x-sc>
        @endif

        <div class="seo-cta" style="margin-top:12px">
            <h3>{{ __('services.body.cta_title') }}</h3>
            <p>{{ __('services.body.cta_text') }}</p>
            <a href="tel:{{ $tel }}" class="btn-white"><i class="fas fa-phone-alt"></i> {{ $settings['phone'] }}</a>
        </div>
    </div>
    <aside>@include('partials.side-cta')</aside>
</div>
